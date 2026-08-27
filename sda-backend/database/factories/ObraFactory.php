<?php

namespace Database\Factories;

use App\Models\Autor;
use App\Models\Obra;
use Illuminate\Database\Eloquent\Factories\Factory;

class ObraFactory extends Factory
{
    protected $model = Obra::class;

    public function definition(): array
    {
        return [
            // 'autor_royalty_id' => Autor::factory(),
            'categorias_id_categorias' => $this->faker->numberBetween(1, 25),

            'titulo' => $this->faker->sentence(3),
            'isbn' => $this->faker->isbn13(),
            'tipo_obra' => $this->faker->randomElement(['Livro', 'E-book', 'Revista', 'Artigo']),
            'edicao' => $this->faker->numberBetween(1, 10) . 'a Edicao',
            'ano_publicacao' => $this->faker->year(),
            'preco_capa' => $this->faker->randomFloat(2, 20, 200),
            'status' => $this->faker->randomElement(['publicado', 'rascunho', 'esgotado', 'descontinuado']),
        ];
    }
}
