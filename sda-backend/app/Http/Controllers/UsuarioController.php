<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUsuarioRequest;
use App\Http\Requests\UpdateUsuarioRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json([
                'mensagem' => 'Acesso não autorizado.',
            ], 403);
        }

        $usuarios = User::query()
            ->select([
                'id',
                'name',
                'email',
                'role',
                'ativo',
                'deve_trocar_senha',
                'ultimo_acesso',
                'email_verified_at',
                'created_at',
                'updated_at',
            ])
            ->orderBy('name')
            ->get();

        return response()->json($usuarios);
    }

    public function store(
        StoreUsuarioRequest $request
    ): JsonResponse {
        $dados = $request->validated();

        $usuario = User::create([
            'name' => $dados['name'],
            'email' => strtolower($dados['email']),
            'role' => $dados['role'],
            'password' => $dados['password'],

            // Novo usuário começa ativo
            'ativo' => true,

            // Primeiro acesso exige troca de senha
            'deve_trocar_senha' => true,

            // Não existe senha temporária armazenada
            'senha_temporaria' => null,
        ]);

        return response()->json([
            'mensagem' => 'Usuário cadastrado com sucesso.',
            'usuario' => $usuario,
        ], 201);
    }

    public function show(
        Request $request,
        string $id
    ): JsonResponse {
        if ($request->user()?->role !== 'admin') {
            return response()->json([
                'mensagem' => 'Acesso não autorizado.',
            ], 403);
        }

        $usuario = User::query()
            ->select([
                'id',
                'name',
                'email',
                'role',
                'ativo',
                'deve_trocar_senha',
                'ultimo_acesso',
                'email_verified_at',
                'created_at',
                'updated_at',
            ])
            ->find($id);

        if (!$usuario) {
            return response()->json([
                'mensagem' => 'Usuário não encontrado.',
            ], 404);
        }

        return response()->json($usuario);
    }

    public function update(
        UpdateUsuarioRequest $request,
        string $id
    ): JsonResponse {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'mensagem' => 'Usuário não encontrado.',
            ], 404);
        }

        $dados = $request->validated();

        if (
            !array_key_exists('password', $dados) ||
            empty($dados['password'])
        ) {
            unset($dados['password']);
        } else {
            // Se o administrador redefinir a senha,
            // o usuário deverá trocá-la no próximo acesso.
            $dados['deve_trocar_senha'] = true;
        }

        $usuario->update($dados);

        return response()->json([
            'mensagem' => 'Usuário atualizado com sucesso.',
            'usuario' => $usuario->fresh(),
        ]);
    }

    public function destroy(
        Request $request,
        string $id
    ): JsonResponse {
        if ($request->user()?->role !== 'admin') {
            return response()->json([
                'mensagem' => 'Acesso não autorizado.',
            ], 403);
        }

        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'mensagem' => 'Usuário não encontrado.',
            ], 404);
        }

        if (
            (int) $request->user()->id ===
            (int) $usuario->id
        ) {
            return response()->json([
                'mensagem' =>
                    'Você não pode excluir o próprio usuário.',
            ], 422);
        }

        // Impede excluir o último administrador
        if ($usuario->role === 'admin') {
            $totalAdmins = User::where(
                'role',
                'admin'
            )->count();

            if ($totalAdmins <= 1) {
                return response()->json([
                    'mensagem' =>
                        'O último administrador não pode ser excluído.',
                ], 422);
            }
        }

        // Revoga todos os tokens antes de excluir
        $usuario->tokens()->delete();

        $usuario->delete();

        return response()->json([
            'mensagem' =>
                'Usuário excluído com sucesso.',
        ]);
    }
}