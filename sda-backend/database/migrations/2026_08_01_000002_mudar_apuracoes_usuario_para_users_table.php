<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apuracoes', function (Blueprint $table) {
            $table->dropForeign(['usuarios_id_usuarios']);
            $table->renameColumn('usuarios_id_usuarios', 'user_id');
        });

        // Garante que a coluna aceite NULL antes de criar a FK com
        // nullOnDelete() — ela pode ter vindo NOT NULL da criação original.
        Schema::table('apuracoes', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        Schema::table('apuracoes', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('apuracoes', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->renameColumn('user_id', 'usuarios_id_usuarios');
        });

        Schema::table('apuracoes', function (Blueprint $table) {
            $table->unsignedBigInteger('usuarios_id_usuarios')->nullable(false)->change();
        });

        Schema::table('apuracoes', function (Blueprint $table) {
            $table->foreign('usuarios_id_usuarios')
                ->references('id_usuarios')->on('usuarios')
                ->nullOnDelete();
        });
    }
};