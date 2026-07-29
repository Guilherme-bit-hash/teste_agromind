<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela responsável pelo histórico das importações
     * de arquivos provenientes do MXM e do Sinke.
     */
    public function up(): void
    {
        Schema::create('importacoes', function (Blueprint $table) {

            $table->id('id_importacoes');

            /*
             |--------------------------------------------------------
             | Status da importação
             |--------------------------------------------------------
             | pendente
             | processando
             | concluido
             | erro
             | cancelado
             */
            $table
                ->string('status', 30)
                ->default('pendente');

            /*
             |--------------------------------------------------------
             | Origem do arquivo
             |--------------------------------------------------------
             | mxm
             | sinke
             */
            $table
                ->string('origem', 30);

            /*
             | Caminho legado (compatibilidade)
             */
            $table->string('arquivo');

            /*
             | Nome original enviado pelo usuário
             */
            $table->string('nome_arquivo');

            /*
             | Caminho físico armazenado
             */
            $table->string('caminho_arquivo');

            /*
             | Competência da importação
             | Ex.: 2026-07
             */
            $table
                ->string('competencia', 7)
                ->nullable();

            /*
             | Identificador único da importação
             */
            $table
                ->string('protocolo', 80)
                ->unique();

            /*
             | Hash SHA-256 do arquivo
             | Evita importações duplicadas.
             */
            $table
                ->string('hash', 64)
                ->nullable()
                ->index();

            /*
             | Totais do processamento
             */
            $table
                ->unsignedInteger('total_registros')
                ->default(0);

            $table
                ->unsignedInteger('registros_validos')
                ->default(0);

            $table
                ->unsignedInteger('registros_rejeitados')
                ->default(0);

            /*
             | Valor financeiro encontrado
             */
            $table
                ->decimal('valor_total', 15, 2)
                ->default(0);

            /*
             | Erro geral da importação
             */
            $table
                ->text('mensagem_erro')
                ->nullable();

            /*
             | Relatório CSV/PDF dos registros rejeitados
             */
            $table
                ->string('caminho_relatorio_erros')
                ->nullable();

            /*
             | Data em que o processamento terminou
             */
            $table
                ->timestamp('processado_em')
                ->nullable();

            /*
             | Usuário responsável pela importação
             */
            $table
                ->foreignId('usuarios_id_usuarios')
                ->nullable()
                ->constrained('usuarios', 'id_usuarios')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('importacoes');
    }
};