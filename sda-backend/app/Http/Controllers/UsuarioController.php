<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUsuarioRequest;
use App\Http\Requests\UpdateUsuarioRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index(): JsonResponse
    {
        $usuarios = User::query()
            ->select([
                'id',
                'name',
                'email',
                'role',
                'email_verified_at',
                'created_at',
                'updated_at',
            ])
            ->orderBy('name')
            ->get();

        return response()->json($usuarios);
    }

    public function store(
        StoreUsuarioRequest $request,
    ): JsonResponse {
        $usuario = User::create(
            $request->validated(),
        );

        return response()->json([
            'mensagem' =>
                'Usuário cadastrado com sucesso.',

            'usuario' => $usuario,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $usuario = User::query()
            ->select([
                'id',
                'name',
                'email',
                'role',
                'email_verified_at',
                'created_at',
                'updated_at',
            ])
            ->find($id);

        if (!$usuario) {
            return response()->json([
                'mensagem' =>
                    'Usuário não encontrado.',
            ], 404);
        }

        return response()->json($usuario);
    }

    public function update(
        UpdateUsuarioRequest $request,
        string $id,
    ): JsonResponse {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'mensagem' =>
                    'Usuário não encontrado.',
            ], 404);
        }

        $dados = $request->validated();

        /*
         * Senha vazia significa que ela não será alterada.
         */
        if (
            !array_key_exists('password', $dados) ||
            empty($dados['password'])
        ) {
            unset($dados['password']);
        }

        $usuario->update($dados);

        return response()->json([
            'mensagem' =>
                'Usuário atualizado com sucesso.',

            'usuario' => $usuario->fresh(),
        ]);
    }

    public function destroy(
        Request $request,
        string $id,
    ): JsonResponse {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'mensagem' =>
                    'Usuário não encontrado.',
            ], 404);
        }

        if (
            $request->user() &&
            (int) $request->user()->id === (int) $usuario->id
        ) {
            return response()->json([
                'mensagem' =>
                    'Você não pode excluir o próprio usuário.',
            ], 422);
        }

        $usuario->tokens()->delete();
        $usuario->delete();

        return response()->json([
            'mensagem' =>
                'Usuário excluído com sucesso.',
        ]);
    }
}