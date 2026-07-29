# Sistema de Direitos Autorais (SDA) - SENAC

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![Laravel](https://img.shields.io/badge/Laravel-12.0-red?logo=laravel)](https://laravel.com)
[![Vue.js](https://img.shields.io/badge/Vue.js-3.5-4FC08D?logo=vue.js)](https://vuejs.org)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php)](https://php.net)

O Sistema de Direitos Autorais (SDA) é uma solução web desenvolvida como projeto acadêmico no contexto do SENAC, com o objetivo de apoiar o registro, a organização e a proteção de obras autorais. A plataforma foi concebida com uma arquitetura moderna, distribuída entre frontend e backend, promovendo escalabilidade, manutenção e boa experiência de uso.

## Visão Geral

O SDA foi idealizado para oferecer uma base tecnológica robusta para o gerenciamento de direitos autorais, permitindo o controle de informações relacionadas a obras, autores, contratos e processos associados. A proposta combina boas práticas de desenvolvimento com uma estrutura organizada, voltada para uso institucional e acadêmico.

## Objetivos do Projeto

- Facilitar o registro e a consulta de obras autorais;
- Organizar informações relacionadas a autores e direitos;
- Estruturar uma solução modular e escalável;
- Demonstrar aplicação prática de conceitos de desenvolvimento web moderno;
- Apresentar uma arquitetura alinhada a padrões profissionais de engenharia de software.

## Equipe

- Guilherme Cardoso
- Gabriel Assunção
- Arthur Sousa
- Sara
- Samira

## Arquitetura do Projeto

A solução está organizada em módulos distintos, com separação clara entre interfaces e serviços de API:

```text
SDA/
├── SDA/                    # Frontend principal
├── sda-backend/            # API backend
├── SDA-direitos/           # Frontend alternativo em Vue.js
└── README.md               # Documentação principal
```

## Stack Tecnológica

### Backend
- Laravel 12
- PHP 8.2+
- Sanctum para autenticação
- PHPUnit para testes
- Arquitetura RESTful

### Frontend
- Vue.js 3
- Vite
- Pinia para gerenciamento de estado
- Vue Router
- Tailwind CSS e Bootstrap, conforme a interface utilizada

## Requisitos de Ambiente

Antes de iniciar a configuração, certifique-se de que os seguintes itens estejam instalados:

- PHP 8.2 ou superior
- Composer
- Node.js 16 ou superior
- npm ou yarn
- Banco de dados compatível com o ambiente Laravel

## Configuração Inicial

### 1. Clonar o repositório

```bash
git clone <repository-url>
cd SDA
```

### 2. Configurar o backend

```bash
cd sda-backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

### 3. Configurar o frontend principal

```bash
cd ../SDA
composer install
npm install
npm run build
npm run dev
```

### 4. Configurar o frontend moderno

```bash
cd ../SDA-direitos
npm install
npm run dev
```

## Execução Local

### Backend

```bash
cd sda-backend
php artisan serve
```

### Frontend principal

```bash
cd SDA
npm run dev
```

### Frontend moderno

```bash
cd SDA-direitos
npm run build
npm run preview
```

## Banco de Dados

A configuração do banco deve ser realizada no arquivo .env do backend. Exemplo:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sda_db
DB_USERNAME=root
DB_PASSWORD=
```

Após ajustar as credenciais, execute:

```bash
php artisan migrate
```

## Autenticação

O backend utiliza Laravel Sanctum para autenticação via tokens. Os principais endpoints incluem:

- Registro: POST /api/register
- Login: POST /api/login
- Logout: POST /api/logout

## Testes

```bash
cd sda-backend
php artisan test
```

## Estrutura de Pastas

```text
sda-backend/
├── app/
├── config/
├── database/
├── public/
├── resources/
├── routes/
└── tests/
```

## Contribuição

Para contribuir com o projeto, siga os passos abaixo:

1. Crie uma branch para a alteração desejada;
2. Implemente as mudanças com qualidade e organização;
3. Realize testes relevantes;
4. Envie as alterações por meio de pull request.

## Licença

Este projeto é distribuído sob a licença MIT.

## Suporte

Para dúvidas, sugestões ou problemas, entre em contato com a equipe responsável pelo projeto ou abra uma issue no repositório.

Última atualização: julho de 2026
