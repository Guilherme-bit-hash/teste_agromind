@extends('pdf.layouts.senac')

@section('titulo', 'Carta de Solicitação de Pagamento')

@section('titulo_documento', 'Carta de Solicitação de Pagamento de Direitos Autorais')

@section('codigo_apuracao', $apuracao->id_apuracoes)

@section(
    'periodo_apuracao',
    sprintf(
        '%sº trimestre de %s',
        $apuracao->trimestre,
        $apuracao->ano
    )
)

@section('codigo_documento', $codigoDocumento)

@push('estilos')
    <style>
        .dados-gerais {
            width: 100%;
            border-collapse: collapse;
        }

        .dados-gerais td {
            width: 50%;
            padding: 5px 8px 5px 0;
            vertical-align: top;
        }

        .rotulo {
            display: block;
            margin-bottom: 2px;
            color: #00539b;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .destinatario {
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .assunto {
            margin: 18px 0;
            font-weight: bold;
        }

        .texto-carta {
            line-height: 1.6;
            text-align: justify;
        }

        .texto-carta p {
            margin: 0 0 12px;
        }

        .resumo-total {
            margin-top: 14px;
            padding: 12px;
            border-left: 4px solid #f58220;
            background: #f7f7f7;
        }

        .valor-total {
            margin-top: 4px;
            color: #00539b;
            font-size: 20px;
            font-weight: bold;
        }

        .assinaturas {
            width: 100%;
            margin-top: 48px;
            border-collapse: collapse;
        }

        .assinaturas td {
            width: 50%;
            padding: 0 24px;
            text-align: center;
            vertical-align: bottom;
        }

        .linha-assinatura {
            margin-bottom: 6px;
            border-top: 1px solid #555555;
        }

        .observacao {
            margin-top: 12px;
            color: #666666;
            font-size: 9px;
        }
    </style>
@endpush

@section('conteudo')
    <section class="sem-quebra">
        <h2 class="titulo-secao">Identificação da solicitação</h2>

        <div class="caixa">
            <table class="dados-gerais">
                <tr>
                    <td>
                        <span class="rotulo">Código do documento</span>
                        {{ $codigoDocumento }}
                    </td>

                    <td>
                        <span class="rotulo">Data de emissão</span>
                        {{ $dataGeracao }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="rotulo">Código da apuração</span>
                        {{ $apuracao->id_apuracoes }}
                    </td>

                    <td>
                        <span class="rotulo">Competência</span>
                        {{ $apuracao->trimestre }}º trimestre de
                        {{ $apuracao->ano }}
                    </td>
                </tr>
            </table>
        </div>
    </section>

    <section class="sem-quebra">
        <h2 class="titulo-secao">Resumo da apuração</h2>

        <div class="caixa">
            <table class="dados-gerais">
                <tr>
                    <td>
                        <span class="rotulo">Total de autores</span>
                        {{ $totalAutores }}
                    </td>

                    <td>
                        <span class="rotulo">Total de obras</span>
                        {{ $totalObras }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="rotulo">
                            Pedidos de pagamento
                        </span>
                        {{ $totalPedidosPagamento }}
                    </td>

                    <td>
                        <span class="rotulo">Valor total</span>
                        R$ {{ number_format(
                            (float) $valorTotal,
                            2,
                            ',',
                            '.'
                        ) }}
                    </td>
                </tr>
            </table>
        </div>
    </section>

    <section>
        <h2 class="titulo-secao">Relação de pagamentos</h2>

        <table class="tabela">
            <thead>
                <tr>
                    <th>Autor</th>
                    <th>CPF/CNPJ</th>
                    <th class="texto-centro">Quantidade de obras</th>
                    <th class="texto-direita">Valor</th>
                </tr>
            </thead>

            <tbody>
                @foreach($autores as $item)
                    <tr>
                        <td>
                            {{ $item['autor']->nomeFormatado() }}
                        </td>

                        <td>
                            {{ $item['autor']->cpf_cnpj ?: 'Não informado' }}
                        </td>

                        <td class="texto-centro">
                            {{ $item['total_obras'] }}
                        </td>

                        <td class="texto-direita">
                            R$ {{ number_format(
                                (float) $item['valor'],
                                2,
                                ',',
                                '.'
                            ) }}
                        </td>
                    </tr>
                @endforeach

                <tr class="total">
                    <td colspan="3">
                        Total geral da solicitação
                    </td>

                    <td class="texto-direita">
                        R$ {{ number_format(
                            (float) $valorTotal,
                            2,
                            ',',
                            '.'
                        ) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="sem-quebra">
        <div class="resumo-total texto-centro">
            <span class="rotulo">
                Valor total solicitado para pagamento
            </span>

            <div class="valor-total">
                R$ {{ number_format(
                    (float) $valorTotal,
                    2,
                    ',',
                    '.'
                ) }}
            </div>
        </div>
    </section>

    <section class="texto-carta sem-quebra">
        <h2 class="titulo-secao">Solicitação</h2>

        <div class="destinatario">
            <strong>À</strong><br>
            Coordenadoria Financeira<br>
            Editora Senac
        </div>

        <div class="assunto">
            Assunto: Solicitação de processamento de pagamento de
            direitos autorais
        </div>

        <p>Prezados(as),</p>

        <p>
            Encaminhamos, por meio deste documento, a solicitação para
            processamento dos pagamentos referentes aos direitos autorais
            apurados no período indicado nesta carta.
        </p>

        <p>
            Os valores apresentados foram calculados pelo Sistema de
            Direitos Autorais, considerando as vendas importadas para a
            competência correspondente, os percentuais aplicáveis e as
            regras de apuração definidas pela instituição.
        </p>

        <p>
            Após a conclusão da apuração, foram emitidos os respectivos
            Demonstrativos de Venda e Pedidos de Pagamento, documentos que
            acompanham esta solicitação e detalham os valores destinados a
            cada autor.
        </p>

        <p>
            Solicitamos que o setor Financeiro realize a conferência das
            informações apresentadas e providencie o processamento dos
            pagamentos utilizando os dados bancários ou as chaves PIX
            cadastradas para cada beneficiário.
        </p>

        <p>
            Em caso de inconsistências cadastrais ou divergências
            identificadas durante a conferência, recomenda-se a suspensão
            do pagamento correspondente até a regularização das
            informações.
        </p>

        <p>
            Declaramos que os valores constantes nesta solicitação
            correspondem aos royalties apurados para o período informado,
            estando de acordo com os registros processados pelo Sistema de
            Direitos Autorais.
        </p>

        <p>
            Sem mais para o momento, encaminhamos a presente solicitação
            para as providências cabíveis.
        </p>

        <p class="observacao">
            Este documento acompanha os respectivos Pedidos de Pagamento e
            Demonstrativos de Venda emitidos para a apuração identificada.
        </p>
    </section>

    <table class="assinaturas sem-quebra">
        <tr>
            <td>
                <div class="linha-assinatura"></div>
                Responsável pela apuração
            </td>

            <td>
                <div class="linha-assinatura"></div>
                Coordenadoria Financeira
            </td>
        </tr>
    </table>
@endsection