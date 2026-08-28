<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Autor;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AutorSeeder extends Seeder
{
    public function run()
    {
        $quantidadeAutores = 100;

        $this->command->info("Gerando {$quantidadeAutores} autores...");

        $bancos = [
            '001 - Banco do Brasil',
            '033 - Santander',
            '104 - Caixa Econômica Federal',
            '237 - Bradesco',
            '341 - Itaú',
            '260 - NuBank',
            '077 - Banco Inter',
            '212 - Banco Original',
            '422 - Banco Safra',
            '743 - Banco Semear',
        ];

        DB::beginTransaction();

        try {
            for ($i = 0; $i < $quantidadeAutores; $i++) {
                $nome = $this->gerarNome();
                $email = $this->gerarEmailUnico($nome);

                $user = User::create([
                    'name' => $nome,
                    'email' => $email,
                    'password' => Hash::make('password123'),
                    'role' => 'autor',
                    'deve_trocar_senha' => false,
                    'created_at' => now()->subDays(rand(1, 365)),
                    'updated_at' => now(),
                ]);

                if (!$user || !$user->id) {
                    $this->command->error("Falha ao criar usuário para {$nome}");
                    continue;
                }

                Autor::create([
                    'user_id' => $user->id,
                    'nome' => $nome,
                    'email' => $email,
                    'cpf_cnpj' => $this->gerarCpf(),
                    'tipo_pessoa' => 'F',
                    'telefone' => $this->gerarTelefone(),
                    'logradouro' => $this->gerarLogradouro(),
                    'cidade' => $this->gerarCidade(),
                    'estado' => $this->gerarEstado(),
                    'banco' => $bancos[array_rand($bancos)],
                    'agencia' => str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                    'conta' => str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT) . '-' . rand(0, 9),
                    'pix' => $this->gerarPix($email),
                    'ativo' => rand(0, 10) > 1,
                    'created_at' => now()->subDays(rand(1, 365)),
                    'updated_at' => now(),
                ]);

                if (($i + 1) % 10 == 0) {
                    $this->command->info("... " . ($i + 1) . " autores criados");
                }
            }

            DB::commit();
            $this->command->info("{$quantidadeAutores} autores criados com sucesso!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("Erro ao criar autores: " . $e->getMessage());
            throw $e;
        }
    }

    private function gerarEmailUnico($nome)
    {
        $base = strtolower(str_replace(' ', '.', $nome));
        $email = $base . '@email.com';

        $count = User::where('email', $email)->count();
        $sufixo = 1;

        while ($count > 0) {
            $email = $base . $sufixo . '@email.com';
            $count = User::where('email', $email)->count();
            $sufixo++;
        }

        return $email;
    }

    private function gerarNome()
    {
        $nomes = [
            'Joao', 'Maria', 'Jose', 'Ana', 'Pedro', 'Paula', 'Carlos', 'Mariana',
            'Lucas', 'Julia', 'Rafael', 'Isabela', 'Gabriel', 'Larissa', 'Felipe',
            'Amanda', 'Marcelo', 'Camila', 'Bruno', 'Tatiana', 'Ricardo', 'Beatriz',
            'Eduardo', 'Fernanda', 'Andre', 'Patricia', 'Rodrigo', 'Cristina',
            'Daniel', 'Vanessa', 'Fernando', 'Carolina', 'Roberto', 'Adriana',
            'Alexandre', 'Renata', 'Gustavo', 'Juliana', 'Diego', 'Natalia',
            'Thiago', 'Marina', 'Leonardo', 'Bianca', 'Vinicius', 'Leticia'
        ];

        $sobrenomes = [
            'Silva', 'Santos', 'Souza', 'Oliveira', 'Pereira', 'Costa', 'Rodrigues',
            'Martins', 'Ferreira', 'Almeida', 'Carvalho', 'Gomes', 'Lima', 'Ribeiro',
            'Barbosa', 'Mendes', 'Rocha', 'Monteiro', 'Nunes', 'Teixeira', 'Cardoso',
            'Correia', 'Dias', 'Fonseca', 'Guimaraes', 'Henriques', 'Lopes', 'Macedo',
            'Magalhaes', 'Marques', 'Mello', 'Miranda', 'Moreira', 'Neves', 'Nogueira',
            'Pinto', 'Reis', 'Sa', 'Tavares', 'Vieira', 'Xavier'
        ];

        return $nomes[array_rand($nomes)] . ' ' . $sobrenomes[array_rand($sobrenomes)];
    }

    private function gerarCpf()
    {
        $n = [];
        for ($i = 0; $i < 9; $i++) {
            $n[] = rand(0, 9);
        }

        $soma = 0;
        for ($i = 0; $i < 9; $i++) {
            $soma += $n[$i] * (10 - $i);
        }
        $resto = $soma % 11;
        $n[] = $resto < 2 ? 0 : 11 - $resto;

        $soma = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma += $n[$i] * (11 - $i);
        }
        $resto = $soma % 11;
        $n[] = $resto < 2 ? 0 : 11 - $resto;

        return sprintf(
            '%d%d%d.%d%d%d.%d%d%d-%d%d',
            $n[0], $n[1], $n[2], $n[3], $n[4], $n[5],
            $n[6], $n[7], $n[8], $n[9], $n[10]
        );
    }

    private function gerarTelefone()
    {
        $ddds = [
            '11', '12', '13', '14', '15', '16', '17', '18', '19',
            '21', '22', '24', '27', '28',
            '31', '32', '33', '34', '35', '37', '38',
            '41', '42', '43', '44', '45', '46', '47', '48', '49',
            '51', '53', '54', '55',
            '61', '62', '63', '64', '65', '66', '67', '68', '69',
            '71', '73', '74', '75', '77', '79',
            '81', '82', '83', '84', '85', '86', '87', '88', '89',
            '91', '92', '93', '94', '95', '96', '97', '98', '99'
        ];

        $ddd = $ddds[array_rand($ddds)];
        $numero = rand(900000000, 999999999);

        return '(' . $ddd . ') ' . substr($numero, 0, 5) . '-' . substr($numero, 5);
    }

    private function gerarLogradouro()
    {
        $ruas = [
            'Rua das Flores', 'Avenida Paulista', 'Rua Augusta', 'Avenida Brasil',
            'Rua da Consolação', 'Rua Oscar Freire', 'Avenida Faria Lima',
            'Rua Haddock Lobo', 'Rua Bela Cintra', 'Avenida Ipiranga',
            'Rua São Bento', 'Avenida dos Estados', 'Rua da Glória',
            'Rua do Carmo', 'Avenida da Liberdade', 'Rua das Palmeiras'
        ];
        $numero = rand(1, 9999);
        $complementos = ['Apto ' . rand(1, 999), 'Casa', 'Fundo', 'Sala ' . rand(1, 99), ''];
        
        return $ruas[array_rand($ruas)] . ', ' . $numero . ($complementos[array_rand($complementos)] ? ' - ' . $complementos[array_rand($complementos)] : '');
    }

    private function gerarPix($email)
    {
        $tipos = ['email', 'cpf', 'telefone', 'aleatorio'];
        $tipo = $tipos[array_rand($tipos)];
        
        switch ($tipo) {
            case 'email':
                return $email;
            case 'cpf':
                return $this->gerarCpf();
            case 'telefone':
                return $this->gerarTelefone();
            default:
                return 'pix-' . rand(100000, 999999) . '@empresa.com';
        }
    }

    private function gerarCidade()
    {
        $cidades = [
            'Sao Paulo', 'Rio de Janeiro', 'Belo Horizonte', 'Porto Alegre', 'Curitiba',
            'Recife', 'Fortaleza', 'Salvador', 'Brasilia', 'Manaus', 'Belem', 'Goiania',
            'Campinas', 'Santos', 'Sao Jose dos Campos', 'Ribeirao Preto', 'Sorocaba',
            'Niteroi', 'Florianopolis', 'Joinville', 'Londrina', 'Maringa', 'Uberlandia',
            'Contagem', 'Osasco', 'Santo Andre', 'Ribeirao das Neves', 'Betim', 'Jundiai',
            'Mogi das Cruzes', 'Piracicaba', 'Bauru', 'Sao Jose do Rio Preto', 'Franca',
            'Taubate', 'Petropolis', 'Blumenau', 'Caxias do Sul', 'Pelotas', 'Canoas'
        ];
        return $cidades[array_rand($cidades)];
    }

    private function gerarEstado()
    {
        $estados = [
            'AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO',
            'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI',
            'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'
        ];
        return $estados[array_rand($estados)];
    }
}