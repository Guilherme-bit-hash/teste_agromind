<?php

namespace App\Http\Controllers;

use App\Models\Importacao;

use App\Http\Requests\StoreImportacaoRequest;
use App\Http\Requests\UpdateImportacaoRequest;

class ImportacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $importacao = Importacao::all();
        return response()->json($importacao);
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
    public function store(StoreImportacaoRequest $request)
    {
        $importacao = Importacao::create($request->validated());
        return response()->json($importacao, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $importacao = Importacao::find($id);
        if (!$importacao) {
            return response()->json(['mensagem' => 'Importação não encontrada'], 404);
        }
        return response()->json($importacao);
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
    public function update(UpdateImportacaoRequest $request, string $id)
    {
        $importacao = Importacao::find($id);
        if (!$importacao){
            return response()->json(['mensagem' => 'Importação não encontrada'], 404);
        }
        $importacao->update($request->validated());
        return response()->json($importacao);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $importacao = Importacao::find($id);
        if (!$importacao){
            return response()->json(['mensagem' => 'Importação não encontrada'], 404);
        }
        $importacao->delete();
        return response()->json(['mensagem' => 'Importação apagada com sucesso']);
    }
}
