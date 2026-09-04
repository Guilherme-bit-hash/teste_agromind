<?php

namespace App\Http\Controllers;

use App\Models\SaldoRetido;
use Illuminate\Http\Request;

use App\Http\Requests\StoreSaldoRetidoRequest;
use App\Http\Requests\UpdateSaldoRetidoRequest;

class SaldoRetidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SaldoRetido::query()
            ->with('autor:id_autores,nome')
            ->orderByDesc('created_at');

        if ($request->boolean('paginar')) {
            $porPagina = max(
                1,
                min(
                    $request->integer('por_pagina', $request->integer('per_page', 15)),
                    100
                )
            );

            $saldos = $query->paginate($porPagina, ['*'], 'page', $request->integer('page', 1));

            $saldos->getCollection()->transform(function ($saldo) {
                $saldo->valor = (float) $saldo->valor;
                $saldo->autor_nome = $saldo->autor?->nome;

                return $saldo;
            });

            // Resumo agregado no banco (evita somar no PHP)
            $resumo = [
                'total_retido' => (float) SaldoRetido::query()->where('status', true)->sum('valor'),
                'obras_com_saldo' => (int) SaldoRetido::query()->where('status', true)->count(),
            ];

            return response()->json([
                'data' => $saldos->items(),
                'total' => $saldos->total(),
                'current_page' => $saldos->currentPage(),
                'last_page' => $saldos->lastPage(),
                'per_page' => $saldos->perPage(),
                'resumo' => $resumo,
            ]);
        }

        return response()->json($query->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSaldoRetidoRequest $request)
    {
        $saldo = SaldoRetido::create($request->validated());
        return response()->json($saldo, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $saldo = SaldoRetido::find($id);
        if (!$saldo){
            return response()->json(['mensagem' => 'Saldo não encontrado'], 404);
        }
        return response()->json($saldo);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSaldoRetidoRequest $request, string $id)
    {
        $saldo = SaldoRetido::find($id);
        if (!$saldo) {
            return response()->json(['mensagem' => 'Saldo não encontrado'], 404);
        }
        $saldo->update($request->validated());
        return response()->json($saldo);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $saldo = SaldoRetido::find($id);
        if(!$saldo){
            return response()->json(['mensagem' => 'Saldo não encontrado'], 404);
        }
        $saldo->delete();
        return response()->json(['mensagem' => 'Saldo apagado com sucesso']);
    }
}
