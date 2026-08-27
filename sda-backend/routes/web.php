<?php

use App\Models\Contrato;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObraController;
Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/contratos/{contrato}/visualizar-pdf',
    function (Contrato $contrato) {
        $contrato->load([
            'obra.autores',
        ]);

        return view('contratos.pdf', [
            'contrato' => $contrato,
        ]);
    }
)->name('contratos.pdf.visualizar');

Route::put('/obras/{obra}/autor-royalty', [ObraController::class, 'atualizarAutorRoyalty'])
    ->name('obras.autor-royalty.update');