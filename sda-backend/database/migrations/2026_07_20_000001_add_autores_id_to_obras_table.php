<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obras', function (Blueprint $table) {
            $table->foreignId('autores_id_autores')
                ->after('categorias_id_categorias')
                ->nullable()
                ->constrained('autores', 'id_autores')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('obras', function (Blueprint $table) {
            $table->dropForeign(['autores_id_autores']);
            $table->dropColumn('autores_id_autores');
        });
    }
};


