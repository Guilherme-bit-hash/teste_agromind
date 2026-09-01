<?php

namespace App\Http\Controllers;

use App\Models\Importacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ImportacaoController extends Controller
{
    public function index()
    {
        $importacoes = Importacao::orderBy('created_at', 'desc')->get();
        
        return response()->json($importacoes, 200);
    }

    public function show($id)
    {
        $importacao = Importacao::find($id);

        if (!$importacao) {
            return response()->json(['message' => 'Importação não encontrada'], 404);
        }

        return response()->json($importacao, 200);
    }

    public function importarArquivo(Request $request)
    {
        $request->validate([
            'arquivo' => 'required|file',
            'origem' => 'required|string',
            'competencia' => 'required|string'
        ], [
            'arquivo.required' => 'O campo ARQUIVO não foi enviado ou está vazio.',
            'origem.required' => 'O campo ORIGEM não foi enviado.',
            'competencia.required' => 'O campo COMPETÊNCIA não foi enviado.'
        ]);

        $file = $request->file('arquivo');
        $nomeArquivoOriginal = $file->getClientOriginalName();
        $caminho = $file->store('importacoes');
        $nomeArquivoSalvo = basename($caminho);

        $importacao = Importacao::create([
            'users_id' => Auth::id(),
            'arquivo' => $nomeArquivoSalvo,
            'nome_arquivo' => $nomeArquivoOriginal,
            'caminho_arquivo' => $caminho,
            'origem' => $request->origem,
            'competencia' => $request->competencia,
            'status' => 'Processando',
            'total_registros' => 0,
            'registros_validos' => 0,
            'registros_rejeitados' => 0,
            'valor_total' => 0,
            'protocolo' => 'PROTO-' . strtoupper(uniqid()),
            'hash' => md5($nomeArquivoOriginal . time()),
            'mensagem_erro' => null,
            'caminho_relatorio_erros' => null,
            'processado_em' => null,
        ]);

        return response()->json(['message' => 'Upload realizado', 'data' => $importacao], 201);
    }

    // 🔥 MÉTODO DESTROY ADICIONADO
    public function destroy($id)
    {
        $importacao = Importacao::find($id);

        if (!$importacao) {
            return response()->json(['message' => 'Importação não encontrada'], 404);
        }

        // Remover arquivo do storage se existir
        if ($importacao->caminho_arquivo && Storage::exists($importacao->caminho_arquivo)) {
            Storage::delete($importacao->caminho_arquivo);
        }

        $importacao->delete();

        return response()->json(['message' => 'Importação excluída com sucesso'], 200);
    }

    public function reprocessar($id)
    {
        return response()->json(['message' => 'Reprocessamento em desenvolvimento.']);
    }

    public function calcularRoyalties($id)
    {
        return response()->json(['message' => 'Cálculo de royalties em desenvolvimento.']);
    }

    public function sincronizarMxm($id)
    {
        return response()->json(['message' => 'Sincronização MXM em desenvolvimento.']);
    }
}