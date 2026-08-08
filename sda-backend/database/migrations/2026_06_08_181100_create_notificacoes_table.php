<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('notificacoes', function (Blueprint $table) {
            $table->id('id_notificacoes');
            $table->string('titulo');
            $table->string('mensagem');
            $table->boolean('lida');
            $table->foreignId('users_id')->constrained('users', 'id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificacoes');
    }
};
