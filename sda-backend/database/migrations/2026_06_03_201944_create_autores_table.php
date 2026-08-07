<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autores', function (Blueprint $table) {
            $table->id('id_autores');
            $table->string('nome');
            $table->string('cpf_cnpj')->unique();
            $table->string('email')->unique();
            $table->string('telefone')->nullable();
            $table->string('tipo_pessoa');
            $table->string('logradouro')->nullable();
            $table->string('cidade')->nullable();
            $table->string('estado')->nullable();
            $table->string('banco')->nullable();
            $table->string('agencia')->nullable();
            $table->string('conta')->nullable();
            $table->string('pix')->nullable()->unique();
            $table->boolean('ativo');
            $table->timestamps();
        });

        // Adiciona a FK em users após autores existir
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('autor_id')
                ->references('id_autores')
                ->on('autores')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['autor_id']);
        });

        Schema::dropIfExists('autores');
    }
};