<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contrato;
use App\Models\Obra;
use Carbon\Carbon;

class ContratoSeeder extends Seeder
{
    public function run()
    {
        $obras = Obra::all();
        if ($obras->isEmpty()) {
            $this->command->warn('Nenhuma obra encontrada. Execute ObraSeeder primeiro.');
            return;
        }

        $quantidadeContratos = $obras->count();

        $this->command->info("Gerando {$quantidadeContratos} contratos...");

        $tipos = ['royalty', 'cessao', 'coedicao'];
        $status = [1, 0];
        $percentuais = [5, 7, 8, 10, 12, 15];

        $i = 0;
        foreach ($obras as $obra) {
            $dataInicio = Carbon::now()->subYears(rand(0, 5))->subMonths(rand(0, 11));
            $dataFim = $dataInicio->copy()->addYears(rand(1, 5));

            Contrato::create([
                'numero_contrato' => $this->gerarNumeroContrato($i + 1),
                'obras_id_obras' => $obra->id_obras,
                'tipo_contrato' => $tipos[array_rand($tipos)],
                'percentual_royalty' => $percentuais[array_rand($percentuais)],
                'adiantamento' => rand(0, 50000) / 100,
                'data_inicio' => $dataInicio,
                'data_fim' => $dataFim,
                'status' => $status[array_rand($status)],
                'created_at' => $dataInicio,
                'updated_at' => now(),
            ]);

            $i++;

            if ($i % 20 == 0) {
                $this->command->info("... {$i} contratos criados");
            }
        }

        $this->command->info("{$quantidadeContratos} contratos criados com sucesso!");
    }

    private function gerarNumeroContrato($sequencia)
    {
        $ano = Carbon::now()->year;
        return 'C' . str_pad($sequencia, 4, '0', STR_PAD_LEFT) . '/' . $ano;
    }
}