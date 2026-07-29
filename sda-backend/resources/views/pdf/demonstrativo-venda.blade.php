@extends('pdf.layouts.senac')

@section('titulo', 'Demonstrativo de Venda')

@section('titulo_documento', 'Demonstrativo de Venda')

@section('codigo_apuracao')
    {{ $apuracao->id_apuracoes }}
@endsection

@section('periodo_apuracao')
    {{ \Carbon\Carbon::parse($apuracao->data_inicio)->format('d/m/Y') }}
    a
    {{ \Carbon\Carbon::parse($apuracao->data_fim)->format('d/m/Y') }}
@endsection

@section('codigo_documento')
    {{ $codigoDocumento ?? 'Não informado' }}
@endsection

@section('conteudo')
    <div class="caixa sem-quebra">
        <div class="titulo-secao">
            Dados da obra
        </div>

        <table class="tabela">
            <tbody>
                <tr>
                    <td width="22%">
                        <strong>Título da obra</strong>
                    </td>

                    <td>
                        {{ $obra->titulo ?? 'Não informado' }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>ISBN</strong>
                    </td>

                    <td>
                        {{ $obra->isbn ?? 'Não informado' }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Código da obra</strong>
                    </td>

                    <td>
                        {{ $obra->id_obras ?? 'Não informado' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="titulo-secao">
        Demonstrativo de vendas e royalties
    </div>

    <table class="tabela">
        <thead>
            <tr>
                <th width="24%">Autor</th>
                <th width="12%" class="texto-centro">Quantidade</th>
                <th width="18%" class="texto-direita">Valor líquido</th>
                <th width="14%" class="texto-direita">Percentual</th>
                <th width="18%" class="texto-direita">Royalty devido</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($royalties as $royalty)
                <tr>
                    <td>
                        {{ $royalty->autor->nome ?? 'Autor não informado' }}
                    </td>

                    <td class="texto-centro">
                        {{ number_format(
                            (int) ($royalty->quantidade_vendida ?? 0),
                            0,
                            ',',
                            '.'
                        ) }}
                    </td>

                    <td class="texto-direita">
                        R$ {{ number_format(
                            (float) ($royalty->valor_liquido_vendas ?? 0),
                            2,
                            ',',
                            '.'
                        ) }}
                    </td>

                    <td class="texto-direita">
                        {{ number_format(
                            (float) ($royalty->percentual ?? 0),
                            2,
                            ',',
                            '.'
                        ) }}%
                    </td>

                    <td class="texto-direita">
                        R$ {{ number_format(
                            (float) ($royalty->valor_final ?? 0),
                            2,
                            ',',
                            '.'
                        ) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="texto-centro">
                        Nenhum royalty encontrado para esta obra.
                    </td>
                </tr>
            @endforelse

            <tr class="total">
                <td>
                    Totais
                </td>

                <td class="texto-centro">
                    {{ number_format(
                        (int) ($quantidade_vendida ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}
                </td>

                <td class="texto-direita">
                    R$ {{ number_format(
                        (float) ($valor_liquido_vendas ?? 0),
                        2,
                        ',',
                        '.'
                    ) }}
                </td>

                <td></td>

                <td class="texto-direita destaque-laranja">
                    R$ {{ number_format(
                        (float) ($valor_final ?? 0),
                        2,
                        ',',
                        '.'
                    ) }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="caixa sem-quebra" style="margin-top: 18px;">
        <strong>Observação:</strong>

        Este demonstrativo apresenta as vendas consideradas na apuração e os
        respectivos valores de direitos autorais calculados para a obra
        informada.
    </div>
@endsection