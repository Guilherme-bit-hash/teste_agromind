<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApuracaoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\CanalVendaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClausulaContratualController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\ImportacaoController;
use App\Http\Controllers\LogSistemaController;
use App\Http\Controllers\NotificacaoController;
use App\Http\Controllers\ObraController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\RoyaltyController;
use App\Http\Controllers\RetencaoController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\UsuarioController;

Route::any('/login', function () {
    return response()->json(['message' => 'Nao autenticado'], 401);
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/trocar-senha', [AuthController::class, 'trocarSenha']);

    Route::prefix('dashboard')->group(function () {
        Route::get('/admin', [DashboardController::class, 'admin']);
        Route::get('/analista', [DashboardController::class, 'analista']);
        Route::get('/autor', [DashboardController::class, 'autor']);
    });

    Route::prefix('importacoes')->group(function () {
        Route::get('/', [ImportacaoController::class, 'index']);
        Route::get('/integracoes/status', [ImportacaoController::class, 'statusIntegracoes']);
        Route::post('/arquivo', [ImportacaoController::class, 'importarArquivo']);
        Route::post('/mxm/sincronizar', [ImportacaoController::class, 'sincronizarMxm']);
        Route::post('/calcular-royalties', [ImportacaoController::class, 'calcularRoyalties']);
        Route::get('/{importacao}', [ImportacaoController::class, 'show']);
        Route::post('/{importacao}/reprocessar', [ImportacaoController::class, 'reprocessar']);
        Route::get('/{importacao}/erros', [ImportacaoController::class, 'relatorioErros']);
        Route::delete('/{importacao}', [ImportacaoController::class, 'destroy']);
    });

    Route::prefix('apuracoes')->group(function () {
        Route::get('/periodo-trimestre', [ApuracaoController::class, 'periodoTrimestre']);
        Route::post('/calcular', [ApuracaoController::class, 'calcular']);
        Route::post('/verificar-importacoes', [ApuracaoController::class, 'verificarImportacoes']);
        Route::post('/{apuracao}/cancelar', [ApuracaoController::class, 'cancelar']);
        Route::post('/{apuracao}/gerar-documentos', [ApuracaoController::class, 'gerarDocumentos']);
    });

    Route::get('/contratos/{contrato}/pdf', [ContratoController::class, 'pdf']);

    Route::prefix('retencoes')->group(function () {
        Route::get('/', [RetencaoController::class, 'listarRetencoes']);
        Route::get('/resumo', [RetencaoController::class, 'resumoRetencoes']);
        Route::get('/autor/{autor_id}', [RetencaoController::class, 'saldosPorAutor']);
        Route::get('/{saldo_id}', [RetencaoController::class, 'obterDetalhes']);
        Route::post('/liberar-obrigatorio', [RetencaoController::class, 'liberarObrigatorio']);
    });

    Route::apiResource('autores', AutorController::class);
    Route::apiResource('categorias', CategoriaController::class);
    Route::apiResource('obras', ObraController::class);
    Route::apiResource('contratos', ContratoController::class);
    Route::apiResource('vendas', VendaController::class);
    Route::apiResource('royalties', RoyaltyController::class);
    Route::apiResource('pagamentos', PagamentoController::class);
    Route::apiResource('apuracoes', ApuracaoController::class);
    Route::apiResource('documentos', DocumentoController::class);
    Route::apiResource('notificacoes', NotificacaoController::class);
    Route::apiResource('logs-sistema', LogSistemaController::class);
    Route::apiResource('clausulas-contratuais', ClausulaContratualController::class);
    Route::apiResource('canal-venda', CanalVendaController::class);
    Route::apiResource('usuarios', UsuarioController::class);
});