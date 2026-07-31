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
        Schema::create('royalties', function (Blueprint $table) {
            $table->id('id_royalties');
            $table->decimal('valor_bruto');
            $table->decimal('percentual');
            $table->decimal('impostos');
            $table->decimal('valor_calculado');
            $table->decimal('valor_final');
            $table->boolean('status_pagamento');
            $table->foreignId('autores_id_autores')->constrained('autores', 'id_autores');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('royalties');
    }
};

