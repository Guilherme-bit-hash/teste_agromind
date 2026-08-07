<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['name' => 'Administrador', 'email' => 'admin@editorasenac.com.br',    'role' => 'admin'],
            ['name' => 'Analista',      'email' => 'analista@editorasenac.com.br', 'role' => 'analista'],
            ['name' => 'Autor',         'email' => 'autor@editorasenac.com.br',    'role' => 'autor'],
        ];

        foreach ($usuarios as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name'              => $u['name'],
                    'role'              => $u['role'],
                    'password'          => Hash::make('123456'),
                    'ativo'             => true,
                    'deve_trocar_senha' => false,
                ]
            );
        }
    }
}