<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Parte 7/7 da antiga migration monolítica
 * `2026_07_23_015442_atualizar_modelagem_principal_do_sda`.
 *
 * Seção original: "7. Contratos".
 *
 * Normaliza `percentual_royalty` e `adiantamento` (que vinham como
 * texto, às vezes com vírgula decimal) para tipos numéricos, e
 * torna `documentos_id_documentos` opcional.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Converte vírgulas decimais para pontos.
        DB::statement(
            "UPDATE contratos
             SET percentual_royalty =
                REPLACE(TRIM(percentual_royalty), ',', '.')
             WHERE percentual_royalty IS NOT NULL"
        );

        DB::statement(
            "UPDATE contratos
             SET percentual_royalty = '0'
             WHERE percentual_royalty IS NULL
                OR TRIM(percentual_royalty) = ''
                OR percentual_royalty NOT REGEXP '^[0-9]+([.][0-9]{1,2})?$'"
        );

        DB::statement(
            "UPDATE contratos
             SET adiantamento =
                REPLACE(TRIM(adiantamento), ',', '.')
             WHERE adiantamento IS NOT NULL"
        );

        DB::statement(
            "UPDATE contratos
             SET adiantamento = '0'
             WHERE adiantamento IS NULL
                OR TRIM(adiantamento) = ''
                OR adiantamento NOT REGEXP '^[0-9]+([.][0-9]{1,2})?$'"
        );

        DB::statement(
            'ALTER TABLE contratos
             MODIFY percentual_royalty
             DECIMAL(5, 2) NOT NULL DEFAULT 0'
        );

        DB::statement(
            'ALTER TABLE contratos
             MODIFY adiantamento
             DECIMAL(10, 2) NOT NULL DEFAULT 0'
        );

        if (Schema::hasColumn('contratos', 'documentos_id_documentos')) {
            if ($this->foreignKeyExists('contratos', 'contratos_documentos_id_documentos_foreign')) {
                Schema::table('contratos', function (Blueprint $table) {
                    $table->dropForeign('contratos_documentos_id_documentos_foreign');
                });
            }

            if ($this->foreignKeyExists('contratos', 'contratos_documentos_foreign')) {
                Schema::table('contratos', function (Blueprint $table) {
                    $table->dropForeign('contratos_documentos_foreign');
                });
            }

            DB::statement(
                'ALTER TABLE contratos
                 MODIFY documentos_id_documentos
                 BIGINT UNSIGNED NULL'
            );

            Schema::table('contratos', function (Blueprint $table) {
                $table
                    ->foreign('documentos_id_documentos', 'contratos_documentos_foreign')
                    ->references('id_documentos')
                    ->on('documentos')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('contratos', 'documentos_id_documentos')) {
            if ($this->foreignKeyExists('contratos', 'contratos_documentos_foreign')) {
                Schema::table('contratos', function (Blueprint $table) {
                    $table->dropForeign('contratos_documentos_foreign');
                });
            }

            DB::statement(
                'ALTER TABLE contratos
                 MODIFY documentos_id_documentos
                 BIGINT UNSIGNED NOT NULL'
            );

            Schema::table('contratos', function (Blueprint $table) {
                $table
                    ->foreign('documentos_id_documentos', 'contratos_documentos_id_documentos_foreign')
                    ->references('id_documentos')
                    ->on('documentos');
            });
        }

        DB::statement(
            'ALTER TABLE contratos
             MODIFY percentual_royalty
             VARCHAR(255) NOT NULL'
        );

        DB::statement(
            'ALTER TABLE contratos
             MODIFY adiantamento
             VARCHAR(255) NOT NULL'
        );
    }

    private function foreignKeyExists(string $table, string $constraint): bool
    {
        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->whereRaw('CONSTRAINT_SCHEMA = DATABASE()')
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $constraint)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();
    }
};
