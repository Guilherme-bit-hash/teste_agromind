<?php

namespace Database\Factories;

use App\Models\CanalVenda;
use Illuminate\Database\Eloquent\Factories\Factory;

class CanalVendaFactory extends Factory
{
    protected $model = CanalVenda::class;

    public function definition(): array
    {
        $channelType = $this->faker->randomElement(['MXM', 'SINKE']);
        $channelSellingPoint = $channelType === 'MXM' ? 'Editora Senac' : 'PDV';
        return [
            'nome' => $channelSellingPoint,
            'tipo' => $channelType,
        ];
    }
}
