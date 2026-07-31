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
        Schema::create('clausulas_contratuais', function (Blueprint $table) {
            $table->id('id_clausulas_contratuais');
            $table->string('titulo');
            $table->string('descricao');
            $table->foreignId('contratos_id_contratos')->constrained('contratos', 'id_contratos'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clausulas_contratuais');
    }
};

