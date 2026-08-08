<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNotificacaoRequest;
use App\Http\Requests\UpdateNotificacaoRequest;
use App\Models\Notificacao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificacaoController extends Controller
{
    public function index(Request $request): JsonResponse
{
    $usuario = $request->user();

    if (!$usuario) {
        return response()->json([
            'message' => 'Usuário não autenticado.',
        ], 401);
    }

    $query = Notificacao::query()
        ->where('users_id', $usuario->id)
        ->orderByDesc('created_at');

        if ($request->filled('lida')) {
            $query->where(
                'lida',
                filter_var(
                    $request->query('lida'),
                    FILTER_VALIDATE_BOOLEAN,
                ),
            );
        }

        $notificacoes = $query->get();

        return response()->json([
            'data' => $notificacoes,

            'resumo' => [
                'total' => $notificacoes->count(),

                'nao_lidas' => $notificacoes
                    ->where('lida', false)
                    ->count(),

                'lidas' => $notificacoes
                    ->where('lida', true)
                    ->count(),
            ],
        ]);
    }

    public function store(
        StoreNotificacaoRequest $request,
    ): JsonResponse {
        $dados = $request->validated();

        /*
         * Caso o usuário não seja informado,
         * a notificação pertence ao usuário autenticado.
         */
        $dados['users_id'] =
            $dados['users_id'] ??
            $request->user()->id;

        $dados['lida'] =
            $dados['lida'] ?? false;

        $notificacao = Notificacao::create($dados);

        return response()->json(
            $notificacao,
            201,
        );
    }

    public function show(
        Request $request,
        string $id,
    ): JsonResponse {
        $notificacao = $this->buscarDoUsuario(
            $request,
            $id,
        );

        return response()->json($notificacao);
    }

    public function update(
        UpdateNotificacaoRequest $request,
        string $id,
    ): JsonResponse {
        $notificacao = $this->buscarDoUsuario(
            $request,
            $id,
        );

        /*
         * Impede que um usuário transfira uma
         * notificação para outro usuário.
         */
        $dados = $request->safe()->except([
            'users_id',
        ]);

        $notificacao->update($dados);

        return response()->json($notificacao);
    }

    public function destroy(
        Request $request,
        string $id,
    ): JsonResponse {
        $notificacao = $this->buscarDoUsuario(
            $request,
            $id,
        );

        $notificacao->delete();

        return response()->json([
            'mensagem' =>
                'Notificação excluída com sucesso.',
        ]);
    }

    public function marcarTodasComoLidas(
    Request $request,
): JsonResponse {
    $usuario = $request->user();

    if (!$usuario) {
        return response()->json([
            'message' => 'Usuário não autenticado.',
        ], 401);
    }

    $quantidade = Notificacao::query()
        ->where('users_id', $usuario->id)
        ->where('lida', false)
        ->update([
            'lida' => true,
        ]);

    return response()->json([
        'mensagem' =>
            'Todas as notificações foram marcadas como lidas.',

        'quantidade_atualizada' =>
            $quantidade,
    ]);
}

    private function buscarDoUsuario(
        Request $request,
        string $id,
    ): Notificacao {
        return Notificacao::query()
            ->where(
                'users_id',
                $request->user()->id,
            )
            ->where(
                'id_notificacoes',
                $id,
            )
            ->firstOrFail();
    }
}