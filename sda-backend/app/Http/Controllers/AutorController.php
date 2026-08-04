<?php

namespace App\Http\Controllers;

use App\Models\Autor;

use App\Http\Requests\StoreAutorRequest;
use App\Http\Requests\UpdateAutorRequest;

class AutorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $autores = Autor::withCount('obras')
            ->orderBy('nome')
            ->get();

        return response()->json($autores);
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
    public function store(StoreAutorRequest $request)
    {
        $autor = Autor::create($request->validated());
        return response()->json($autor, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $autor = Autor::find($id);

        if (!$autor) {
            return response()->json(['mensagem' => 'Autor não encontrado'], 404);
        }

        return response()->json($autor);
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
    public function update(UpdateAutorRequest $request, string $id)
    {
        $autor = Autor::find($id);

        if (!$autor) {
            return response()->json(['mensagem' => 'Autor não encontrado'], 404);
        }

        $autor->update($request->validated());
        return response()->json($autor);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $autor = Autor::find($id);

        if (!$autor) {
            return response()->json(['mensagem' => 'Autor não encontrado'], 404);
        }

        $autor->delete();
        return response()->json(['mensagem' => 'Autor apagado com sucesso']);
    }
}
