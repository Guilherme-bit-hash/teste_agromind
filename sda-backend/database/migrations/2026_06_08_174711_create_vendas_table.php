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
        Schema::create('vendas', function (Blueprint $table) {
            $table->id('id_vendas');
            $table->date('data_venda');
            $table->integer('quantidade');
            $table->decimal('valor_bruto');
            $table->decimal('descontos');
            $table->decimal('valor_liquido');
            $table->integer('total_registrados');
            $table->foreignId('obras_id_obras')->constrained('obras', 'id_obras');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendas');
    }
};

