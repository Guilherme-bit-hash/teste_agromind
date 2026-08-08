<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
     * MUDANÇAS:
     * 👉 Removida a FK para 'usuarios' (tabela eliminada do sistema).
     *    Substituída por 'user_id' referenciando 'users.id' diretamente.
     *
     *    Isso elimina a necessidade das migrations:
     *      - 2026_08_01_000002_mudar_apuracoes_usuario_para_users_table
     *
     *    nullable() porque uma apuração pode existir sem usuário vinculado.
     *    nullOnDelete() para não quebrar se o usuário for excluído.
     */
    public function up(): void
    {
        Schema::create('apuracoes', function (Blueprint $table) {
            $table->id('id_apuracoes');
            $table->boolean('status');
            $table->date('data_processamento');
            $table->string('periodo_inicio');
            // 👉 ALTERADO: era usuarios_id_usuarios → agora user_id
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apuracoes');
    }
};