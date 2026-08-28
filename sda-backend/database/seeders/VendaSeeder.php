<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Venda;
use App\Models\Importacao;
use App\Models\Obra;
use App\Models\Autor;
use Carbon\Carbon;

class VendaSeeder extends Seeder
{
    public function run()
    {
        $quantidadeVendas = 50000;

        $obras = Obra::all();
        if ($obras->isEmpty()) {
            $this->command->warn('Nenhuma obra encontrada. Execute ObraSeeder primeiro.');
            return;
        }

        $autores = Autor::all();
        if ($autores->isEmpty()) {
            $this->command->warn('Nenhum autor encontrado. Execute AutorSeeder primeiro.');
            return;
        }

        $this->command->info("Gerando {$quantidadeVendas} vendas...");

        $meses = 12;
        $vendasPorMes = ceil($quantidadeVendas / $meses);

        $user = \App\Models\User::where('role', 'analista')->first();
        if (!$user) {
            $user = \App\Models\User::first();
        }

        // Buscar ou criar um canal de venda
        $canal = \App\Models\CanalVenda::first();
        if (!$canal) {
            $canal = \App\Models\CanalVenda::create([
                'nome' => 'Loja Virtual',
                'tipo' => 'online',
            ]);
        }

        for ($i = 0; $i < $meses; $i++) {
            $mes = Carbon::now()->subMonths($i);

            $this->command->info("Processando {$mes->format('m/Y')}...");

            // Importação MXM
            $importacaoMxm = Importacao::create([
                'origem' => 'mxm',
                'competencia' => $mes->format('Y-m'),
                'status' => 'concluido',
                'users_id' => $user->id ?? null,
                'total_registros' => $vendasPorMes,
                'registros_validos' => $vendasPorMes,
                'registros_rejeitados' => 0,
                'valor_total' => $vendasPorMes * 50,
                'arquivo' => 'importacao_mxm_' . $mes->format('Y_m') . '.csv',
                'nome_arquivo' => 'importacao_mxm_' . $mes->format('Y_m') . '.csv',
                'caminho_arquivo' => 'storage/imports/importacao_mxm_' . $mes->format('Y_m') . '.csv',
                'protocolo' => 'PROTOCOL-' . strtoupper(uniqid()),
                'hash' => md5($mes->format('Y-m') . 'mxm' . rand(1000, 9999)),
                'processado_em' => $mes->endOfMonth(),
                'created_at' => $mes->startOfMonth(),
                'updated_at' => $mes->endOfMonth(),
            ]);

            // Importação Sinke
            $importacaoSinke = Importacao::create([
                'origem' => 'sinke',
                'competencia' => $mes->format('Y-m'),
                'status' => 'concluido',
                'users_id' => $user->id ?? null,
                'total_registros' => $vendasPorMes,
                'registros_validos' => $vendasPorMes,
                'registros_rejeitados' => 0,
                'valor_total' => $vendasPorMes * 50,
                'arquivo' => 'importacao_sinke_' . $mes->format('Y_m') . '.csv',
                'nome_arquivo' => 'importacao_sinke_' . $mes->format('Y_m') . '.csv',
                'caminho_arquivo' => 'storage/imports/importacao_sinke_' . $mes->format('Y_m') . '.csv',
                'protocolo' => 'PROTOCOL-' . strtoupper(uniqid()),
                'hash' => md5($mes->format('Y-m') . 'sinke' . rand(1000, 9999)),
                'processado_em' => $mes->endOfMonth(),
                'created_at' => $mes->startOfMonth(),
                'updated_at' => $mes->endOfMonth(),
            ]);

            $this->gerarVendas(
                $importacaoMxm->id_importacoes, 
                $vendasPorMes, 
                $obras, 
                $mes, 
                $canal->id_canal_venda,
                'mxm'
            );
            
            $this->gerarVendas(
                $importacaoSinke->id_importacoes, 
                $vendasPorMes, 
                $obras, 
                $mes, 
                $canal->id_canal_venda,
                'sinke'
            );
        }

        $this->command->info('Vendas e importações geradas com sucesso!');
    }

    private function gerarVendas($importacaoId, $quantidade, $obras, $mes, $canalVendaId, $origem)
    {
        $batchSize = 500;
        $totalBatches = ceil($quantidade / $batchSize);

        for ($batch = 0; $batch < $totalBatches; $batch++) {
            $vendas = [];
            $tamanho = min($batchSize, $quantidade - ($batch * $batchSize));

            for ($i = 0; $i < $tamanho; $i++) {
                $obra = $obras->random();
                $quantidadeVendida = rand(1, 50);
                $valorUnitario = rand(3000, 20000) / 100;
                $valorBruto = $quantidadeVendida * $valorUnitario;
                $desconto = rand(0, 20) / 100;
                $valorLiquido = $valorBruto * (1 - $desconto);

                $vendas[] = [
                    'importacoes_id_importacoes' => $importacaoId,
                    'origem' => $origem,
                    'competencia' => $mes->format('Y-m'),
                    'data_venda' => $mes->copy()->addDays(rand(1, 28))->format('Y-m-d'),
                    'quantidade' => $quantidadeVendida,
                    'valor_bruto' => round($valorBruto, 2),
                    'descontos' => round($desconto, 2),
                    'valor_liquido' => round($valorLiquido, 2),
                    'total_registrados' => $quantidadeVendida,
                    'obras_id_obras' => $obra->id_obras,
                    'canal_venda_id_canal_venda' => $canalVendaId,
                    'created_at' => $mes->copy()->addDays(rand(1, 28)),
                    'updated_at' => $mes->copy()->addDays(rand(1, 28)),
                ];
            }

            Venda::insert($vendas);
            unset($vendas);
        }
    }
}