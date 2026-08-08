<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('canal_venda', function (Blueprint $table) {
            $table->id('id_canal_venda');
            $table->string('nome');
            $table->string('tipo');
            $table->foreignId('vendas_id_vendas')->constrained('vendas', 'id_vendas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        //
    }
};

