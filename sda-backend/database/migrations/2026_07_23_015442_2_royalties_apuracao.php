<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Parte 2/7 da antiga migration monolítica
 * `2026_07_23_015442_atualizar_modelagem_principal_do_sda`.
 *
 * Seção original: "2. Royalties vinculados à apuração".
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('royalties', 'apuracoes_id_apuracoes')) {
            Schema::table('royalties', function (Blueprint $table) {
                $table
                    ->unsignedBigInteger('apuracoes_id_apuracoes')
                    ->nullable()
                    ->after('id_royalties');
            });
        }

        if (! $this->foreignKeyExists('royalties', 'royalties_apuracoes_id_apuracoes_foreign')) {
            Schema::table('royalties', function (Blueprint $table) {
                $table
                    ->foreign('apuracoes_id_apuracoes', 'royalties_apuracoes_id_apuracoes_foreign')
                    ->references('id_apuracoes')
                    ->on('apuracoes')
                    ->nullOnDelete();
            });
        }

        if (! $this->indexExists('royalties', 'royalties_apuracao_index')) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->index('apuracoes_id_apuracoes', 'royalties_apuracao_index');
            });
        }
    }

    public function down(): void
    {
        if ($this->indexExists('royalties', 'royalties_apuracao_index')) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->dropIndex('royalties_apuracao_index');
            });
        }

        if ($this->foreignKeyExists('royalties', 'royalties_apuracoes_id_apuracoes_foreign')) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->dropForeign('royalties_apuracoes_id_apuracoes_foreign');
            });
        }

        if (Schema::hasColumn('royalties', 'apuracoes_id_apuracoes')) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->dropColumn('apuracoes_id_apuracoes');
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
