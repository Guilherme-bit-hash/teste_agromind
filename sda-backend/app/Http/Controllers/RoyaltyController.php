<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoyaltyRequest;
use App\Http\Requests\UpdateRoyaltyRequest;
use App\Models\Royalty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class RoyaltyController extends Controller
{
    /**
     * Lista royalties.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Royalty::query()->with([
            'autor:id_autores,nome,cpf_cnpj',
            'obra:id_obras,titulo,isbn',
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

        $termoBusca = trim(
            $request->string('busca', $request->string('search'))->toString()
        );

        if ($termoBusca !== '') {
            $query->where(function ($subquery) use ($termoBusca): void {
                $subquery
                    ->whereHas(
                        'autor',
                        fn ($autorQuery) => $autorQuery->where('nome', 'like', "%{$termoBusca}%")
                    )
                    ->orWhereHas(
                        'obra',
                        fn ($obraQuery) => $obraQuery
                            ->where('titulo', 'like', "%{$termoBusca}%")
                            ->orWhere('isbn', 'like', "%{$termoBusca}%")
                    )
                    ->orWhere('competencia', 'like', "%{$termoBusca}%");
            });
        }

        if ($request->filled('status')) {
            $status = strtolower($request->string('status')->toString());

            $equivalentes = match (true) {
                in_array($status, ['pago', 'pagos'], true) => ['pago', 'quitado', 'paga', 'quitada', 'finalizado', 'finalizada'],
                in_array($status, ['processando'], true) => ['processando', 'em_processamento', 'em processamento', 'calculando'],
                in_array($status, ['cancelado', 'cancelados'], true) => ['cancelado', 'cancelada'],
                default => [$status],
            };

            $query->where(function ($subquery) use ($equivalentes): void {
                $subquery
                    ->whereIn('status_pagamento', $equivalentes)
                    ->orWhereIn('status', $equivalentes)
                    ->orWhereIn('situacao', $equivalentes);
            });
        }

        $query->latest();

        if ($request->boolean('paginar')) {
            $porPagina = max(
                1,
                min(
                    $request->integer('por_pagina', $request->integer('per_page', 15)),
                    100
                )
            );

            $queryClone = clone $query;
            $royalties = $queryClone->get();

            $resumo = [
                'total_registros' => $royalties->count(),
                'valor_bruto'     => (float) $royalties->sum('valor_bruto'),
                'impostos'        => (float) $royalties->sum('impostos'),
                'valor_final'     => (float) $royalties->sum(
                    DB::raw('COALESCE(valor_final, valor_calculado, 0)')
                ),
                'valor_retido'    => (float) $royalties->sum('valor_retido'),
                'valor_liquido'   => (float) $royalties->sum(
                    DB::raw('COALESCE(valor_final, valor_calculado, 0) - COALESCE(valor_retido, 0)')
                ),
                'royalties_retidos' => $royalties->where('status_retencao', 'retido')->count(),
            ];

            $competencias = Royalty::query()
                ->whereNotNull('competencia')
                ->where('competencia', '!=', '')
                ->distinct()
                ->orderByDesc('competencia')
                ->pluck('competencia');

            $paginado = $query->paginate($porPagina)->toArray();

            return response()->json(array_merge($paginado, [
                'resumo'       => $resumo,
                'competencias' => $competencias,
            ]));
        }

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