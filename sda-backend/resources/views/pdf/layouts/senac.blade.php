<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <title>
        @yield('titulo', 'Documento - Sistema de Direitos Autorais')
    </title>

    <style>
        @page {
            margin: 120px 45px 85px 45px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.45;
            color: #222222;
        }

        .cabecalho {
            position: fixed;
            top: -95px;
            left: 0;
            right: 0;
            height: 85px;
            border-bottom: 2px solid #00539b;
        }

        .cabecalho-tabela {
            width: 100%;
            border-collapse: collapse;
        }

        .cabecalho-logo {
            width: 145px;
            vertical-align: middle;
        }

        .cabecalho-logo img {
            width: 120px;
            max-height: 65px;
        }

        .cabecalho-conteudo {
            padding-left: 18px;
            vertical-align: middle;
            border-left: 1px solid #00539b;
        }

        .cabecalho-sistema {
            margin: 0;
            color: #00539b;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .cabecalho-titulo {
            margin: 5px 0 0;
            font-size: 14px;
            font-weight: bold;
        }

        .cabecalho-informacoes {
            width: 215px;
            padding-left: 15px;
            vertical-align: middle;
            font-size: 9px;
        }

        .cabecalho-informacoes p {
            margin: 2px 0;
        }

        .cabecalho-informacoes strong {
            color: #00539b;
        }

        .rodape {
            position: fixed;
            bottom: -60px;
            left: 0;
            right: 0;
            height: 45px;
            padding-top: 8px;
            border-top: 1px solid #00539b;
            color: #555555;
            font-size: 8px;
        }

        .rodape-tabela {
            width: 100%;
            border-collapse: collapse;
        }

        .rodape-esquerda {
            width: 52%;
            text-align: left;
            vertical-align: top;
        }

        .rodape-centro {
            width: 30%;
            text-align: center;
            vertical-align: top;
        }

        .rodape-direita {
            width: 18%;
            text-align: right;
            vertical-align: top;
        }

        .numero-pagina::after {
            content: counter(page);
        }

        main {
            width: 100%;
        }

        .titulo-secao {
            margin: 18px 0 8px;
            padding-bottom: 4px;
            color: #00539b;
            font-size: 13px;
            font-weight: bold;
            border-bottom: 1px solid #d9d9d9;
        }

        .caixa {
            margin-bottom: 12px;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 3px;
        }

        .tabela {
            width: 100%;
            margin-top: 8px;
            border-collapse: collapse;
        }

        .tabela th {
            padding: 7px;
            background: #00539b;
            color: #ffffff;
            border: 1px solid #00427c;
            font-size: 9px;
            text-align: left;
        }

        .tabela td {
            padding: 7px;
            border: 1px solid #cccccc;
            vertical-align: top;
        }

        .tabela .total td {
            font-weight: bold;
            background: #f5f5f5;
        }

        .texto-direita {
            text-align: right;
        }

        .texto-centro {
            text-align: center;
        }

        .texto-negrito {
            font-weight: bold;
        }

        .destaque-laranja {
            color: #f58220;
            font-weight: bold;
        }

        .sem-quebra {
            page-break-inside: avoid;
        }

        .quebra-pagina {
            page-break-before: always;
        }
    </style>

    @stack('estilos')
</head>

<body>
    <header class="cabecalho">
        <table class="cabecalho-tabela">
            <tr>
                <td class="cabecalho-logo">
                    <img
                        src="{{ public_path('images/logo-senac.png') }}"
                        alt="Logo Senac"
                    >
                </td>

                <td class="cabecalho-conteudo">
                    <p class="cabecalho-sistema">
                        Sistema de Direitos Autorais
                    </p>

                    <p class="cabecalho-titulo">
                        @yield('titulo_documento', 'Documento')
                    </p>
                </td>

                <td class="cabecalho-informacoes">
                    @hasSection('codigo_apuracao')
                        <p>
                            <strong>Apuração:</strong>
                            @yield('codigo_apuracao')
                        </p>
                    @endif

                    @hasSection('periodo_apuracao')
                        <p>
                            <strong>Período:</strong>
                            @yield('periodo_apuracao')
                        </p>
                    @endif

                    <p>
                        <strong>Gerado em:</strong>
                        {{ $dataGeracao ?? now()->format('d/m/Y H:i:s') }}
                    </p>
                </td>
            </tr>
        </table>
    </header>

    <footer class="rodape">
        <table class="rodape-tabela">
            <tr>
                <td class="rodape-esquerda">
                    Documento gerado automaticamente pelo
                    Sistema de Direitos Autorais - Editora Senac.
                </td>

                <td class="rodape-centro">
                    @hasSection('codigo_documento')
                        Código:
                        @yield('codigo_documento')
                    @endif
                </td>

                <td class="rodape-direita">
                    Página <span class="numero-pagina"></span>
                </td>
            </tr>
        </table>
    </footer>

    <main>
        @yield('conteudo')
    </main>
</body>
</html>