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
use App\Http\Controllers\SaldoRetidoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VendaController;

/*
|--------------------------------------------------------------------------
| Autenticação pública
|--------------------------------------------------------------------------
*/

Route::post(
    '/register',
    [AuthController::class, 'register']
);

Route::post(
    '/login',
    [AuthController::class, 'login']
);

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
|
| Mantido público temporariamente, conforme a estrutura atual do sistema.
|
*/

Route::prefix('dashboard')->group(function () {
    Route::get(
        '/admin',
        [DashboardController::class, 'admin']
    );

    Route::get(
        '/analista',
        [DashboardController::class, 'analista']
    );

    Route::get(
        '/autor',
        [DashboardController::class, 'autor']
    );
});

/*
|--------------------------------------------------------------------------
| Contratos
|--------------------------------------------------------------------------
*/

Route::get(
    '/contratos/{contrato}/pdf',
    [ContratoController::class, 'pdf']
);

/*
|--------------------------------------------------------------------------
| Importações
|--------------------------------------------------------------------------
|
| As rotas específicas devem permanecer antes das rotas dinâmicas.
|
*/

Route::prefix('importacoes')->group(function () {
    Route::get(
        '/',
        [ImportacaoController::class, 'index']
    );

    Route::get(
        '/integracoes/status',
        [ImportacaoController::class, 'statusIntegracoes']
    );

    Route::post(
        '/arquivo',
        [ImportacaoController::class, 'importarArquivo']
    );

    Route::post(
        '/mxm/sincronizar',
        [ImportacaoController::class, 'sincronizarMxm']
    );

    Route::post(
        '/calcular-royalties',
        [ImportacaoController::class, 'calcularRoyalties']
    );

    Route::get(
        '/{importacao}',
        [ImportacaoController::class, 'show']
    );

    Route::post(
        '/{importacao}/reprocessar',
        [ImportacaoController::class, 'reprocessar']
    );

    Route::get(
        '/{importacao}/erros',
        [ImportacaoController::class, 'relatorioErros']
    );

    Route::delete(
        '/{importacao}',
        [ImportacaoController::class, 'destroy']
    );
});

/*
|--------------------------------------------------------------------------
| Apurações
|--------------------------------------------------------------------------
|
| As rotas específicas devem ficar antes do apiResource.
|
*/

Route::prefix('apuracoes')->group(function () {
    Route::get(
        '/periodo-trimestre',
        [ApuracaoController::class, 'periodoTrimestre']
    );

    Route::post(
        '/{apuracao}/verificar-importacoes',
        [ApuracaoController::class, 'verificarImportacoes']
    );

    Route::post(
        '/calcular',
        [ApuracaoController::class, 'calcular']
    );

    Route::post(
        '/{apuracao}/cancelar',
        [ApuracaoController::class, 'cancelar']
    );

    Route::post(
        '/{apuracao}/gerar-documentos',
        [ApuracaoController::class, 'gerarDocumentos']
    );
});

/*
|--------------------------------------------------------------------------
| Recursos públicos temporários
|--------------------------------------------------------------------------
|
| Esses recursos permanecem públicos enquanto a autenticação completa
| do frontend ainda não foi aplicada a toda a aplicação.
|
*/

Route::apiResource(
    'autores',
    AutorController::class
);

Route::apiResource(
    'categorias',
    CategoriaController::class
);

Route::apiResource(
    'obras',
    ObraController::class
);

Route::apiResource(
    'contratos',
    ContratoController::class
);

Route::apiResource(
    'vendas',
    VendaController::class
);

Route::apiResource(
    'royalties',
    RoyaltyController::class
);

Route::apiResource(
    'pagamentos',
    PagamentoController::class
);

Route::apiResource(
    'saldos-retidos',
    SaldoRetidoController::class
);

Route::apiResource(
    'apuracoes',
    ApuracaoController::class
);

Route::apiResource(
    'documentos',
    DocumentoController::class
);

Route::apiResource(
    'logs-sistema',
    LogSistemaController::class
);

Route::apiResource(
    'clausulas-contratuais',
    ClausulaContratualController::class
);

Route::apiResource(
    'canal-venda',
    CanalVendaController::class
);

/*
|--------------------------------------------------------------------------
| Rotas protegidas por Sanctum
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Autenticação
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    );

    Route::get(
        '/me',
        [AuthController::class, 'me']
    );

    /*
    |--------------------------------------------------------------------------
    | Notificações
    |--------------------------------------------------------------------------
    |
    | A rota específica precisa ficar antes do apiResource para evitar que
    | "marcar-todas-como-lidas" seja interpretado como um ID.
    |
    */

    Route::patch(
        '/notificacoes/marcar-todas-como-lidas',
        [
            NotificacaoController::class,
            'marcarTodasComoLidas',
        ]
    );

    Route::apiResource(
        'notificacoes',
        NotificacaoController::class
    );

    Route::apiResource(
    'usuarios',
    UsuarioController::class
);
});