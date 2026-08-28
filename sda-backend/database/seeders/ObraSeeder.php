<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Obra;
use App\Models\Autor;
use App\Models\Categoria;
use Carbon\Carbon;

class ObraSeeder extends Seeder
{
    public function run()
    {
        $quantidadeObras = 200;

        $autores = Autor::all();
        if ($autores->isEmpty()) {
            $this->command->warn('Nenhum autor encontrado. Execute AutorSeeder primeiro.');
            return;
        }

        $categorias = Categoria::all();
        if ($categorias->isEmpty()) {
            $this->command->error('Nenhuma categoria encontrada! Execute CategoriaSeeder primeiro.');
            return;
        }

        $this->command->info("Gerando {$quantidadeObras} obras...");

        $tipos = ['Livro Físico', 'E-book', 'Audiobook', 'Coletânea'];
        $status = ['publicado', 'rascunho', 'esgotado', 'descontinuado'];

        for ($i = 0; $i < $quantidadeObras; $i++) {
            $titulo = $this->gerarTitulo();
            $anoPublicacao = rand(2000, 2026);
            $precoCapa = rand(3000, 15000) / 100;
            $edicao = rand(1, 10);

            $categoria = $categorias->random();

            Obra::create([
                'titulo' => $titulo,
                'isbn' => $this->gerarIsbn(),
                'tipo_obra' => $tipos[array_rand($tipos)],
                'edicao' => $edicao,
                'ano_publicacao' => $anoPublicacao,
                'preco_capa' => $precoCapa,
                'status' => $status[array_rand($status)],
                'categorias_id_categorias' => $categoria->id_categorias,
                'autor_royalty_id' => $autores->random()->id_autores,
                'created_at' => Carbon::now()->subDays(rand(1, 365)),
                'updated_at' => Carbon::now(),
            ]);

            if (($i + 1) % 20 == 0) {
                $this->command->info("... " . ($i + 1) . " obras criadas");
            }
        }

        $this->command->info("{$quantidadeObras} obras criadas com sucesso!");
    }

    private function gerarTitulo()
    {
        $prefixos = [
            'A Arte da', 'O Poder do', 'Como', 'Guia', 'Manual', 'Fundamentos da',
            'Introdução à', 'Práticas de', 'Desenvolvimento de', 'Análise de',
            'Estratégias para', 'O Futuro da', 'Inovação em', 'Gestão de',
            'Marketing Digital', 'Inteligência Artificial', 'Design Thinking',
            'Metodologias Ágeis', 'Transformação Digital', 'Data Science',
            'Arquitetura de', 'Programação em', 'Segurança da', 'Banco de Dados',
            'Redes de', 'Sistemas Operacionais', 'Engenharia de Software',
            'UX/UI para', 'Machine Learning em', 'Cloud Computing com'
        ];

        $assuntos = [
            'Programação', 'Desenvolvimento Web', 'UX/UI', 'Design', 'Marketing',
            'Vendas', 'Negócios', 'Empreendedorismo', 'Liderança', 'Gestão de Pessoas',
            'Finanças', 'Investimentos', 'Economia', 'Política', 'Sociedade',
            'Educação', 'Tecnologia', 'Inovação', 'Sustentabilidade', 'Saúde',
            'Computação', 'Cibersegurança', 'Cloud Computing', 'Machine Learning',
            'Inteligência Artificial', 'Blockchain', 'IoT', 'DevOps'
        ];

        return $prefixos[array_rand($prefixos)] . ' ' . $assuntos[array_rand($assuntos)];
    }

    private function gerarIsbn()
    {
        $prefixos = ['978', '979'];
        $prefixo = $prefixos[array_rand($prefixos)];
        $parte1 = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
        $parte2 = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $parte3 = str_pad(rand(0, 9), 1, '0', STR_PAD_LEFT);
        $digito = rand(0, 9);

        return "{$prefixo}-{$parte1}-{$parte2}-{$parte3}-{$digito}";
    }
}