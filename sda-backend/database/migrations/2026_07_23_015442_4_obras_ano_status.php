<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
       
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
