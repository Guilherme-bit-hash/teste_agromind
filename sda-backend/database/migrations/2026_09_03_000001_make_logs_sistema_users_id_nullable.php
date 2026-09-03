<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logs_sistema', function (Blueprint $table) {
            // Remove a FK antiga para poder recriá-la como opcional
            $table->dropForeign(['users_id']);

            $table->foreignId('users_id')
                ->nullable()->change();

            // Ao excluir o usuário, o log é preservado (users_id = null)
            $table->foreign('users_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('logs_sistema', function (Blueprint $table) {
            $table->dropForeign(['users_id']);

            $table->foreignId('users_id')->change();

            $table->foreign('users_id')
                ->references('id')
                ->on('users');
        });
    }
};
