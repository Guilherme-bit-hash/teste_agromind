<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendaRequest;
use App\Http\Requests\UpdateVendaRequest;
use App\Models\Venda;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class VendaController extends Controller
{
    /**
     * Lista as vendas.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Venda::query()->with([
            'obra',
            'canalVenda',
            'importacao',
        ]);

        if ($request->filled('obra_id')) {
            $query->where(
                'obras_id_obras',
                $request->integer('obra_id')
            );
        }

        if ($request->filled('competencia')) {
            $query->where(
                'competencia',
                $request->string('competencia')->toString()
            );
        }

        if ($request->filled('origem')) {
            $query->where(
                'origem',
                $request->string('origem')->toString()
            );
        }

        $query->orderByDesc('data_venda');

        return response()->json(
            $query->get()
        );
    }

    /**
     * Cria venda.
     */
    public function store(StoreVendaRequest $request): JsonResponse
    {
        try {

            $venda = Venda::create(
                $request->validated()
            );

            $venda->load([
                'obra',
                'canalVenda',
                'importacao',
            ]);

            return response()->json([
                'mensagem' => 'Venda cadastrada com sucesso.',
                'venda' => $venda,
            ], 201);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'mensagem' => 'Erro ao cadastrar venda.',
            ], 500);

        }
    }

    /**
     * Exibe venda.
     */
    public function show(string $id): JsonResponse
    {
        $venda = Venda::with([
            'obra',
            'canalVenda',
            'importacao',
        ])->find($id);

        if (!$venda) {

            return response()->json([
                'mensagem' => 'Venda não encontrada.'
            ], 404);

        }

        return response()->json($venda);
    }

    /**
     * Atualiza venda.
     */
    public function update(
        UpdateVendaRequest $request,
        string $id
    ): JsonResponse {

        $venda = Venda::find($id);

        if (!$venda) {

            return response()->json([
                'mensagem' => 'Venda não encontrada.'
            ], 404);

        }

        try {

            $venda->update(
                $request->validated()
            );

            $venda->refresh()->load([
                'obra',
                'canalVenda',
                'importacao',
            ]);

            return response()->json([
                'mensagem' => 'Venda atualizada com sucesso.',
                'venda' => $venda,
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'mensagem' => 'Erro ao atualizar venda.',
            ], 500);

        }
    }

    /**
     * Remove venda.
     */
    public function destroy(string $id): JsonResponse
    {
        $venda = Venda::find($id);

        if (!$venda) {

            return response()->json([
                'mensagem' => 'Venda não encontrada.'
            ], 404);

        }

        try {

            $venda->delete();

            return response()->json([
                'mensagem' => 'Venda apagada com sucesso.'
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'mensagem' => 'Erro ao excluir venda.'
            ], 500);

        }
    }
}