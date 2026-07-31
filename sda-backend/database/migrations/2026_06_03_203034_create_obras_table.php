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
        Schema::create('obras', function (Blueprint $table) {
            $table->id('id_obras');
             $table->string('titulo');
             $table->string('isbn')->unique();
             $table->string('tipo_obra');
             $table->string('edicao')->nullable();
             $table->string('ano_publicacao')->nullable();
             $table->decimal('preco_capa');
             $table->string('status');
             $table->foreignId('categorias_id_categorias')->constrained('categorias', 'id_categorias');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obras');
    }
};

