<?php

namespace App\Http\Controllers;

use App\Models\CanalVenda;

use App\Http\Requests\StoreCanalVendaRequest;
use App\Http\Requests\UpdateCanalVendaRequest;

class CanalVendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $canais = CanalVenda::all();
        return response()->json($canais);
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
    public function store(StoreCanalVendaRequest $request)
    {
        $canal = CanalVenda::create($request->validated());
        return response()->json($canal, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $canal = CanalVenda::find($id);
        if (!$canal) {
            return response()->json(['mensagem' => 'Canal não encontrado'], 404);
        }
        return response()->json($canal);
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
    public function update(UpdateCanalVendaRequest $request, string $id)
    {
        $canal = CanalVenda::find($id);
        if (!$canal) {
            return response()->json(['mensagem' => 'Canal não encontrado'], 404);
        }
        $canal->update($request->validated());
        return response()->json($canal);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $canal = CanalVenda::find($id);
        if (!$canal) {
            return response()->json(['mensagem' => 'Canal não encontrado'], 404);
        }
        $canal->delete();
        return response()->json(['mensagem' => 'Canal apagado com sucesso']);
    }
}
