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
        Schema::create('apuracoes', function (Blueprint $table) {
            $table->id('id_apuracoes');
            $table->boolean('status');
            $table->date('data_processamento');
            $table->string('periodo_inicio');
            $table->foreignId('usuarios_id_usuarios')->constrained('usuarios', 'id_usuarios');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apuracoes');
    }
};
