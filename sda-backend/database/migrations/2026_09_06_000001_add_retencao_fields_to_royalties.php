<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('royalties', 'valor_retido')) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->decimal('valor_retido', 10, 2)->default(0)->after('valor_final');
                $table->enum('status_retencao', ['nao_retido', 'retido', 'liberado'])->default('nao_retido')->after('valor_retido');
                $table->dateTime('data_liberacao_obrigatoria')->nullable()->after('status_retencao');
                $table->text('motivo_retencao')->nullable()->after('data_liberacao_obrigatoria');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('royalties', 'valor_retido')) {
            Schema::table('royalties', function (Blueprint $table) {
                $table->dropColumn(['valor_retido', 'status_retencao', 'data_liberacao_obrigatoria', 'motivo_retencao']);
            });
        }
    }
};
