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
        Schema::create('documentos', function (Blueprint $table) {
            $table->id('id_documentos');
            $table->string('tipo_documento');
            $table->string('arquivo');
            $table->date('data_geracao');
            $table->foreignId('autores_id_autores')->constrained('autores', 'id_autores');
            $table->foreignId('usuarios_id_usuarios')->constrained('usuarios', 'id_usuarios');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
