<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Apurações
        |--------------------------------------------------------------------------
        |
        | A tabela original possuía somente um status booleano e uma data inicial.
        | Estes campos permitem controlar todo o fluxo trimestral.
        |
        */

        Schema::table('apuracoes', function (Blueprint $table) {
            $table
                ->date('periodo_fim')
                ->nullable()
                ->after('periodo_inicio');

            $table
                ->unsignedTinyInteger('trimestre')
                ->nullable()
                ->after('periodo_fim');

            $table
                ->unsignedSmallInteger('ano')
                ->nullable()
                ->after('trimestre');

            $table
                ->string('etapa', 40)
                ->default('verificacao')
                ->after('status');

            $table
                ->string('situacao', 40)
                ->default('em_andamento')
                ->after('etapa');

            $table
                ->unsignedInteger('total_importacoes')
                ->default(0)
                ->after('situacao');

            $table
                ->unsignedInteger('total_vendas')
                ->default(0)
                ->after('total_importacoes');

            $table
                ->unsignedInteger('total_autores')
                ->default(0)
                ->after('total_vendas');

            $table
                ->unsignedInteger('total_documentos')
                ->default(0)
                ->after('total_autores');

            $table
                ->decimal('valor_bruto', 15, 2)
                ->default(0)
                ->after('total_documentos');

            $table
                ->decimal('valor_royalties', 15, 2)
                ->default(0)
                ->after('valor_bruto');

            $table
                ->timestamp('calculado_em')
                ->nullable()
                ->after('valor_royalties');

            $table
                ->timestamp('documentos_gerados_em')
                ->nullable()
                ->after('calculado_em');

            $table
                ->timestamp('enviado_financeiro_em')
                ->nullable()
                ->after('documentos_gerados_em');

            $table
                ->timestamp('concluido_em')
                ->nullable()
                ->after('enviado_financeiro_em');

            $table
                ->text('observacoes')
                ->nullable()
                ->after('concluido_em');

            $table->unique(
                ['ano', 'trimestre'],
                'apuracoes_ano_trimestre_unique'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Usuário temporariamente opcional
        |--------------------------------------------------------------------------
        |
        | O login do frontend ainda está mockado. Portanto, uma apuração precisa
        | poder ser criada mesmo sem um usuário autenticado.
        |
        */

        if (Schema::hasColumn('apuracoes', 'users_id')) {
            Schema::table('apuracoes', function (Blueprint $table) {
                $table->foreignId('users_id')->nullable()->change();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Royalties
        |--------------------------------------------------------------------------
        |
        | Cada royalty calculado precisa informar de qual apuração e obra surgiu.
        |
        */

        Schema::table('royalties', function (Blueprint $table) {
            $table
                ->foreignId('apuracoes_id_apuracoes')
                ->nullable()
                ->after('id_royalties')
                ->constrained('apuracoes', 'id_apuracoes')
                ->cascadeOnDelete();

            $table
                ->foreignId('obras_id_obras')
                ->nullable()
                ->after('autores_id_autores')
                ->constrained('obras', 'id_obras')
                ->nullOnDelete();

            $table
                ->unsignedInteger('quantidade_vendida')
                ->default(0)
                ->after('obras_id_obras');

            $table
                ->decimal('valor_liquido_vendas', 15, 2)
                ->default(0)
                ->after('quantidade_vendida');

            $table
                ->string('competencia', 20)
                ->nullable()
                ->after('valor_liquido_vendas');

            $table
                ->text('memoria_calculo')
                ->nullable()
                ->after('competencia');

            $table->index(
                ['apuracoes_id_apuracoes', 'autores_id_autores'],
                'royalties_apuracao_autor_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Documentos
        |--------------------------------------------------------------------------
        |
        | Os demonstrativos gerados passam a pertencer a uma apuração.
        |
        */

        Schema::table('documentos', function (Blueprint $table) {
            $table
                ->foreignId('apuracoes_id_apuracoes')
                ->nullable()
                ->after('id_documentos')
                ->constrained('apuracoes', 'id_apuracoes')
                ->cascadeOnDelete();

            $table
                ->foreignId('royalties_id_royalties')
                ->nullable()
                ->after('apuracoes_id_apuracoes')
                ->constrained('royalties', 'id_royalties')
                ->nullOnDelete();

            $table
                ->string('nome_arquivo')
                ->nullable()
                ->after('arquivo');

            $table
                ->string('mime_type', 100)
                ->nullable()
                ->after('nome_arquivo');

            $table
                ->unsignedBigInteger('tamanho')
                ->nullable()
                ->after('mime_type');

            $table
                ->string('status', 30)
                ->default('gerado')
                ->after('tamanho');

            $table->index(
                'apuracoes_id_apuracoes',
                'documentos_apuracao_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Vendas
        |--------------------------------------------------------------------------
        |
        | Permite identificar qual importação originou cada venda.
        |
        */

        Schema::table('vendas', function (Blueprint $table) {
            $table
                ->foreignId('importacoes_id_importacoes')
                ->nullable()
                ->after('id_vendas')
                ->constrained('importacoes', 'id_importacoes')
                ->nullOnDelete();

            $table
                ->string('origem', 30)
                ->nullable()
                ->after('importacoes_id_importacoes');

            $table
                ->string('competencia', 7)
                ->nullable()
                ->after('origem');

            $table->index(
                ['competencia', 'origem'],
                'vendas_competencia_origem_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('vendas', function (Blueprint $table) {
            $table->dropIndex('vendas_competencia_origem_index');

            $table->dropConstrainedForeignId(
                'importacoes_id_importacoes'
            );

            $table->dropColumn([
                'origem',
                'competencia',
            ]);
        });

        Schema::table('documentos', function (Blueprint $table) {
            $table->dropIndex('documentos_apuracao_index');

            $table->dropConstrainedForeignId(
                'royalties_id_royalties'
            );

            $table->dropConstrainedForeignId(
                'apuracoes_id_apuracoes'
            );

            $table->dropColumn([
                'nome_arquivo',
                'mime_type',
                'tamanho',
                'status',
            ]);
        });

        Schema::table('royalties', function (Blueprint $table) {
            $table->dropIndex('royalties_apuracao_autor_index');

            $table->dropConstrainedForeignId(
                'obras_id_obras'
            );

            $table->dropConstrainedForeignId(
                'apuracoes_id_apuracoes'
            );

            $table->dropColumn([
                'quantidade_vendida',
                'valor_liquido_vendas',
                'competencia',
                'memoria_calculo',
            ]);
        });

        Schema::table('apuracoes', function (Blueprint $table) {
            $table->dropUnique(
                'apuracoes_ano_trimestre_unique'
            );

            $table->dropColumn([
                'periodo_fim',
                'trimestre',
                'ano',
                'etapa',
                'situacao',
                'total_importacoes',
                'total_vendas',
                'total_autores',
                'total_documentos',
                'valor_bruto',
                'valor_royalties',
                'calculado_em',
                'documentos_gerados_em',
                'enviado_financeiro_em',
                'concluido_em',
                'observacoes',
            ]);
        });

        if (Schema::hasColumn('apuracoes', 'users_id')) {
            DB::statement(
                'ALTER TABLE apuracoes
                 MODIFY users_id BIGINT UNSIGNED NOT NULL'
            );
        }
    }
};