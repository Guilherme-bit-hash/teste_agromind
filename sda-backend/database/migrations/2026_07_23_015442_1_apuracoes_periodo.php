<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Parte 1/7 da antiga migration monolítica
 * `2026_07_23_015442_atualizar_modelagem_principal_do_sda`.
 *
 * Seção original: "1. Apurações".
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('apuracoes', 'periodo_fim')) {
            Schema::table('apuracoes', function (Blueprint $table) {
                $table
                    ->date('periodo_fim')
                    ->nullable()
                    ->after('periodo_inicio');
            });
        }

        DB::statement(
            'ALTER TABLE apuracoes
             MODIFY periodo_inicio DATE NOT NULL'
        );
    }

    public function down(): void
    {
        DB::statement(
            'ALTER TABLE apuracoes
             MODIFY periodo_inicio VARCHAR(255) NOT NULL'
        );

        if (Schema::hasColumn('apuracoes', 'periodo_fim')) {
            Schema::table('apuracoes', function (Blueprint $table) {
                $table->dropColumn('periodo_fim');
            });
        }
    }
};
