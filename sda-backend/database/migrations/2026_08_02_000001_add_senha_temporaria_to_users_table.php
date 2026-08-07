<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
     * 👉 MIGRATION NOVA
     *
     * Adiciona dois campos em users:
     *
     * deve_trocar_senha (boolean, default true):
     *   → flag que indica se o usuário ainda não trocou a senha inicial.
     *   → Quando true, o sistema redireciona para a tela de troca de senha
     *     logo após o primeiro login.
     *   → Vira false quando o usuário define sua própria senha.
     *
     * senha_temporaria (string, nullable):
     *   → Guarda a senha gerada automaticamente no cadastro do autor,
     *     apenas para referência interna (ex: exibir no painel admin).
     *   → Não é a senha real — a senha real fica em password (hash).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('deve_trocar_senha')->default(true)->after('ativo');
            $table->string('senha_temporaria')->nullable()->after('deve_trocar_senha');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['deve_trocar_senha', 'senha_temporaria']);
        });
    }
};
