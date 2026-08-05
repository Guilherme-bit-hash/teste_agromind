<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('importacoes', function (Blueprint $table) {

            $table->id('id_importacoes');
            $table
                ->string('status', 30)
                ->default('pendente');
            $table
                ->string('origem', 30);
            $table->string('arquivo');
            $table->string('nome_arquivo');
            $table->string('caminho_arquivo');
            $table
                ->string('competencia', 7)
                ->nullable();
            $table
                ->string('protocolo', 80)
                ->unique();
            $table
                ->string('hash', 64)
                ->nullable()
                ->index();
            $table
                ->unsignedInteger('total_registros')
                ->default(0);
            $table
                ->unsignedInteger('registros_validos')
                ->default(0);
            $table
                ->unsignedInteger('registros_rejeitados')
                ->default(0);
            $table
                ->decimal('valor_total', 15, 2)
                ->default(0);
            $table
                ->text('mensagem_erro')
                ->nullable();
            $table
                ->string('caminho_relatorio_erros')
                ->nullable();
            $table
                ->timestamp('processado_em')
                ->nullable();
            $table
                ->foreignId('users_id')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('importacoes');
    }
};