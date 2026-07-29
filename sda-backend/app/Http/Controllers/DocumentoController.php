<?php

namespace App\Http\Controllers;

use App\Models\Documento;

use App\Http\Requests\StoreDocumentoRequest;
use App\Http\Requests\UpdateDocumentoRequest;

class DocumentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documentos = Documento::all();
        return response()->json($documentos);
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
    public function store(StoreDocumentoRequest $request)
    {
        $documento = Documento::create($request->validated());
        return response()->json($documento, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $documento = Documento::find($id);
        if (!$documento){
            return response()->json(['mensagem' => 'Documento não encontrado'], 404);
        }
        return response()->json($documento);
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
    public function update(UpdateDocumentoRequest $request, string $id)
    {
        $documento = Documento::find($id);
        if (!$documento){
            return response()->json(['mensagem' => 'Documento não encontrado'], 404);
        }
        $documento->update($request->validated());
        return response()->json($documento);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $documento = Documento::find($id);
        if (!$documento){
            return response()->json(['mensagem' => 'Documento não encontrado'], 404);
        }
        $documento->delete();
        return response()->json(['mensagem' => 'Documento apagado com sucesso']);
    }
}
