@extends('pdf.layouts.senac')

@section('titulo', 'Pedido de Pagamento de Direitos Autorais')

@section('titulo_documento', 'Pedido de Pagamento de Direitos Autorais')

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
        .resumo-tabela {
            width: 100%;
            border-collapse: collapse;
        }

        .resumo-tabela td {
            width: 50%;
            padding: 4px 8px 4px 0;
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

        .valor-principal {
            font-size: 20px;
            font-weight: bold;
            color: #00539b;
        }

        .forma-pagamento {
            margin-top: 5px;
            padding: 9px;
            background: #f7f7f7;
            border-left: 3px solid #f58220;
        }

        .declaracao {
            margin-top: 16px;
            text-align: justify;
        }

        .assinatura {
            width: 100%;
            margin-top: 42px;
            border-collapse: collapse;
        }

        .assinatura td {
            width: 50%;
            padding: 0 22px;
            text-align: center;
            vertical-align: bottom;
        }

        .linha-assinatura {
            margin-bottom: 5px;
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
        <h2 class="titulo-secao">Identificação do pedido</h2>

        <div class="caixa">
            <table class="resumo-tabela">
                <tr>
                    <td>
                        <span class="rotulo">Código do documento</span>
                        {{ $codigoDocumento }}
                    </td>

                    <td>
                        <span class="rotulo">Data de geração</span>
                        {{ $dataGeracao }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="rotulo">Apuração</span>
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
        <h2 class="titulo-secao">Dados do autor</h2>

        <div class="caixa">
            <table class="resumo-tabela">
                <tr>
                    <td>
                        <span class="rotulo">Nome</span>
                        {{ $autor->nomeFormatado() }}
                    </td>

                    <td>
                        <span class="rotulo">
                            {{ $autor->tipo_pessoa === 'J' ? 'CNPJ' : 'CPF' }}
                        </span>
                        {{ $autor->cpf_cnpj ?: 'Não informado' }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="rotulo">E-mail</span>
                        {{ $autor->email ?: 'Não informado' }}
                    </td>

                    <td>
                        <span class="rotulo">Telefone</span>
                        {{ $autor->telefone ?: 'Não informado' }}
                    </td>
                </tr>
            </table>
        </div>
    </section>

    <section class="sem-quebra">
        <h2 class="titulo-secao">Forma de pagamento</h2>

        <div class="forma-pagamento">
            @if($autor->possuiPix())
                <span class="rotulo">Pagamento via PIX</span>
                <strong>Chave:</strong> {{ $autor->pix }}
            @else
                <table class="resumo-tabela">
                    <tr>
                        <td>
                            <span class="rotulo">Banco</span>
                            {{ $autor->banco ?: 'Não informado' }}
                        </td>

                        <td>
                            <span class="rotulo">Agência</span>
                            {{ $autor->agencia ?: 'Não informada' }}
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <span class="rotulo">Conta</span>
                            {{ $autor->conta ?: 'Não informada' }}
                        </td>

                        <td>
                            <span class="rotulo">Tipo de pagamento</span>
                            Transferência bancária
                        </td>
                    </tr>
                </table>
            @endif
        </div>
    </section>

    <section>
        <h2 class="titulo-secao">Composição do pagamento</h2>

        <table class="tabela">
            <thead>
                <tr>
                    <th>Obra</th>
                    <th class="texto-centro">Participação</th>
                    <th class="texto-direita">Valor a pagar</th>
                </tr>
            </thead>

            <tbody>
                @foreach($itens as $item)
                    <tr>
                        <td>
                            {{ $item['obra']->titulo ?? 'Obra não identificada' }}
                        </td>

                        <td class="texto-centro">
                            {{ number_format(
                                (float) $item['percentual_participacao'],
                                2,
                                ',',
                                '.'
                            ) }}%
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
                    <td colspan="2">
                        Total de {{ count($itens) }}
                        {{ count($itens) === 1 ? 'obra' : 'obras' }}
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
        <h2 class="titulo-secao">Valor total solicitado</h2>

        <div class="caixa texto-centro">
            <span class="rotulo">
                Valor líquido para processamento financeiro
            </span>

            <div class="valor-principal">
                R$ {{ number_format(
                    (float) $valorTotal,
                    2,
                    ',',
                    '.'
                ) }}
            </div>
        </div>
    </section>

    <section class="declaracao sem-quebra">
        <h2 class="titulo-secao">Declaração</h2>

        <p>
            O presente documento consolida os valores de direitos autorais
            apurados no período informado e formaliza a solicitação interna
            para processamento do pagamento ao autor identificado.
        </p>

        <p>
            Os valores apresentados foram calculados pelo Sistema de Direitos
            Autorais com base nos royalties vinculados à apuração indicada
            neste documento.
        </p>

        <p class="observacao">
            Este documento não substitui comprovante bancário, recibo ou
            documento fiscal eventualmente exigido pelo processo financeiro.
        </p>
    </section>

    <table class="assinatura sem-quebra">
        <tr>
            <td>
                <div class="linha-assinatura"></div>
                Responsável pela apuração
            </td>

            <td>
                <div class="linha-assinatura"></div>
                Responsável financeiro
            </td>
        </tr>
    </table>
@endsection