<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contratos', function (Blueprint $table) {
            $table->foreignId('obras_id_obras')
                ->after('status')
                ->constrained('obras', 'id_obras');

            $table->foreignId('documentos_id_documentos')
                ->after('obras_id_obras')
                ->constrained('documentos', 'id_documentos');
        });
    }

    public function down(): void
    {
        Schema::table('contratos', function (Blueprint $table) {
            $table->dropForeign(['obras_id_obras']);
            $table->dropForeign(['documentos_id_documentos']);

            $table->dropColumn([
                'obras_id_obras',
                'documentos_id_documentos'
            ]);
        });
    }
};

