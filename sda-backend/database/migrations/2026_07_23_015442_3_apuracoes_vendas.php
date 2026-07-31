<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Parte 3/7 da antiga migration monolítica
 * `2026_07_23_015442_atualizar_modelagem_principal_do_sda`.
 *
 * Seção original: "3. Apurações x vendas".
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('apuracoes_vendas')) {
            Schema::create('apuracoes_vendas', function (Blueprint $table) {
                $table->id('id_apuracoes_vendas');

                $table
                    ->foreignId('apuracoes_id_apuracoes')
                    ->constrained('apuracoes', 'id_apuracoes')
                    ->cascadeOnDelete();

                $table
                    ->foreignId('vendas_id_vendas')
                    ->constrained('vendas', 'id_vendas')
                    ->restrictOnDelete();

                $table
                    ->foreignId('royalties_id_royalties')
                    ->nullable()
                    ->constrained('royalties', 'id_royalties')
                    ->nullOnDelete();

                $table->timestamps();

                // Uma venda só pode integrar uma apuração.
                $table->unique('vendas_id_vendas', 'apuracoes_vendas_venda_unique');

                $table->index(
                    ['apuracoes_id_apuracoes', 'royalties_id_royalties'],
                    'apuracoes_vendas_apuracao_royalty_index'
                );
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('apuracoes_vendas');
    }
};
