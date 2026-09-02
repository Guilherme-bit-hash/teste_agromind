<?php

namespace App\Http\Controllers;

use App\Mail\BoasVindasAutor;
use App\Models\Autor;
use App\Models\User;
use App\Http\Requests\StoreAutorRequest;
use App\Http\Requests\UpdateAutorRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AutorController extends Controller
{
    public function index(Request $request)
    {
        $query = Autor::query()->withCount('obras');

        if ($request->filled('busca')) {
            $busca = trim($request->string('busca')->toString());

            $query->where(function ($subquery) use ($busca): void {
                $subquery
                    ->where('nome', 'like', "%{$busca}%")
                    ->orWhere('cpf_cnpj', 'like', "%{$busca}%")
                    ->orWhere('email', 'like', "%{$busca}%");
            });
        }

        if ($request->filled('status')) {
            $status = strtolower($request->string('status')->toString());

            if (in_array($status, ['ativos', 'ativo'], true)) {
                $query->where('ativo', 1);
            } elseif (in_array($status, ['inativos', 'inativo'], true)) {
                $query->where('ativo', 0);
            }
        }

        $query->orderBy('nome');

        if ($request->boolean('paginar')) {
            $porPagina = max(
                1,
                min($request->integer('por_pagina', 15), 100)
            );

            return response()->json(
                $query->paginate($porPagina, ['*'], 'page', $request->integer('page', 1))
            );
        }

        $autores = $query->get();

        return response()->json($autores);
    }

    /**
     * Cadastra o autor, cria o acesso e envia e-mail de boas-vindas.
     *
     * 👉 ALTERADO — agora dispara o e-mail de boas-vindas após criar
     *    o usuário. O e-mail contém o login e a senha temporária.
     *
     *    Mail::to($autor->email)->send(new BoasVindasAutor(...))
     *    → envia o e-mail usando o Mailable BoasVindasAutor
     *
     *    try/catch no envio do e-mail garante que mesmo se o e-mail
     *    falhar, o cadastro não é desfeito — o erro vai para o log.
     */
    public function store(StoreAutorRequest $request)
    {
        $autor = Autor::create($request->validated());

        $usuarioJaExistia = User::where('email', $autor->email)->exists();

        $senhaTemporaria = null;
        $emailEnviado    = false;

        if (!$usuarioJaExistia) {
            // Str::random(10) gera senha aleatória — ex: "aB3xK9mQpL"
            $senhaTemporaria = Str::random(10);

            User::create([
                'name'              => $autor->nome,
                'email'             => $autor->email,
                'password'          => Hash::make($senhaTemporaria),
                'role'              => 'autor',
                'autor_id'          => $autor->id_autores,
                'ativo'             => $autor->ativo,
                'deve_trocar_senha' => true,
                'senha_temporaria'  => $senhaTemporaria,
            ]);

            // ================================================================
            // 👉 NOVO — envia o e-mail de boas-vindas com as credenciais.
            //    O try/catch isola o envio: se o e-mail falhar (ex: servidor
            //    SMTP fora do ar), o cadastro já foi salvo e o erro vai
            //    apenas para o log — o autor pode receber as credenciais
            //    manualmente pelo admin.
            // ================================================================
            try {
                Mail::to($autor->email)->send(
                    new BoasVindasAutor(
                        autor:            $autor,
                        senhaTemporaria:  $senhaTemporaria,
                        urlSistema:       config('app.frontend_url', 'http://localhost:5173'),
                    )
                );
                $emailEnviado = true;
            } catch (\Throwable $e) {
                // Registra o erro no log sem derrubar o cadastro
                Log::error("Falha ao enviar e-mail de boas-vindas para {$autor->email}: {$e->getMessage()}");
            }
            // ================================================================
        }

        return response()->json([
            'autor'            => $autor,
            'senha_temporaria' => $senhaTemporaria,
            'email_enviado'    => $emailEnviado,
            'mensagem'         => $usuarioJaExistia
                ? 'Autor cadastrado. Um acesso com este e-mail já existia.'
                : ($emailEnviado
                    ? "Autor cadastrado. E-mail de boas-vindas enviado para {$autor->email}."
                    : "Autor cadastrado. Falha no envio do e-mail — repasse manualmente: senha {$senhaTemporaria}."
                ),
        ], 201);
    }

    public function show(string $id)
    {
        $autor = Autor::find($id);

        if (!$autor) {
            return response()->json(['mensagem' => 'Autor não encontrado'], 404);
        }

        return response()->json($autor);
    }

    /**
     * Atualiza autor e sincroniza o User vinculado. (sem alteração no e-mail)
     */
    public function update(UpdateAutorRequest $request, string $id)
    {
        $autor = Autor::find($id);

        if (!$autor) {
            return response()->json(['mensagem' => 'Autor não encontrado'], 404);
        }

        $autor->update($request->validated());

        $user = User::where('autor_id', $autor->id_autores)->first();

        if ($user) {
            $user->update([
                'name'  => $autor->nome,
                'email' => $autor->email,
                'ativo' => $autor->ativo,
            ]);
        }

        return response()->json($autor);
    }

    /**
     * Remove o autor e o User vinculado.
     */
    public function destroy(string $id)
    {
        $autor = Autor::find($id);

        if (!$autor) {
            return response()->json(['mensagem' => 'Autor não encontrado'], 404);
        }

        User::where('autor_id', $autor->id_autores)->delete();
        $autor->delete();

        return response()->json(['mensagem' => 'Autor e acesso ao sistema removidos com sucesso.']);
    }
}