<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Desabilitar constraints para evitar erros de chave estrangeira
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        $this->call([
            UsuariosSeeder::class,
            CategoriaSeeder::class,
            AutorSeeder::class,
            ObraSeeder::class,
            ContratoSeeder::class,
            VendaSeeder::class,
        ]);

        // Reabilitar constraints
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('✅ Todos os seeders foram executados com sucesso!');
    }
}