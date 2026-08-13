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

# 2. Backend
- cd sda-backend
- composer install
- copy .env.example .env      # se não existir .env
- php artisan key:generate

# editar .env com os dados do MySQL local (DB_DATABASE, DB_PORT, DB_USERNAME, DB_PASSWORD)
- php artisan config:clear
- php artisan migrate
- php artisan migrate:fresh --seed
- php artisan serve

# 3. Frontend (em outro terminal)
- cd sda-direitosautorais
- npm install
- npm run dev

## Usuários de Teste

Para facilitar os testes do sistema, estão disponíveis os seguintes usuários:

| Perfil | E-mail | Senha |
|---|---|---|
| Administrador | admin@editorasenac.com.br | 123456 |
| Analista | admin@editorasenac.com.br | 123456 |

> **Observação:** Os usuários acima são destinados exclusivamente ao ambiente de desenvolvimento e testes. Não utilize essas credenciais em ambientes de produção.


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
