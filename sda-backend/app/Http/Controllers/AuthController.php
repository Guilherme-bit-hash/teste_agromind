<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $dados = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'nullable|in:admin,analista,autor',
            'password' => 'required|string|min:8|confirmed',
            'autor_id' => 'nullable|integer|exists:autores,id_autores',
        ]);

        $user = User::create([
            'name'     => $dados['name'],
            'email'    => $dados['email'],
            'role'     => $dados['role'] ?? 'autor',
            'password' => Hash::make($dados['password']),
            'autor_id' => $dados['autor_id'] ?? null,
        ]);

        $token = $user->createToken('sda')->plainTextToken;

        return response()->json(['user' => $user, 'token' => $token], 201);
    }

    /**
     * Login com e-mail OU CPF/CNPJ + senha.
     *
     * 👉 ALTERADO — antes só aceitava e-mail.
     *    Agora aceita os dois:
     *
     *    - Se o campo "login" contiver @ → trata como e-mail
     *    - Se não contiver @ → remove pontuação e busca como CPF/CNPJ
     *      na tabela autores, depois pega o User vinculado pelo autor_id
     *
     *    Também retorna deve_trocar_senha para o frontend saber se
     *    deve redirecionar para a tela de troca de senha.
     */
    public function login(Request $request)
    {
        $dados = $request->validate([
            // "login" aceita e-mail ou CPF — sem validação de formato aqui
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($dados['login']);
        $user  = null;

        if (str_contains($login, '@')) {
            // 👉 Contém @ → busca como e-mail
            $user = User::where('email', strtolower($login))->first();
        } else {
            // 👉 Não contém @ → trata como CPF/CNPJ
            // Remove tudo que não for número (pontos, traços, barras)
            $cpfLimpo = preg_replace('/\D/', '', $login);

            // Busca o autor pelo CPF na tabela autores
            $autor = Autor::where(
                'cpf_cnpj',
                'like',
                // like com % para aceitar com ou sem pontuação no banco
                "%{$cpfLimpo}%"
            )->first();

            if ($autor) {
                // Pega o User vinculado ao autor pelo autor_id
                $user = User::where('autor_id', $autor->id_autores)->first();
            }
        }

        // Verifica se encontrou o usuário e se a senha bate
        if (!$user || !Hash::check($dados['password'], $user->password)) {
            throw ValidationException::withMessages([
                'login' => ['Credenciais inválidas.'],
            ]);
        }

        // Verifica se o usuário está ativo
        if (!$user->ativo) {
            throw ValidationException::withMessages([
                'login' => ['Usuário inativo. Entre em contato com o administrador.'],
            ]);
        }

        // Atualiza o último acesso
        $user->update(['ultimo_acesso' => now()->toDateString()]);

        $token = $user->createToken('sda')->plainTextToken;

        return response()->json([
            'user'              => $user,
            'token'             => $token,
            // deve_trocar_senha avisa o frontend para redirecionar
            // para a tela de troca de senha no primeiro acesso
            'deve_trocar_senha' => (bool) $user->deve_trocar_senha,
        ]);
    }

    /**
     * Troca a senha do usuário logado.
     *
     * 👉 MÉTODO NOVO — chamado na tela de primeiro acesso.
     *    Valida a senha atual, define a nova e marca
     *    deve_trocar_senha = false para liberar o sistema.
     */
    public function trocarSenha(Request $request)
    {
        $dados = $request->validate([
            'senha_atual' => 'required|string',
            'nova_senha'  => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($dados['senha_atual'], $user->password)) {
            throw ValidationException::withMessages([
                'senha_atual' => ['Senha atual incorreta.'],
            ]);
        }

        $user->update([
            'password'          => Hash::make($dados['nova_senha']),
            'deve_trocar_senha' => false,
            'senha_temporaria'  => null, // limpa a senha temporária
        ]);

        return response()->json(['mensagem' => 'Senha alterada com sucesso.']);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['mensagem' => 'Logout realizado.']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}