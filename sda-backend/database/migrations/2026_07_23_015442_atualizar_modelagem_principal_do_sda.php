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
        | 1. Apurações
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | 2. Royalties vinculados à apuração
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasColumn('royalties', 'apuracoes_id_apuracoes')) {
            Schema::table('royalties', function (Blueprint $table) {
                $table
                    ->unsignedBigInteger('apuracoes_id_apuracoes')
                    ->nullable()
                    ->after('id_royalties');
            });
        }

        if (
            !$this->foreignKeyExists(
                'royalties',
                'royalties_apuracoes_id_apuracoes_foreign'
            )
        ) {
            Schema::table('royalties', function (Blueprint $table) {
                $table
                    ->foreign(
                        'apuracoes_id_apuracoes',
                        'royalties_apuracoes_id_apuracoes_foreign'
                    )
                    ->references('id_apuracoes')
                    ->on('apuracoes')
                    ->nullOnDelete();
            });
        }

        if (
            !$this->indexExists(
                'royalties',
                'royalties_apuracao_index'
            )
        ) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->index(
                    'apuracoes_id_apuracoes',
                    'royalties_apuracao_index'
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Apurações x vendas
        |--------------------------------------------------------------------------
        */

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

                /*
                 * Uma venda só pode integrar uma apuração.
                 */
                $table->unique(
                    'vendas_id_vendas',
                    'apuracoes_vendas_venda_unique'
                );

                $table->index(
                    [
                        'apuracoes_id_apuracoes',
                        'royalties_id_royalties',
                    ],
                    'apuracoes_vendas_apuracao_royalty_index'
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Obras: ano e status
        |--------------------------------------------------------------------------
        */

        /*
         * Limpa anos incompatíveis antes da conversão para YEAR.
         */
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

        /*
         * Normaliza os status já existentes antes de aplicar o ENUM.
         */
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

        /*
        |--------------------------------------------------------------------------
        | 5. Obras x autores
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('obras_autores')) {
            Schema::create('obras_autores', function (Blueprint $table) {
                $table->id('id_obras_autores');

                $table
                    ->foreignId('obras_id_obras')
                    ->constrained('obras', 'id_obras')
                    ->cascadeOnDelete();

                $table
                    ->foreignId('autores_id_autores')
                    ->constrained('autores', 'id_autores')
                    ->cascadeOnDelete();

                $table
                    ->decimal('percentual_participacao', 5, 2)
                    ->default(100);

                $table->timestamps();

                $table->unique(
                    [
                        'obras_id_obras',
                        'autores_id_autores',
                    ],
                    'obras_autores_obra_autor_unique'
                );
            });
        }

        /*
         * Migra os vínculos antigos de autoria para a tabela pivô.
         */
        if (Schema::hasColumn('obras', 'autores_id_autores')) {
            DB::table('obras')
                ->select([
                    'id_obras',
                    'autores_id_autores',
                ])
                ->whereNotNull('autores_id_autores')
                ->orderBy('id_obras')
                ->chunkById(
                    100,
                    function ($obras): void {
                        $registros = [];

                        foreach ($obras as $obra) {
                            $registros[] = [
                                'obras_id_obras' =>
                                    $obra->id_obras,

                                'autores_id_autores' =>
                                    $obra->autores_id_autores,

                                'percentual_participacao' => 100,

                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }

                        if ($registros !== []) {
                            DB::table('obras_autores')
                                ->insertOrIgnore($registros);
                        }
                    },
                    'id_obras'
                );

            if (
                $this->foreignKeyExists(
                    'obras',
                    'obras_autores_id_autores_foreign'
                )
            ) {
                Schema::table('obras', function (Blueprint $table) {
                    $table->dropForeign(
                        'obras_autores_id_autores_foreign'
                    );
                });
            }

            Schema::table('obras', function (Blueprint $table) {
                $table->dropColumn('autores_id_autores');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 6. Canal de venda
        |--------------------------------------------------------------------------
        */

        if (
            !Schema::hasColumn(
                'vendas',
                'canal_venda_id_canal_venda'
            )
        ) {
            Schema::table('vendas', function (Blueprint $table) {
                $table
                    ->unsignedBigInteger(
                        'canal_venda_id_canal_venda'
                    )
                    ->nullable()
                    ->after('obras_id_obras');
            });
        }

        /*
         * Migra a relação antiga para vendas.
         */
        if (
            Schema::hasTable('canal_venda')
            && Schema::hasColumn(
                'canal_venda',
                'vendas_id_vendas'
            )
        ) {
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
                 SET v.canal_venda_id_canal_venda =
                    cv.id_canal_venda
                 WHERE v.canal_venda_id_canal_venda IS NULL'
            );

            if (
                $this->foreignKeyExists(
                    'canal_venda',
                    'canal_venda_vendas_id_vendas_foreign'
                )
            ) {
                Schema::table(
                    'canal_venda',
                    function (Blueprint $table) {
                        $table->dropForeign(
                            'canal_venda_vendas_id_vendas_foreign'
                        );
                    }
                );
            }

            Schema::table('canal_venda', function (Blueprint $table) {
                $table->dropColumn('vendas_id_vendas');
            });
        }

        if (
            !$this->foreignKeyExists(
                'vendas',
                'vendas_canal_venda_foreign'
            )
        ) {
            Schema::table('vendas', function (Blueprint $table) {
                $table
                    ->foreign(
                        'canal_venda_id_canal_venda',
                        'vendas_canal_venda_foreign'
                    )
                    ->references('id_canal_venda')
                    ->on('canal_venda')
                    ->nullOnDelete();
            });
        }

        if (
            !$this->indexExists(
                'vendas',
                'vendas_canal_venda_index'
            )
        ) {
            Schema::table('vendas', function (Blueprint $table) {
                $table->index(
                    'canal_venda_id_canal_venda',
                    'vendas_canal_venda_index'
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 7. Contratos
        |--------------------------------------------------------------------------
        */

        /*
         * Converte vírgulas decimais para pontos.
         */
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
                OR percentual_royalty
                   NOT REGEXP '^[0-9]+([.][0-9]{1,2})?$'"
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
                OR adiantamento
                   NOT REGEXP '^[0-9]+([.][0-9]{1,2})?$'"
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

        if (
            Schema::hasColumn(
                'contratos',
                'documentos_id_documentos'
            )
        ) {
            if (
                $this->foreignKeyExists(
                    'contratos',
                    'contratos_documentos_id_documentos_foreign'
                )
            ) {
                Schema::table(
                    'contratos',
                    function (Blueprint $table) {
                        $table->dropForeign(
                            'contratos_documentos_id_documentos_foreign'
                        );
                    }
                );
            }

            if (
                $this->foreignKeyExists(
                    'contratos',
                    'contratos_documentos_foreign'
                )
            ) {
                Schema::table(
                    'contratos',
                    function (Blueprint $table) {
                        $table->dropForeign(
                            'contratos_documentos_foreign'
                        );
                    }
                );
            }

            DB::statement(
                'ALTER TABLE contratos
                 MODIFY documentos_id_documentos
                 BIGINT UNSIGNED NULL'
            );

            Schema::table('contratos', function (Blueprint $table) {
                $table
                    ->foreign(
                        'documentos_id_documentos',
                        'contratos_documentos_foreign'
                    )
                    ->references('id_documentos')
                    ->on('documentos')
                    ->nullOnDelete();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 8. Remove users duplicada
        |--------------------------------------------------------------------------
        */

        Schema::dropIfExists('users');
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Recria users
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();

                $table
                    ->timestamp('email_verified_at')
                    ->nullable();

                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Contratos
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasColumn(
                'contratos',
                'documentos_id_documentos'
            )
        ) {
            if (
                $this->foreignKeyExists(
                    'contratos',
                    'contratos_documentos_foreign'
                )
            ) {
                Schema::table(
                    'contratos',
                    function (Blueprint $table) {
                        $table->dropForeign(
                            'contratos_documentos_foreign'
                        );
                    }
                );
            }

            DB::statement(
                'ALTER TABLE contratos
                 MODIFY documentos_id_documentos
                 BIGINT UNSIGNED NOT NULL'
            );

            Schema::table('contratos', function (Blueprint $table) {
                $table
                    ->foreign(
                        'documentos_id_documentos',
                        'contratos_documentos_id_documentos_foreign'
                    )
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

        /*
        |--------------------------------------------------------------------------
        | Canal de venda
        |--------------------------------------------------------------------------
        */

        if (
            $this->foreignKeyExists(
                'vendas',
                'vendas_canal_venda_foreign'
            )
        ) {
            Schema::table('vendas', function (Blueprint $table) {
                $table->dropForeign(
                    'vendas_canal_venda_foreign'
                );
            });
        }

        if (
            $this->indexExists(
                'vendas',
                'vendas_canal_venda_index'
            )
        ) {
            Schema::table('vendas', function (Blueprint $table) {
                $table->dropIndex(
                    'vendas_canal_venda_index'
                );
            });
        }

        if (
            !Schema::hasColumn(
                'canal_venda',
                'vendas_id_vendas'
            )
        ) {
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
                ON v.canal_venda_id_canal_venda =
                   cv.id_canal_venda
             SET cv.vendas_id_vendas = v.id_vendas'
        );

        if (
            !$this->foreignKeyExists(
                'canal_venda',
                'canal_venda_vendas_id_vendas_foreign'
            )
        ) {
            Schema::table('canal_venda', function (Blueprint $table) {
                $table
                    ->foreign(
                        'vendas_id_vendas',
                        'canal_venda_vendas_id_vendas_foreign'
                    )
                    ->references('id_vendas')
                    ->on('vendas')
                    ->cascadeOnDelete();
            });
        }

        if (
            Schema::hasColumn(
                'vendas',
                'canal_venda_id_canal_venda'
            )
        ) {
            Schema::table('vendas', function (Blueprint $table) {
                $table->dropColumn(
                    'canal_venda_id_canal_venda'
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Obras e autores
        |--------------------------------------------------------------------------
        */

        if (
            !Schema::hasColumn(
                'obras',
                'autores_id_autores'
            )
        ) {
            Schema::table('obras', function (Blueprint $table) {
                $table
                    ->unsignedBigInteger('autores_id_autores')
                    ->nullable()
                    ->after('categorias_id_categorias');
            });
        }

        if (Schema::hasTable('obras_autores')) {
            DB::statement(
                'UPDATE obras AS o
                 INNER JOIN (
                    SELECT
                        obras_id_obras,
                        MIN(autores_id_autores)
                            AS autores_id_autores
                    FROM obras_autores
                    GROUP BY obras_id_obras
                 ) AS oa
                    ON oa.obras_id_obras = o.id_obras
                 SET o.autores_id_autores =
                    oa.autores_id_autores'
            );
        }

        if (
            !$this->foreignKeyExists(
                'obras',
                'obras_autores_id_autores_foreign'
            )
        ) {
            Schema::table('obras', function (Blueprint $table) {
                $table
                    ->foreign(
                        'autores_id_autores',
                        'obras_autores_id_autores_foreign'
                    )
                    ->references('id_autores')
                    ->on('autores')
                    ->nullOnDelete();
            });
        }

        Schema::dropIfExists('obras_autores');

        DB::statement(
            'ALTER TABLE obras
             MODIFY ano_publicacao VARCHAR(255) NULL'
        );

        DB::statement(
            'ALTER TABLE obras
             MODIFY status VARCHAR(255) NOT NULL'
        );

        /*
        |--------------------------------------------------------------------------
        | Apurações e royalties
        |--------------------------------------------------------------------------
        */

        Schema::dropIfExists('apuracoes_vendas');

        if (
            $this->indexExists(
                'royalties',
                'royalties_apuracao_index'
            )
        ) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->dropIndex(
                    'royalties_apuracao_index'
                );
            });
        }

        if (
            $this->foreignKeyExists(
                'royalties',
                'royalties_apuracoes_id_apuracoes_foreign'
            )
        ) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->dropForeign(
                    'royalties_apuracoes_id_apuracoes_foreign'
                );
            });
        }

        if (
            Schema::hasColumn(
                'royalties',
                'apuracoes_id_apuracoes'
            )
        ) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->dropColumn(
                    'apuracoes_id_apuracoes'
                );
            });
        }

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

    /**
     * Verifica a existência de uma chave estrangeira no banco atual.
     */
    private function foreignKeyExists(
        string $table,
        string $constraint
    ): bool {
        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->whereRaw('CONSTRAINT_SCHEMA = DATABASE()')
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $constraint)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();
    }

    /**
     * Verifica a existência de um índice no banco atual.
     */
    private function indexExists(
        string $table,
        string $index
    ): bool {
        return DB::table('information_schema.STATISTICS')
            ->whereRaw('TABLE_SCHEMA = DATABASE()')
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $index)
            ->exists();
    }
};