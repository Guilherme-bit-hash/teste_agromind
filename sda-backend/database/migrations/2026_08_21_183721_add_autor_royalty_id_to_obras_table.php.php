<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obras', function (Blueprint $table) {
            $table->foreignId('autor_royalty_id')
                ->nullable()
                ->after('categorias_id_categorias')
                ->constrained('autores', 'id_autores')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('obras', function (Blueprint $table) {
            $table->dropForeign(['autor_royalty_id']);
            $table->dropColumn('autor_royalty_id');
        });
    }
};