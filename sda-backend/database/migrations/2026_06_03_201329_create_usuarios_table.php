<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * NOTA: esta tabela é temporária. A partir da migration
     * `2026_08_01_000001_add_campos_dominio_to_users_table` e
     * `2026_08_01_000002_mudar_apuracoes_usuario_para_users_table`,
     * `users` passa a ser a única tabela de usuário do sistema.
     * `usuarios` é removida por
     * `2026_08_01_000099_drop_usuarios_table` assim que todas as
     * referências forem migradas.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuarios');
            $table->string('nome');
            $table->string('email')->unique();
            $table->string('senha');
            $table->boolean('ativo')->default(true);
            $table->date('ultimo_acesso')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};


