<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorias = Categoria::all();
        return response()->json($categorias);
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
    public function store(StoreCategoriaRequest $request)
    {
        $categoria = Categoria::create($request->validated());
        return response()->json($categoria, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categoria = Categoria::find($id);
        if (!$categoria){
            return response()->json(['mensagem' => 'Categoria não encontrada'], 404);
        }
        return response()->json($categoria);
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
    public function update(UpdateCategoriaRequest $request, string $id)
    {
        $categoria = Categoria::find($id);
        if(!$categoria){
            return response()->json(['mensagem' => 'Categoria não encontrada'], 404);
        }
        $categoria->update($request->validated());
        return response()->json($categoria);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categoria = Categoria::find($id);
        if (!$categoria){
            return response()->json(['mensagem' => 'Categoria não encontrada'], 404);
        }
        $categoria->delete();
        return response()->json(['mensagem' => 'Categoria apagada com sucesso']);
    }
}
