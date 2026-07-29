<?php

namespace App\Http\Controllers;

use App\Models\LogSistema;

use App\Http\Requests\StoreLogSistemaRequest;
use App\Http\Requests\UpdateLogSistemaRequest;

class LogSistemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $logs = LogSistema::all();
        return response()->json($logs);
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
    public function store(StoreLogSistemaRequest $request)
    {
        $log = LogSistema::create($request->validated());
        return response()->json($log, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $log = LogSistema::find($id);
        if (!$log){
            return response()->json(['mensagem' => 'Log não encontrado'], 404);
        }
        return response()->json($log);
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
    public function update(UpdateLogSistemaRequest $request, string $id)
    {
        $log = LogSistema::find($id);
        if(!$log){
            return response()->json(['mensagem' => 'log não encontrado'], 404);
        }
        $log->update($request->validated());
        return response()->json($log);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $log = LogSistema::find($id);
        if(!$log){
            return response()->json(['mensagem' => 'Log não encontrado'], 404);
        }
        $log->delete();
        return response()->json(['mensagem' => 'Log apagado com sucesso']);
    }
}
