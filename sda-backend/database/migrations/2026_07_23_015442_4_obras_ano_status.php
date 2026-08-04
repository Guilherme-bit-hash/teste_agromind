<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Parte 4/7 da antiga migration monolítica
 * `2026_07_23_015442_atualizar_modelagem_principal_do_sda`.
 *
 * Seção original: "4. Obras: ano e status".
 */
return new class extends Migration
{
    public function up(): void
    {
        // Limpa anos incompatíveis antes da conversão para YEAR.
        DB::statement(
            "UPDATE obras
             SET ano_publicacao = NULL
             WHERE ano_publicacao IS NOT NULL
               AND (
                    TRIM(ano_publicacao) = ''
                    OR TRIM(ano_publicacao) NOT REGEXP '^[0-9]{4}$'
               )"
        );

        DB::statement(
            'ALTER TABLE obras
             MODIFY ano_publicacao YEAR NULL'
        );

        // Normaliza os status já existentes antes de aplicar o ENUM.
        DB::statement(
            "UPDATE obras
             SET status = CASE
                WHEN LOWER(TRIM(status)) IN (
                    'rascunho',
                    'publicado',
                    'esgotado',
                    'descontinuado'
                )
                THEN LOWER(TRIM(status))
                ELSE 'rascunho'
             END"
        );

        DB::statement(
            "ALTER TABLE obras
             MODIFY status ENUM(
                'rascunho',
                'publicado',
                'esgotado',
                'descontinuado'
             ) NOT NULL DEFAULT 'rascunho'"
        );
    }

    public function down(): void
    {
        DB::statement(
            'ALTER TABLE obras
             MODIFY ano_publicacao VARCHAR(255) NULL'
        );

        DB::statement(
            'ALTER TABLE obras
             MODIFY status VARCHAR(255) NOT NULL'
        );
    }
};
