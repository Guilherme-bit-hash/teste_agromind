<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('documentos', 'autores_id_autores')) {
            DB::statement("
                ALTER TABLE documentos
                MODIFY autores_id_autores BIGINT UNSIGNED NULL
            ");
        }

        if (Schema::hasColumn('documentos', 'usuarios_id_usuarios')) {
            DB::statement("
                ALTER TABLE documentos
                MODIFY usuarios_id_usuarios BIGINT UNSIGNED NULL
            ");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('documentos', 'autores_id_autores')) {
            DB::statement("
                ALTER TABLE documentos
                MODIFY autores_id_autores BIGINT UNSIGNED NOT NULL
            ");
        }

        if (Schema::hasColumn('documentos', 'usuarios_id_usuarios')) {
            DB::statement("
                ALTER TABLE documentos
                MODIFY usuarios_id_usuarios BIGINT UNSIGNED NOT NULL
            ");
        }
    }
};