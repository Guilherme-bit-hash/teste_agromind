<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Parte 6/7 da antiga migration monolítica
 * `2026_07_23_015442_atualizar_modelagem_principal_do_sda`.
 *
 * Seção original: "6. Canal de venda".
 *
 * Inverte a direção do relacionamento: antes `canal_venda` guardava
 * `vendas_id_vendas`; agora `vendas` guarda `canal_venda_id_canal_venda`.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('vendas', 'canal_venda_id_canal_venda')) {
            Schema::table('vendas', function (Blueprint $table) {
                $table
                    ->unsignedBigInteger('canal_venda_id_canal_venda')
                    ->nullable()
                    ->after('obras_id_obras');
            });
        }

        // Migra a relação antiga para vendas.
        if (Schema::hasTable('canal_venda') && Schema::hasColumn('canal_venda', 'vendas_id_vendas')) {
            DB::statement(
                'UPDATE vendas AS v
                 INNER JOIN (
                    SELECT
                        vendas_id_vendas,
                        MIN(id_canal_venda) AS id_canal_venda
                    FROM canal_venda
                    WHERE vendas_id_vendas IS NOT NULL
                    GROUP BY vendas_id_vendas
                 ) AS cv
                    ON cv.vendas_id_vendas = v.id_vendas
                 SET v.canal_venda_id_canal_venda = cv.id_canal_venda
                 WHERE v.canal_venda_id_canal_venda IS NULL'
            );

            if ($this->foreignKeyExists('canal_venda', 'canal_venda_vendas_id_vendas_foreign')) {
                Schema::table('canal_venda', function (Blueprint $table) {
                    $table->dropForeign('canal_venda_vendas_id_vendas_foreign');
                });
            }

            Schema::table('canal_venda', function (Blueprint $table) {
                $table->dropColumn('vendas_id_vendas');
            });
        }

        if (! $this->foreignKeyExists('vendas', 'vendas_canal_venda_foreign')) {
            Schema::table('vendas', function (Blueprint $table) {
                $table
                    ->foreign('canal_venda_id_canal_venda', 'vendas_canal_venda_foreign')
                    ->references('id_canal_venda')
                    ->on('canal_venda')
                    ->nullOnDelete();
            });
        }

        if (! $this->indexExists('vendas', 'vendas_canal_venda_index')) {
            Schema::table('vendas', function (Blueprint $table) {
                $table->index('canal_venda_id_canal_venda', 'vendas_canal_venda_index');
            });
        }
    }

    public function down(): void
    {
        if ($this->foreignKeyExists('vendas', 'vendas_canal_venda_foreign')) {
            Schema::table('vendas', function (Blueprint $table) {
                $table->dropForeign('vendas_canal_venda_foreign');
            });
        }

        if ($this->indexExists('vendas', 'vendas_canal_venda_index')) {
            Schema::table('vendas', function (Blueprint $table) {
                $table->dropIndex('vendas_canal_venda_index');
            });
        }

        if (!Schema::hasColumn('canal_venda', 'vendas_id_vendas')) {
            Schema::table('canal_venda', function (Blueprint $table) {
                $table
                    ->unsignedBigInteger('vendas_id_vendas')
                    ->nullable()
                    ->after('tipo');
            });
        }

        DB::statement(
            'UPDATE canal_venda AS cv
             INNER JOIN vendas AS v
                ON v.canal_venda_id_canal_venda = cv.id_canal_venda
             SET cv.vendas_id_vendas = v.id_vendas'
        );

        if (! $this->foreignKeyExists('canal_venda', 'canal_venda_vendas_id_vendas_foreign')) {
            Schema::table('canal_venda', function (Blueprint $table) {
                $table
                    ->foreign('vendas_id_vendas', 'canal_venda_vendas_id_vendas_foreign')
                    ->references('id_vendas')
                    ->on('vendas')
                    ->cascadeOnDelete();
            });
        }

        if (Schema::hasColumn('vendas', 'canal_venda_id_canal_venda')) {
            Schema::table('vendas', function (Blueprint $table) {
                $table->dropColumn('canal_venda_id_canal_venda');
            });
        }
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

    private function indexExists(string $table, string $index): bool
    {
        return DB::table('information_schema.STATISTICS')
            ->whereRaw('TABLE_SCHEMA = DATABASE()')
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $index)
            ->exists();
    }
};
