<?php

namespace Database\Factories;

use App\Models\Autor;
use Illuminate\Database\Eloquent\Factories\Factory;

class AutorFactory extends Factory
{
    protected $model = Autor::class;

    public function definition(): array
    {
        return [
            'nome' => $this->faker->name,
            'cpf_cnpj' => $this->faker->cpf(),
            'email' => $this->faker->email,
            'telefone' => $this->faker->phoneNumber,
            'tipo_pessoa' => $this->faker->randomElement(['F', 'J']),
            'logradouro' => $this->faker->streetName,
            'cidade' => $this->faker->city,
            'estado' => $this->faker->state,
            'banco' => $this->faker->randomElement(['Bradesco', 'Itaú', 'Santander', 'Caixa', 'Nubank', 'Banco do Brasil']),
            'agencia' => $this->faker->numberBetween(1000, 9999),
            'conta' => $this->faker->numberBetween(100000, 9999999),
            'pix' => $this->faker->cpf(),
            'ativo' => $this->faker->boolean,
        ];
    }
}
