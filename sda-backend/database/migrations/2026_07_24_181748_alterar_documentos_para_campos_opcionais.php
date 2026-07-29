<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE documentos
            MODIFY autores_id_autores BIGINT UNSIGNED NULL
        ");

        DB::statement("
            ALTER TABLE documentos
            MODIFY usuarios_id_usuarios BIGINT UNSIGNED NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE documentos
            MODIFY autores_id_autores BIGINT UNSIGNED NOT NULL
        ");

        DB::statement("
            ALTER TABLE documentos
            MODIFY usuarios_id_usuarios BIGINT UNSIGNED NOT NULL
        ");
    }
};