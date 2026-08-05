<?php

use App\Models\Contrato;
use Illuminate\Support\Facades\Route;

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