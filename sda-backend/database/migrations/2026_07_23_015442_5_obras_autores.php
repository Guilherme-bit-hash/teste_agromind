<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
                    ['obras_id_obras', 'autores_id_autores'],
                    'obras_autores_obra_autor_unique'
                );
            });
        }

    
        if (Schema::hasColumn('obras', 'autores_id_autores')) {
            DB::table('obras')
                ->select(['id_obras', 'autores_id_autores'])
                ->whereNotNull('autores_id_autores')
                ->orderBy('id_obras')
                ->chunkById(100, function ($obras): void {
                    $registros = [];

                    foreach ($obras as $obra) {
                        $registros[] = [
                            'obras_id_obras' => $obra->id_obras,
                            'autores_id_autores' => $obra->autores_id_autores,
                            'percentual_participacao' => 100,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    if ($registros !== []) {
                        DB::table('obras_autores')->insertOrIgnore($registros);
                    }
                }, 'id_obras');

            if ($this->foreignKeyExists('obras', 'obras_autores_id_autores_foreign')) {
                Schema::table('obras', function (Blueprint $table) {
                    $table->dropForeign('obras_autores_id_autores_foreign');
                });
            }

            Schema::table('obras', function (Blueprint $table) {
                $table->dropColumn('autores_id_autores');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('obras', 'autores_id_autores')) {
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
                        MIN(autores_id_autores) AS autores_id_autores
                    FROM obras_autores
                    GROUP BY obras_id_obras
                 ) AS oa
                    ON oa.obras_id_obras = o.id_obras
                 SET o.autores_id_autores = oa.autores_id_autores'
            );
        }

        if (! $this->foreignKeyExists('obras', 'obras_autores_id_autores_foreign')) {
            Schema::table('obras', function (Blueprint $table) {
                $table
                    ->foreign('autores_id_autores', 'obras_autores_id_autores_foreign')
                    ->references('id_autores')
                    ->on('autores')
                    ->nullOnDelete();
            });
        }

        Schema::dropIfExists('obras_autores');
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
