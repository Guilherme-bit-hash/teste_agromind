<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoyaltyRequest;
use App\Http\Requests\UpdateRoyaltyRequest;
use App\Models\Royalty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class RoyaltyController extends Controller
{
    /**
     * Lista royalties.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Royalty::query()->with([
            'autor',
            'obra',
            'apuracao',
        ]);

        if ($request->filled('autor_id')) {
            $query->where(
                'autores_id_autores',
                $request->integer('autor_id')
            );
        }

        if ($request->filled('obra_id')) {
            $query->where(
                'obras_id_obras',
                $request->integer('obra_id')
            );
        }

        if ($request->filled('apuracao_id')) {
            $query->where(
                'apuracoes_id_apuracoes',
                $request->integer('apuracao_id')
            );
        }

        if ($request->filled('competencia')) {
            $query->where(
                'competencia',
                $request->string('competencia')->toString()
            );
        }

        $query->latest();

        return response()->json(
            $query->get()
        );
    }

    /**
     * Cria royalty.
     */
    public function store(StoreRoyaltyRequest $request): JsonResponse
    {
        try {

            $royalty = Royalty::create(
                $request->validated()
            );

            $royalty->load([
                'autor',
                'obra',
                'apuracao',
            ]);

            return response()->json([
                'mensagem' => 'Royalty criado com sucesso.',
                'royalty' => $royalty,
            ], 201);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'mensagem' => 'Erro ao criar royalty.'
            ], 500);

        }
    }

    /**
     * Exibe royalty.
     */
    public function show(string $id): JsonResponse
    {
        $royalty = Royalty::with([
            'autor',
            'obra',
            'apuracao',
        ])->find($id);

        if (!$royalty) {

            return response()->json([
                'mensagem' => 'Royalty não encontrado.'
            ], 404);

        }

        return response()->json($royalty);
    }

    /**
     * Atualiza royalty.
     */
    public function update(
        UpdateRoyaltyRequest $request,
        string $id
    ): JsonResponse {

        $royalty = Royalty::find($id);

        if (!$royalty) {

            return response()->json([
                'mensagem' => 'Royalty não encontrado.'
            ], 404);

        }

        try {

            $royalty->update(
                $request->validated()
            );

            $royalty->refresh()->load([
                'autor',
                'obra',
                'apuracao',
            ]);

            return response()->json([
                'mensagem' => 'Royalty atualizado com sucesso.',
                'royalty' => $royalty,
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'mensagem' => 'Erro ao atualizar royalty.'
            ], 500);

        }
    }

    /**
     * Remove royalty.
     */
    public function destroy(string $id): JsonResponse
    {
        $royalty = Royalty::find($id);

        if (!$royalty) {

            return response()->json([
                'mensagem' => 'Royalty não encontrado.'
            ], 404);

        }

        try {

            $royalty->delete();

            return response()->json([
                'mensagem' => 'Royalty apagado com sucesso.'
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'mensagem' => 'Erro ao excluir royalty.'
            ], 500);

        }
    }
}