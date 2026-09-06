<?php

namespace App\Http\Controllers;

use App\Models\SaldoRetido;
use App\Services\RetencaoRoyaltyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class RetencaoController extends Controller
{
    public function __construct(
        private RetencaoRoyaltyService $retencaoService
    ) {}

    public function saldosPorAutor(Request $request): JsonResponse
    {
        try {
            $autorId = $request->integer('autor_id');

            $saldos = $this->retencaoService->obterRoyaltiesRetidosPorAutor($autorId);

            $resumo = [
                'total_retido' => $saldos->sum('saldo_retido'),
                'quantidade_reticoes' => $saldos->count(),
                'retencoes_proximas_liberacao' => $saldos
                    ->where('data_liberacao_obrigatoria', '<=', now()->addDays(30))
                    ->count(),
            ];

            return response()->json([
                'resumo' => $resumo,
                'saldos' => $saldos,
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Erro ao obter saldos retidos.',
            ], 500);
        }
    }

    public function listarRetencoes(Request $request): JsonResponse
    {
        try {
            $query = SaldoRetido::query()
                ->with(['autor:id_autores,nome', 'obra:id_obras,titulo']);

            if ($request->filled('autor_id')) {
                $query->where('autores_id_autores', $request->integer('autor_id'));
            }

            if ($request->filled('status')) {
                $query->where('status', $request->string('status'));
            }

            if ($request->filled('ano')) {
                $query->where('ano_retencao', $request->integer('ano'));
            }

            $termoBusca = trim($request->string('busca')->toString());
            if ($termoBusca !== '') {
                $query->where(function ($subquery) use ($termoBusca) {
                    $subquery
                        ->whereHas('autor', fn($q) => $q->where('nome', 'like', "%{$termoBusca}%"))
                        ->orWhereHas('obra', fn($q) => $q->where('titulo', 'like', "%{$termoBusca}%"));
                });
            }

            $query->orderByDesc('data_liberacao_obrigatoria');

            if ($request->boolean('paginar')) {
                $porPagina = max(1, min($request->integer('por_pagina', 15), 100));

                $resumo = [
                    'total_registros' => (clone $query)->count(),
                    'saldo_total_retido' => (float) (clone $query)->sum('saldo_retido'),
                    'retencoes_ativas' => (clone $query)->where('status', 'retido')->count(),
                ];

                return response()->json(array_merge(
                    $query->paginate($porPagina)->toArray(),
                    ['resumo' => $resumo]
                ));
            }

            return response()->json($query->get());
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Erro ao listar retenções.',
            ], 500);
        }
    }

    public function obterDetalhes(int $saldoId): JsonResponse
    {
        try {
            $saldo = SaldoRetido::with(['autor', 'obra'])
                ->find($saldoId);

            if (!$saldo) {
                return response()->json([
                    'mensagem' => 'Saldo retido não encontrado.',
                ], 404);
            }

            return response()->json($saldo);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Erro ao obter detalhes do saldo.',
            ], 500);
        }
    }

    public function liberarObrigatorio(): JsonResponse
    {
        try {
            $this->retencaoService->liberarSaldoRetidoObrigatorio();

            return response()->json([
                'mensagem' => 'Royalties retidos foram liberados conforme prazo obrigatório.',
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Erro ao liberar saldos retidos.',
            ], 500);
        }
    }

    public function resumoRetencoes(Request $request): JsonResponse
    {
        try {
            $retencoes = SaldoRetido::query();

            if ($request->filled('ano')) {
                $retencoes->where('ano_retencao', $request->integer('ano'));
            }

            $resumo = [
                'total_retido' => (float) $retencoes->sum('saldo_retido'),
                'quantidade_retencoes' => $retencoes->count(),
                'retencoes_ativas' => $retencoes->where('status', 'retido')->count(),
                'retencoes_liberadas' => $retencoes->where('status', 'liberado')->count(),
                'proximas_liberacao_31_janeiro' => $retencoes
                    ->where('status', 'retido')
                    ->where('data_liberacao_obrigatoria', '<=', now()->addDays(60))
                    ->count(),
            ];

            return response()->json($resumo);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Erro ao obter resumo de retenções.',
            ], 500);
        }
    }
}
