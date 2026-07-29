<?php

namespace App\Http\Controllers;

use App\Models\ClausulaContratual;

use App\Http\Requests\StoreClausulaContratualRequest;
use App\Http\Requests\UpdateClausulaContratualRequest;

class ClausulaContratualController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clausulas = ClausulaContratual::all();
        return response()->json($clausulas);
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
    public function store(StoreClausulaContratualRequest $request)
    {
        $clausula = ClausulaContratual::create($request->validated());
        return response()->json($clausula, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $clausula = ClausulaContratual::find($id);
        if (!$clausula) {
            return response()->json(['mensagem' => 'Cláusula não encontrada'], 404);
        }
        return response()->json($clausula);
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
    public function update(UpdateClausulaContratualRequest $request, string $id)
    {
        $clausula = ClausulaContratual::find($id);
        if (!$clausula) {
            return response()->json(['mensagem' => 'Cláusula não encontrada'], 404);
        }
        $clausula->update($request->validated());
        return response()->json($clausula);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $clausula = ClausulaContratual::find($id);
        if (!$clausula) {
            return response()->json(['mensagem' => 'Cláusula não encontrada'], 404);
        }
        $clausula->delete();
        return response()->json(['mensagem' => 'Cláusula apagada com sucesso']);
    }
}
