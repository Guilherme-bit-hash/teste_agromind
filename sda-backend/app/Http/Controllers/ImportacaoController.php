<?php

namespace App\Http\Controllers;

use App\Models\Importacao;

use App\Http\Requests\StoreImportacaoRequest;
use App\Http\Requests\UpdateImportacaoRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
class ImportacaoController extends Controller
{
  
    public function index()
    {
        $importacao = Importacao::query()
            ->with('users:id,name,email')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($importacao);
    }
   
    public function create()
    {

    }

    public function store(StoreImportacaoRequest $request)
    {
        $importacao = Importacao::create($request->validated());
        return response()->json($importacao, 201);
    }

    public function show(string $id)
    {
        $importacao = Importacao::find($id);
        if (!$importacao) {
            return response()->json(['mensagem' => 'Importação não encontrada'], 404);
        }
        return response()->json($importacao);
    }

    public function edit(string $id)
    {

        
    }

    public function update(UpdateImportacaoRequest $request, string $id)
    {
        $importacao = Importacao::find($id);
        if (!$importacao){
            return response()->json(['mensagem' => 'Importação não encontrada'], 404);
        }
        $importacao->update($request->validated());
        return response()->json($importacao);


    }
        public function calcularRoyalties(Request $request)
    {
        $competencia = $request->input('competencia');

        $referencia = $competencia
            ? Carbon::createFromFormat('Y-m', $competencia)->startOfMonth()
            : now();

        $request->merge([
            'ano' => $referencia->year,
            'trimestre' => $referencia->quarter,
        ]);

        return app(ApuracaoController::class)->calcular($request);
    }

    
    public function destroy(string $id)
    {
        $importacao = Importacao::find($id);
        if (!$importacao){
            return response()->json(['mensagem' => 'Importação não encontrada'], 404);
        }
        $importacao->delete();
        return response()->json(['mensagem' => 'Importação apagada com sucesso']);
    }

    public function statusIntegracoes()
    {
        return;
    }

    public function importarArquivo()
    {
        return;
    }
}
