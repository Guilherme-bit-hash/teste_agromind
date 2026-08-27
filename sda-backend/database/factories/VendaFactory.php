<?php

namespace Database\Factories;

use App\Models\Venda;
use App\Models\Obra;
use App\Models\CanalVenda;
use App\Models\Importacao;
use Illuminate\Database\Eloquent\Factories\Factory;

class VendaFactory extends Factory
{
    protected $model = Venda::class;

    public function definition(): array
    {
        return [
            'obras_id_obras' => Obra::factory(),
            'importacoes_id_importacoes' => Importacao::factory(),
            'canal_venda_id_canal_venda' => CanalVenda::factory(),

            'origem' => $this->faker->randomElement(['MXM', 'SINKE']),
            'competencia' => $this->faker->date('Y-m'),
            'data_venda' => $this->faker->date('Y-m-d'),
            'quantidade' => $this->faker->numberBetween(1, 100),
            'valor_bruto' => $this->faker->randomFloat(2, 10, 1000),
            'descontos' => $this->faker->randomFloat(2, 0, 50),
            'valor_liquido' => function (array $attributes) {
                return $attributes['valor_bruto'] - $attributes['descontos'];
            },
            'total_registrados' => $this->faker->numberBetween(1, 10),
        ];
    }
}
