<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContratoRequest;
use App\Http\Requests\UpdateContratoRequest;
use App\Models\Contrato;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ContratoController extends Controller
{
    /**
     * Lista os contratos.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Contrato::query()->with([
            'obra:id_obras,titulo',
            'obra.autores:id_autores,nome',
        ]);

        if ($request->filled('obra_id')) {
            $query->where(
                'obras_id_obras',
                $request->integer('obra_id')
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->string('status')->toString()
            );
        }

        if ($request->filled('tipo_contrato')) {
            $query->where(
                'tipo_contrato',
                $request->string('tipo_contrato')->toString()
            );
        }

        $query->orderByDesc('data_inicio');

        if ($request->boolean('paginar')) {
            $porPagina = max(
                1,
                min(
                    $request->integer('por_pagina', $request->integer('per_page', 15)),
                    100
                )
            );

            return response()->json(
                $query->paginate($porPagina, ['*'], 'page', $request->integer('page', 1))
            );
        }

        return response()->json($query->get());
    }

    /**
     * Cria contrato.
     */
    public function store(StoreContratoRequest $request): JsonResponse
    {
        try {
            $contrato = Contrato::create($request->validated());

            $contrato->load([
                'obra.categoria',
                'obra.autores',
                'documento',
            ]);

            return response()->json([
                'mensagem' => 'Contrato criado com sucesso.',
                'contrato' => $contrato,
            ], 201);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'mensagem' => 'Erro ao criar contrato.'
            ], 500);
        }
    }

    /**
     * Exibe contrato.
     */
    public function show(string $id): JsonResponse
    {
        $contrato = Contrato::with([
            'obra.categoria',
            'obra.autores',
            'documento',
        ])->find($id);

        if (!$contrato) {
            return response()->json([
                'mensagem' => 'Contrato não encontrado.'
            ], 404);
        }

        return response()->json($contrato);
    }

    /**
     * Atualiza contrato.
     */
    public function update(
        UpdateContratoRequest $request,
        string $id
    ): JsonResponse {

        $contrato = Contrato::find($id);

        if (!$contrato) {
            return response()->json([
                'mensagem' => 'Contrato não encontrado.'
            ], 404);
        }

        try {

            $contrato->update(
                $request->validated()
            );

            $contrato->refresh()->load([
                'obra.categoria',
                'obra.autores',
                'documento',
            ]);

            return response()->json([
                'mensagem' => 'Contrato atualizado com sucesso.',
                'contrato' => $contrato,
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'mensagem' => 'Erro ao atualizar contrato.'
            ], 500);

        }
    }

    /**
     * Exclui contrato.
     */
    public function destroy(string $id): JsonResponse
    {
        $contrato = Contrato::find($id);

        if (!$contrato) {
            return response()->json([
                'mensagem' => 'Contrato não encontrado.'
            ], 404);
        }

        try {

            $contrato->delete();

            return response()->json([
                'mensagem' => 'Contrato apagado com sucesso.'
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'mensagem' => 'Erro ao excluir contrato.'
            ], 500);

        }
    }

    /**
     * Retorna a URL do PDF.
     */
    public function pdf(Contrato $contrato): JsonResponse
    {
        $contrato->load([
            'obra.categoria',
            'obra.autores',
            'documento',
        ]);

        return response()->json([
            'url' => route(
                'contratos.pdf.visualizar',
                [
                    'contrato' => $contrato,
                ]
            ),
        ]);
    }
}