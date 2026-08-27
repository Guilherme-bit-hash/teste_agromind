<?php

namespace Database\Factories;

use App\Models\Importacao;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ImportacaoFactory extends Factory
{
    protected $model = Importacao::class;

    public function definition(): array
    {
        return [
            'users_id' => User::factory(),

            'status' => $this->faker->randomElement(['pendente', 'processando', 'concluido', 'erro', 'cancelado']),
            'origem' => $this->faker->randomElement(['MXM', 'SINKE']),
            'arquivo' => $this->faker->uuid() . '.csv',
            'nome_arquivo' => 'importacao_' . $this->faker->date('Ymd') . '.csv',
            'caminho_arquivo' => 'importacoes/' . $this->faker->uuid() . '.csv',
            'competencia' => now()->format('Y-m'),
            'protocolo' => $this->faker->uuid(),
            'hash' => $this->faker->md5(),
            'total_registros' => $this->faker->numberBetween(100, 1000),
            'registros_validos' => $this->faker->numberBetween(50, 100),
            'registros_rejeitados' => 0,
            'valor_total' => $this->faker->randomFloat(2, 1000, 10000),
            'processado_em' => now()->format('Y-m-d H:i:s'),
        ];
    }
}
