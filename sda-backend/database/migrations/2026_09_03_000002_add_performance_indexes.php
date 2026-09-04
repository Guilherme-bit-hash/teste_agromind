<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Índices para as colunas mais usadas em WHERE / ORDER BY / JOIN
     * pelas consultas do sistema (dashboards, listagens e logs).
     * Colunas de FK já possuem índice automático no MySQL.
     */
    public function up(): void
    {
        Schema::table('logs_sistema', function (Blueprint $table) {
            $table->index('data_hora');
            $table->index('tabela_afetada');
            $table->index('acao');
        });

        Schema::table('vendas', function (Blueprint $table) {
            $table->index('data_venda');
            $table->index('competencia');
        });

        Schema::table('royalties', function (Blueprint $table) {
            $table->index('status_pagamento');
            $table->index('competencia');
        });

        Schema::table('obras', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('autores', function (Blueprint $table) {
            $table->index('ativo');
            $table->index('nome');
        });

        Schema::table('pagamentos', function (Blueprint $table) {
            $table->index('data_pagamento');
        });

        Schema::table('saldos_retidos', function (Blueprint $table) {
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('logs_sistema', function (Blueprint $table) {
            $table->dropIndex(['data_hora']);
            $table->dropIndex(['tabela_afetada']);
            $table->dropIndex(['acao']);
        });

        Schema::table('vendas', function (Blueprint $table) {
            $table->dropIndex(['data_venda']);
            $table->dropIndex(['competencia']);
        });

        Schema::table('royalties', function (Blueprint $table) {
            $table->dropIndex(['status_pagamento']);
            $table->dropIndex(['competencia']);
        });

        Schema::table('obras', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('autores', function (Blueprint $table) {
            $table->dropIndex(['ativo']);
            $table->dropIndex(['nome']);
        });

        Schema::table('pagamentos', function (Blueprint $table) {
            $table->dropIndex(['data_pagamento']);
        });

        Schema::table('saldos_retidos', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};
