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
        Schema::create('saldos_retidos', function (Blueprint $table) {
            $table->id('id_saldos_retidos');
            $table->decimal('valor');
            $table->boolean('status');
            $table->string('motivo');
            $table->date('data_retencao');
            $table->foreignId('autores_id_autores')->constrained('autores', 'id_autores');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saldos_retidos_table');
    }
};

