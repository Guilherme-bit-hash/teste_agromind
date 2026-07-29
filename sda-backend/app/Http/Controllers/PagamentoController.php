<?php

namespace App\Http\Controllers;

use App\Models\Pagamento;

use App\Http\Requests\StorePagamentoRequest;
use App\Http\Requests\UpdatePagamentoRequest;

class PagamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pagamentos = Pagamento::all();
        return response()->json($pagamentos);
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
    public function store(StorePagamentoRequest $request)
    {
        $pagamento = Pagamento::create($request->validated());
        return response()->json($pagamento, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pagamento = Pagamento::find($id);
        if (!$pagamento){
            return response()->json(['mensagem' => 'Pagamento não encontrado'], 404);
        }
        return response()->json($pagamento);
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
    public function update(UpdatePagamentoRequest $request, string $id)
    {
        $pagamento = Pagamento::find($id);
        if (!$pagamento) {
            return response()->json(['mensagem' => 'Pagamento não encontrado'], 404);
        }
        $pagamento->update($request->validated());
        return response()->json($pagamento);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pagamento = Pagamento::find($id);
        if (!$pagamento){
             return response()->json(['mensagem' => 'Pagamento não encontrado'], 404);
        }
        $pagamento->delete();
        return response()->json(['mensagem' => 'Pagamento apagado com sucesso']);
    }
}
