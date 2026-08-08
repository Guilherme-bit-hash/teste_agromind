<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nome' => 'Romance', 'descricao' => 'Obras literárias com narrativa ficcional centrada em relacionamentos e emoções'],
            ['nome' => 'Ficção Científica', 'descricao' => 'Obras que exploram cenários futuristas, tecnologia avançada e descobertas científicas'],
            ['nome' => 'Fantasia', 'descricao' => 'Obras com elementos mágicos, mundos imaginários e criaturas fantásticas'],
            ['nome' => 'Mistério / Suspense', 'descricao' => 'Obras que envolvem crimes, enigmas e tramas de investigação'],
            ['nome' => 'Terror', 'descricao' => 'Obras que provocam medo, apreensão e suspense psicológico'],
            ['nome' => 'Ação e Aventura', 'descricao' => 'Narrativas dinâmicas com conflitos físicos, exploração e riscos'],
            ['nome' => 'Drama', 'descricao' => 'Obras com conflitos emocionais intensos e desenvolvimento profundo de personagens'],
            ['nome' => 'Comédia', 'descricao' => 'Obras com tom leve e humorístico, visando entreter e divertir'],
            ['nome' => 'Poesia', 'descricao' => 'Obras em verso que exploram linguagem estética e expressão lírica'],
            ['nome' => 'Conto', 'descricao' => 'Narrativas curtas com enredo condensado e poucos personagens'],
            ['nome' => 'Crônica', 'descricao' => 'Textos breves que retratam o cotidiano com olhar crítico ou humorístico'],
            ['nome' => 'Biografia', 'descricao' => 'Obras que narram a vida de uma pessoa real'],
            ['nome' => 'Auto ajuda', 'descricao' => 'Livros com orientações para desenvolvimento pessoal e profissional'],
            ['nome' => 'História', 'descricao' => 'Obras que analisam eventos passados e suas implicações'],
            ['nome' => 'Filosofia', 'descricao' => 'Obras que discutem questões fundamentais sobre existência, conhecimento e ética'],
            ['nome' => 'Ciências', 'descricao' => 'Obras de divulgação científica e estudos das ciências naturais e exatas'],
            ['nome' => 'Tecnologia', 'descricao' => 'Obras sobre computação, engenharia e inovações tecnológicas'],
            ['nome' => 'Direito', 'descricao' => 'Obras jurídicas, legislação e doutrina'],
            ['nome' => 'Educação / Didático', 'descricao' => 'Materiais pedagógicos e livros didáticos para ensino'],
            ['nome' => 'Infantojuvenil', 'descricao' => 'Obras voltadas para crianças e adolescentes'],
            ['nome' => 'HQ / Graphic Novel', 'descricao' => 'Histórias em quadrinhos e romances gráficos'],
            ['nome' => 'Gastronomia', 'descricao' => 'Livros de culinária, receitas e cultura alimentar'],
            ['nome' => 'Arte e Fotografia', 'descricao' => 'Obras sobre artes visuais, música, cinema e fotografia'],
            ['nome' => 'Religião / Espiritualidade', 'descricao' => 'Obras sobre fé, teologia e práticas espirituais'],
            ['nome' => 'Esportes', 'descricao' => 'Obras sobre modalidades esportivas, treinamento e lazer'],
        ];

        foreach ($categorias as $cat) {
            Categoria::firstOrCreate(
                ['nome' => $cat['nome']],
                ['descricao' => $cat['descricao']]
            );
        }

        $this->command->info(count($categorias) . ' categorias inseridas/verificadas com sucesso!');
    }
}
