<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('documentos', 'apuracoes_id_apuracoes')) {
            return;
        }

        Schema::table('documentos', function (Blueprint $table) {
            $table->foreignId('apuracoes_id_apuracoes')
                ->after('usuarios_id_usuarios')
                ->constrained('apuracoes', 'id_apuracoes')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('documentos', 'apuracoes_id_apuracoes')) {
            return;
        }

        Schema::table('documentos', function (Blueprint $table) {
            $table->dropForeign(['apuracoes_id_apuracoes']);
            $table->dropColumn('apuracoes_id_apuracoes');
        });
    }
};