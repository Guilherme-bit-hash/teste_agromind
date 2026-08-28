<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        $this->call([
            UsuariosSeeder::class,
            CategoriaSeeder::class,
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('✅ Seeders com dados reais executados com sucesso!');
        $this->command->info('⚠️ Autores, Obras, Contratos e Vendas devem ser cadastrados manualmente.');
    }
}