<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Contrato {{ $contrato->numero_contrato ?? $contrato->id_contratos }}
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px;
            color: #111827;
            background: #f3f4f6;
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
        }

        .document {
            width: 100%;
            max-width: 850px;
            min-height: 1000px;
            margin: 0 auto;
            padding: 60px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .header {
            padding-bottom: 24px;
            border-bottom: 2px solid #111827;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
        }

        .header p {
            margin: 8px 0 0;
            color: #4b5563;
            font-size: 13px;
        }

        .section {
            margin-top: 32px;
        }

        .section-title {
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .data-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 24px;
        }

        .data-item span {
            display: block;
        }

        .label {
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .value {
            margin-top: 3px;
            font-size: 14px;
        }

        .clause {
            margin-top: 20px;
            text-align: justify;
        }

        .signatures {
            margin-top: 90px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
        }

        .signature {
            padding-top: 8px;
            border-top: 1px solid #111827;
            text-align: center;
            font-size: 13px;
        }

        .footer {
            margin-top: 60px;
            color: #6b7280;
            font-size: 11px;
            text-align: center;
        }

        @media print {
            body {
                padding: 0;
                background: #ffffff;
            }

            .document {
                max-width: none;
                min-height: auto;
                padding: 40px;
                box-shadow: none;
            }
        }
    </style>
</head>

<body>
    @php
        $obra = $contrato->obra;

        $autores = $obra?->autores ?? collect();
        $autor = $autores->first();

        $percentual =
            $contrato->percentual_royalty
            ?? $contrato->percentual
            ?? 10;

        $dataInicio =
            $contrato->data_inicio
            ?? $contrato->data_assinatura;

        $dataFim = $contrato->data_fim;
    @endphp

    <main class="document">
        <header class="header">
            <h1>Contrato de Royalties</h1>

            <p>
                Código:
                {{
                    $contrato->numero_contrato
                    ?? 'CT-' . $contrato->id_contratos
                }}
            </p>
        </header>

        <section class="section">
            <div class="section-title">
                Dados do contrato
            </div>

            <div class="data-grid">
                <div class="data-item">
                    <span class="label">Obra</span>

                    <span class="value">
                        {{ $obra?->titulo ?? 'Não informada' }}
                    </span>
                </div>

                <div class="data-item">
                    <span class="label">ISBN</span>

                    <span class="value">
                        {{ $obra?->isbn ?? 'Não informado' }}
                    </span>
                </div>

                <div class="data-item">
                    <span class="label">
                        Responsável financeiro
                    </span>

                    <span class="value">
                        {{ $autor?->nome ?? 'Não informado' }}
                    </span>
                </div>

                <div class="data-item">
                    <span class="label">CPF/CNPJ</span>

                    <span class="value">
                        {{ $autor?->cpf_cnpj ?? 'Não informado' }}
                    </span>
                </div>

                <div class="data-item">
                    <span class="label">
                        Percentual de royalties
                    </span>

                    <span class="value">
                        {{
                            number_format(
                                (float) $percentual,
                                2,
                                ',',
                                '.'
                            )
                        }}%
                    </span>
                </div>

                <div class="data-item">
                    <span class="label">Status</span>

                    <span class="value">
                        {{
                            $contrato->status
                                ? 'Vigente'
                                : 'Encerrado'
                        }}
                    </span>
                </div>

                <div class="data-item">
                    <span class="label">
                        Início da vigência
                    </span>

                    <span class="value">
                        {{
                            $dataInicio
                                ? \Carbon\Carbon::parse($dataInicio)->format('d/m/Y')
                                : 'Não informado'
                        }}
                    </span>
                </div>

                <div class="data-item">
                    <span class="label">
                        Término da vigência
                    </span>

                    <span class="value">
                        {{
                            $dataFim
                                ? \Carbon\Carbon::parse($dataFim)->format('d/m/Y')
                                : 'Prazo indeterminado'
                        }}
                    </span>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-title">
                Cláusulas contratuais
            </div>

            <p class="clause">
                O presente contrato estabelece a remuneração de
                royalties referente à exploração comercial da obra
                <strong>
                    {{ $obra?->titulo ?? 'não informada' }}
                </strong>.
            </p>

            <p class="clause">
                O responsável financeiro fará jus ao percentual de
                <strong>
                    {{
                        number_format(
                            (float) $percentual,
                            2,
                            ',',
                            '.'
                        )
                    }}%
                </strong>
                sobre os valores considerados para fins de apuração
                dos direitos autorais, conforme as regras institucionais
                aplicáveis.
            </p>

            <p class="clause">
                O pagamento será destinado aos dados bancários
                cadastrados para o autor responsável pela obra.
            </p>

            <p class="clause">
                Este contrato permanecerá vigente a partir da data
                inicial indicada, até o término definido ou por prazo
                indeterminado quando não houver data final cadastrada.
            </p>
        </section>

        <section class="signatures">
            <div class="signature">
                {{ $autor?->nome ?? 'Responsável financeiro' }}
            </div>

            <div class="signature">
                Representante da instituição
            </div>
        </section>

        <footer class="footer">
            Documento gerado pelo Sistema de Direitos Autorais
            em {{ now()->format('d/m/Y H:i') }}.
        </footer>
    </main>

    <script>
        window.addEventListener('load', () => {
            window.print()
        })
    </script>
</body>
</html>