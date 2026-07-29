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
        Schema::create('logs_sistema', function (Blueprint $table) {
            $table->id('id_logs_sistema');
            $table->dateTime('data_hora');
            $table->string('tabela_afetada');
            $table->string('acao');
            $table->ipAddress('ip');
            $table->foreignId('usuarios_id_usuarios')->constrained('usuarios', 'id_usuarios');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logs_sistema');
    }
};
