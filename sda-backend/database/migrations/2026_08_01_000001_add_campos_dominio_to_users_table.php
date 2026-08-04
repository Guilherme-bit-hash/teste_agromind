<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adiciona à tabela `users` os campos que hoje só existem em `usuarios`
     * (que está sendo descontinuada). A partir desta migration, `users` é
     * a única tabela de usuário do sistema.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'ativo')) {
                $table->boolean('ativo')->default(true)->after('role');
            }

            if (!Schema::hasColumn('users', 'ultimo_acesso')) {
                $table->date('ultimo_acesso')->nullable()->after('ativo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'ultimo_acesso')) {
                $table->dropColumn('ultimo_acesso');
            }

            if (Schema::hasColumn('users', 'ativo')) {
                $table->dropColumn('ativo');
            }
        });
    }
};
