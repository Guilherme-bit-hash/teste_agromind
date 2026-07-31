<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autores');
    }
};

