<?php

namespace App\Http\Controllers;

use App\Models\Notificacao;

use App\Http\Requests\StoreNotificacaoRequest;
use App\Http\Requests\UpdateNotificacaoRequest;

class NotificacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notificacoes = Notificacao::all();
        return response()->json($notificacoes);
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
    public function store(StoreNotificacaoRequest $request)
    {
        $notificacao = Notificacao::create($request->validated());
        return response()->json($notificacao, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $notificacao = Notificacao::find($id);
        if(!$notificacao){
            return response()->json(['mensagem' => 'Notificação não encontrada'], 404);
        }
        return response()->json($notificacao);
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
    public function update(UpdateNotificacaoRequest $request, string $id)
    {
        $notificacao = Notificacao::find($id);
        if(!$notificacao){
            return response()->json(['mensagem' => 'Notificação não encontrada'], 404);
        }
        $notificacao->update($request->validated());
        return response()->json($notificacao);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $notificacao = Notificacao::find($id);
        if(!$notificacao){
            return response()->json(['mensagem' => 'Notificação não encontrada'], 404);
        }
        $notificacao->delete();
        return response()->json(['mensagem' => 'Notificação apagada com sucesso']);
    }
}
