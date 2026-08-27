<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Venda;
use App\Models\Obra;
use App\Models\CanalVenda;
use App\Models\Importacao;
use App\Models\User;

class ImportSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * Failed imports
         */
        Importacao::factory()->create([
            'status' => 'erro',
            'total_registros' => 10,
            'registros_validos' => 0,
            'registros_rejeitados' => 10,
            'valor_total' => 0
        ]);

        /**
         * Success imports
         */
        $totalSellings = 25;
        $user = User::factory()->create();
        $obra = Obra::factory()->create();
        $canal = CanalVenda::factory()->create();
        $successfullImport = Importacao::factory()->create([
            'status' => 'concluido',
            'users_id' => $user->id,
            'total_registros' => $totalSellings,
            'registros_validos' => $totalSellings,
            'registros_rejeitados' => 0,
        ]);
        Venda::factory()->count($totalSellings)->create([
            'obras_id_obras' => $obra->id_obras,
            'canal_venda_id_canal_venda' => $canal->id_canal_venda,
            'importacoes_id_importacoes' => $successfullImport->id_importacoes,
        ]);
    }
}
