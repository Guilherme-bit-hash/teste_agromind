<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApuracaoRequest;
use App\Http\Requests\UpdateApuracaoRequest;
use App\Models\Apuracao;
use App\Models\Importacao;
use App\Models\Royalty;
use App\Models\Venda;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class ApuracaoController extends Controller
{
    /**
     * Lista todas as apurações.
     */
    public function index(Request $request): JsonResponse
    {
        $apuracoes = Apuracao::query()
            ->with([
                'usuario:id_usuarios,nome',
            ])
            ->withCount([
                'royalties',
                'vendas',
            ])
            ->when(
                $request->filled('ano'),
                fn(Builder $query) => $query->where(
                    'ano',
                    $request->integer('ano')
                )
            )
            ->when(
                $request->filled('trimestre'),
                fn(Builder $query) => $query->where(
                    'trimestre',
                    $request->integer('trimestre')
                )
            )
            ->when(
                $request->filled('etapa'),
                fn(Builder $query) => $query->where(
                    'etapa',
                    $request->string('etapa')->toString()
                )
            )
            ->when(
                $request->filled('situacao'),
                fn(Builder $query) => $query->where(
                    'situacao',
                    $request->string('situacao')->toString()
                )
            )
            ->when(
                $request->filled('status'),
                fn(Builder $query) => $query->where(
                    'status',
                    $request->boolean('status')
                )
            )
            ->orderByDesc('ano')
            ->orderByDesc('trimestre')
            ->orderByDesc('id_apuracoes')
            ->get();

        return response()->json($apuracoes);
    }

    /**
     * Cria uma nova apuração trimestral.
     */
    public function store(
        StoreApuracaoRequest $request
    ): JsonResponse {
        $dados = $request->validated();

        $this->validarPeriodoTrimestral(
            $dados['periodo_inicio'],
            $dados['periodo_fim'],
            (int) $dados['trimestre'],
            (int) $dados['ano']
        );

        $apuracaoExistente = Apuracao::query()
            ->where('ano', $dados['ano'])
            ->where('trimestre', $dados['trimestre'])
            ->exists();

        if ($apuracaoExistente) {
            throw ValidationException::withMessages([
                'trimestre' => [
                    'Já existe uma apuração para esse trimestre e ano.',
                ],
            ]);
        }

        try {
            $apuracao = DB::transaction(function () use ($dados) {
                return Apuracao::create(array_merge([
                    'status' => false,
                    'etapa' => 'verificacao',
                    'situacao' => 'em_andamento',
                    'data_processamento' => now()->toDateString(),
                    'total_importacoes' => 0,
                    'total_vendas' => 0,
                    'total_autores' => 0,
                    'total_documentos' => 0,
                    'valor_bruto' => 0,
                    'valor_royalties' => 0,
                ], $dados));
            });

            return response()->json([
                'mensagem' => 'Apuração criada com sucesso.',
                'apuracao' => $apuracao->fresh(),
            ], 201);
        } catch (Throwable $erro) {
            report($erro);

            return response()->json([
                'mensagem' => 'Não foi possível criar a apuração.',
            ], 500);
        }
    }

    /**
     * Exibe uma apuração.
     */
    public function show(string $id): JsonResponse
    {
        $apuracao = Apuracao::query()
            ->with([
                'usuario',
                'vendas' => fn($query) => $query
                    ->with([
                        'obra',
                        'canalVenda',
                        'importacao',
                    ])
                    ->orderBy('data_venda'),
                'royalties' => fn($query) => $query
                    ->with([
                        'autor',
                        'obra',
                    ])
                    ->orderBy('autores_id_autores'),
            ])
            ->withCount([
                'vendas',
                'royalties',
            ])
            ->find($id);

        if (!$apuracao) {
            return response()->json([
                'mensagem' => 'Apuração não encontrada.',
            ], 404);
        }

        return response()->json($apuracao);
    }

    /**
     * Atualiza uma apuração ainda não calculada.
     */
    public function update(
        UpdateApuracaoRequest $request,
        string $id
    ): JsonResponse {
        $apuracao = Apuracao::find($id);

        if (!$apuracao) {
            return response()->json([
                'mensagem' => 'Apuração não encontrada.',
            ], 404);
        }

        if ($apuracao->estaConcluida()) {
            return response()->json([
                'mensagem' =>
                'Uma apuração concluída não pode ser alterada.',
            ], 422);
        }

        if ($apuracao->royalties()->exists()) {
            return response()->json([
                'mensagem' =>
                'O período não pode ser alterado após o cálculo dos royalties.',
            ], 422);
        }

        $dados = $request->validated();

        $periodoInicio = $dados['periodo_inicio']
            ?? $apuracao->periodo_inicio;

        $periodoFim = $dados['periodo_fim']
            ?? $apuracao->periodo_fim;

        $trimestre = (int) (
            $dados['trimestre']
            ?? $apuracao->trimestre
        );

        $ano = (int) (
            $dados['ano']
            ?? $apuracao->ano
        );

        $this->validarPeriodoTrimestral(
            Carbon::parse($periodoInicio)->toDateString(),
            Carbon::parse($periodoFim)->toDateString(),
            $trimestre,
            $ano
        );

        $duplicada = Apuracao::query()
            ->where('ano', $ano)
            ->where('trimestre', $trimestre)
            ->where(
                'id_apuracoes',
                '!=',
                $apuracao->id_apuracoes
            )
            ->exists();

        if ($duplicada) {
            throw ValidationException::withMessages([
                'trimestre' => [
                    'Já existe uma apuração para esse trimestre e ano.',
                ],
            ]);
        }

        try {
            DB::transaction(function () use ($apuracao, $dados) {
                $apuracao->update($dados);
            });

            return response()->json([
                'mensagem' => 'Apuração atualizada com sucesso.',
                'apuracao' => $apuracao->fresh(),
            ]);
        } catch (Throwable $erro) {
            report($erro);

            return response()->json([
                'mensagem' =>
                'Não foi possível atualizar a apuração.',
            ], 500);
        }
    }

    /**
     * Exclui uma apuração não concluída.
     */
    public function destroy(string $id): JsonResponse
    {
        $apuracao = Apuracao::find($id);

        if (!$apuracao) {
            return response()->json([
                'mensagem' => 'Apuração não encontrada.',
            ], 404);
        }

        if ($apuracao->estaConcluida()) {
            return response()->json([
                'mensagem' =>
                'Uma apuração concluída não pode ser excluída.',
            ], 422);
        }

        try {
            DB::transaction(function () use ($apuracao) {
                $apuracao->royalties()->delete();
                $apuracao->vendas()->detach();
                $apuracao->delete();
            });

            return response()->json([
                'mensagem' => 'Apuração excluída com sucesso.',
            ]);
        } catch (Throwable $erro) {
            report($erro);

            return response()->json([
                'mensagem' =>
                'Não foi possível excluir a apuração.',
            ], 500);
        }
    }

    /**
     * Verifica importações, vendas, obras, autores e contratos.
     */
    public function verificarImportacoes(
        Request $request
    ): JsonResponse {
        $dados = $request->validate([
            'ano' => [
                'required',
                'integer',
                'between:2000,2100',
            ],
            'trimestre' => [
                'required',
                'integer',
                'between:1,4',
            ],
        ]);

        $apuracao = $this->localizarOuCriarApuracao(
            (int) $dados['ano'],
            (int) $dados['trimestre']
        );

        if ($apuracao->estaConcluida()) {
            return response()->json([
                'mensagem' => 'A apuração já está concluída.',
            ], 422);
        }

        $inicio = Carbon::parse($apuracao->periodo_inicio)
            ->startOfDay();

        $fim = Carbon::parse($apuracao->periodo_fim)
            ->endOfDay();

        $competenciaInicio = $inicio->format('Y-m');
        $competenciaFim = $fim->format('Y-m');

        $importacoes = Importacao::query()
            ->whereBetween(
                'competencia',
                [$competenciaInicio, $competenciaFim]
            )
            ->get();

        $importacoesComErro = $importacoes->filter(
            fn($importacao) => strtolower(
                trim((string) $importacao->status)
            ) === 'erro'
        );

        $vendas = Venda::query()
            ->with([
                'obra.autores',
                'obra.contratos',
            ])
            ->whereBetween('data_venda', [
                $inicio->toDateString(),
                $fim->toDateString(),
            ])
            ->naoApuradas()
            ->get();

        $vendasSemObra = $vendas->filter(
            fn(Venda $venda) => !$venda->obra
        );

        $vendasSemAutores = $vendas->filter(
            fn(Venda $venda) =>
            $venda->obra
                && $venda->obra->autores->isEmpty()
        );

        $obrasComParticipacaoInvalida = $vendas
            ->filter(fn(Venda $venda) => $venda->obra)
            ->pluck('obra')
            ->unique('id_obras')
            ->filter(
                fn($obra) =>
                !$obra->participacoesSaoValidas()
            );

        $vendasSemContrato = $vendas->filter(
            fn(Venda $venda) =>
            $venda->obra
                && !$this->obterContratoValido($venda)
        );

        $totalVendas = (int) $vendas->sum('quantidade');

        $valorBruto = round(
            (float) $vendas->sum('valor_bruto'),
            2
        );

        $totalAutores = $vendas
            ->filter(fn(Venda $venda) => $venda->obra)
            ->flatMap(
                fn(Venda $venda) => $venda->obra->autores
            )
            ->unique('id_autores')
            ->count();

        $podeAvancar =
            $vendas->isNotEmpty()
            && $importacoesComErro->isEmpty()
            && $vendasSemObra->isEmpty()
            && $vendasSemAutores->isEmpty()
            && $obrasComParticipacaoInvalida->isEmpty()
            && $vendasSemContrato->isEmpty();

        $pendencias = [];

        if ($vendas->isEmpty()) {
            $pendencias[] =
                'Não existem vendas disponíveis para o período.';
        }

        if ($importacoesComErro->isNotEmpty()) {
            $pendencias[] =
                'Existem importações com erro no período.';
        }

        if ($vendasSemObra->isNotEmpty()) {
            $pendencias[] =
                'Existem vendas sem obra vinculada.';
        }

        if ($vendasSemAutores->isNotEmpty()) {
            $pendencias[] =
                'Existem obras vendidas sem autores vinculados.';
        }

        if ($obrasComParticipacaoInvalida->isNotEmpty()) {
            $pendencias[] =
                'Existem obras cuja participação autoral não totaliza 100%.';
        }

        if ($vendasSemContrato->isNotEmpty()) {
            $pendencias[] =
                'Existem vendas sem contrato ativo e válido.';
        }

        try {
            $apuracao->update([
                'total_importacoes' => $importacoes->count(),
                'total_vendas' => $totalVendas,
                'total_autores' => $totalAutores,
                'valor_bruto' => $valorBruto,
                'etapa' => $podeAvancar
                    ? 'calculo'
                    : 'verificacao',
                'situacao' => 'em_andamento',
                'observacoes' => $podeAvancar
                    ? null
                    : implode(' ', $pendencias),
            ]);

            return response()->json([
                'mensagem' => $podeAvancar
                    ? 'Verificação concluída com sucesso.'
                    : 'A verificação encontrou pendências.',
                'pode_avancar' => $podeAvancar,
                'pendencias' => $pendencias,
                'resumo' => [
                    'total_importacoes' => $importacoes->count(),
                    'importacoes_com_erro' =>
                    $importacoesComErro->count(),
                    'registros_de_venda' => $vendas->count(),
                    'quantidade_vendida' => $totalVendas,
                    'total_autores' => $totalAutores,
                    'valor_bruto' => $valorBruto,
                    'vendas_sem_obra' => $vendasSemObra->count(),
                    'vendas_sem_autores' =>
                    $vendasSemAutores->count(),
                    'obras_com_participacao_invalida' =>
                    $obrasComParticipacaoInvalida->count(),
                    'vendas_sem_contrato' =>
                    $vendasSemContrato->count(),
                ],
                'apuracao' => $apuracao->fresh(),
            ], $podeAvancar ? 200 : 422);
        } catch (Throwable $erro) {
            report($erro);

            return response()->json([
                'mensagem' =>
                'Não foi possível realizar a verificação.',
            ], 500);
        }
    }

    /**
     * Calcula e grava os royalties da apuração.
     */
    public function calcular(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'ano' => [
                'required',
                'integer',
                'between:2000,2100',
            ],
            'trimestre' => [
                'required',
                'integer',
                'between:1,4',
            ],
        ]);

        $ano = (int) $dados['ano'];
        $trimestre = (int) $dados['trimestre'];

        try {
            $resultado = DB::transaction(function () use ($ano, $trimestre) {
                $apuracao = Apuracao::query()
                    ->where('ano', $ano)
                    ->where('trimestre', $trimestre)
                    ->lockForUpdate()
                    ->first();

                if (!$apuracao) {
                    $apuracao = $this->localizarOuCriarApuracao(
                        $ano,
                        $trimestre
                    );
                }

                if ($apuracao->estaConcluida()) {
                    throw ValidationException::withMessages([
                        'apuracao' => [
                            'A apuração já está concluída.',
                        ],
                    ]);
                }

                $inicio = Carbon::parse(
                    $apuracao->periodo_inicio
                )->toDateString();

                $fim = Carbon::parse(
                    $apuracao->periodo_fim
                )->toDateString();

                $vendas = Venda::query()
                    ->with([
                        'obra.autores',
                        'obra.contratos',
                    ])
                    ->whereBetween('data_venda', [
                        $inicio,
                        $fim,
                    ])
                    ->where(function (Builder $query) use ($apuracao) {
                        $query
                            ->naoApuradas()
                            ->orWhereHas(
                                'apuracoes',
                                fn(Builder $subquery) =>
                                $subquery->where(
                                    'apuracoes.id_apuracoes',
                                    $apuracao->id_apuracoes
                                )
                            );
                    })
                    ->lockForUpdate()
                    ->get();

                if ($vendas->isEmpty()) {
                    throw ValidationException::withMessages([
                        'vendas' => [
                            'Não existem vendas disponíveis para esta apuração.',
                        ],
                    ]);
                }

                $this->validarVendasParaCalculo($vendas);

                $royaltiesCalculados =
                    $this->calcularRoyaltiesDasVendas($vendas);

                $apuracao->royalties()->delete();

                foreach ($royaltiesCalculados as $royalty) {
                    Royalty::create(array_merge($royalty, [
                        'apuracoes_id_apuracoes' =>
                        $apuracao->id_apuracoes,
                    ]));
                }

                $apuracao->vendas()->sync(
                    $vendas->pluck('id_vendas')->all()
                );

                $valorBruto = round(
                    (float) $vendas->sum('valor_bruto'),
                    2
                );

                $valorRoyalties = round(
                    (float) $royaltiesCalculados->sum(
                        'valor_final'
                    ),
                    2
                );

                $totalAutores = $royaltiesCalculados
                    ->pluck('autores_id_autores')
                    ->unique()
                    ->count();

                $apuracao->update([
                    'status' => false,
                    'etapa' => 'documentos',
                    'situacao' => 'em_andamento',
                    'total_importacoes' => $vendas
                        ->pluck('importacoes_id_importacoes')
                        ->filter()
                        ->unique()
                        ->count(),
                    'total_vendas' => (int) $vendas->sum(
                        'quantidade'
                    ),
                    'total_autores' => $totalAutores,
                    'valor_bruto' => $valorBruto,
                    'valor_royalties' => $valorRoyalties,
                    'calculado_em' => now(),
                    'observacoes' => null,
                ]);

                return [
                    'apuracao' => $apuracao->fresh([
                        'royalties.autor',
                        'royalties.obra',
                        'vendas',
                    ]),
                    'total_royalties' =>
                    $royaltiesCalculados->count(),
                    'valor_royalties' => $valorRoyalties,
                ];
            });

            return response()->json([
                'mensagem' =>
                'Royalties calculados com sucesso.',
                ...$resultado,
            ]);
        } catch (ValidationException $erro) {
            throw $erro;
        } catch (Throwable $erro) {
            report($erro);

            return response()->json([
                'mensagem' =>
                'Não foi possível calcular os royalties.',
            ], 500);
        }
    }

    /**
     * Cancela uma apuração.
     */
    public function cancelar(
        Request $request,
        string $id
    ): JsonResponse {
        $dados = $request->validate([
            'observacoes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $apuracao = Apuracao::find($id);

        if (!$apuracao) {
            return response()->json([
                'mensagem' => 'Apuração não encontrada.',
            ], 404);
        }

        if ($apuracao->estaConcluida()) {
            return response()->json([
                'mensagem' =>
                'Uma apuração concluída não pode ser cancelada.',
            ], 422);
        }

        $apuracao->update([
            'status' => false,
            'situacao' => 'cancelada',
            'observacoes' => $dados['observacoes']
                ?? 'Apuração cancelada.',
        ]);

        return response()->json([
            'mensagem' => 'Apuração cancelada com sucesso.',
            'apuracao' => $apuracao->fresh(),
        ]);
    }

    /**
     * Retorna o período correspondente ao trimestre.
     */
    public function periodoTrimestre(
        Request $request
    ): JsonResponse {
        $dados = $request->validate([
            'ano' => [
                'required',
                'integer',
                'between:2000,2100',
            ],
            'trimestre' => [
                'required',
                'integer',
                'between:1,4',
            ],
        ]);

        return response()->json(
            $this->obterPeriodoTrimestral(
                (int) $dados['ano'],
                (int) $dados['trimestre']
            )
        );
    }

    /**
     * Valida todas as vendas antes do cálculo.
     */
    private function validarVendasParaCalculo(
        Collection $vendas
    ): void {
        foreach ($vendas as $venda) {
            if (!$venda->obra) {
                throw ValidationException::withMessages([
                    'vendas' => [
                        "A venda {$venda->id_vendas} não possui obra.",
                    ],
                ]);
            }

            if ($venda->obra->autores->isEmpty()) {
                throw ValidationException::withMessages([
                    'autores' => [
                        "A obra {$venda->obra->titulo} não possui autores.",
                    ],
                ]);
            }

            if (!$venda->obra->participacoesSaoValidas()) {
                throw ValidationException::withMessages([
                    'participacoes' => [
                        "As participações da obra {$venda->obra->titulo} não totalizam 100%.",
                    ],
                ]);
            }

            if (!$this->obterContratoValido($venda)) {
                throw ValidationException::withMessages([
                    'contratos' => [
                        "Não existe contrato válido para a obra {$venda->obra->titulo} na data da venda.",
                    ],
                ]);
            }
        }
    }

    /**
     * Calcula os royalties agrupados por obra, autor,
     * competência e percentual contratual.
     */
    private function calcularRoyaltiesDasVendas(
        Collection $vendas
    ): Collection {
        $resultados = collect();

        foreach ($vendas as $venda) {
            $contrato = $this->obterContratoValido($venda);

            $percentualContrato = (float)
            $contrato->percentual_royalty;

            foreach ($venda->obra->autores as $autor) {
                $percentualParticipacao = (float)
                $autor->pivot->percentual_participacao;

                $valorLiquido = (float)
                $venda->valor_liquido;

                $valorRoyaltyObra = round(
                    $valorLiquido
                        * ($percentualContrato / 100),
                    2
                );

                $valorAutor = round(
                    $valorRoyaltyObra
                        * ($percentualParticipacao / 100),
                    2
                );

                $chave = implode(':', [
                    $venda->obras_id_obras,
                    $autor->id_autores,
                    $venda->competencia,
                    number_format(
                        $percentualContrato,
                        2,
                        '.',
                        ''
                    ),
                    number_format(
                        $percentualParticipacao,
                        2,
                        '.',
                        ''
                    ),
                ]);

                if (!$resultados->has($chave)) {
                    $resultados->put($chave, [
                        'autores_id_autores' =>
                        $autor->id_autores,
                        'obras_id_obras' =>
                        $venda->obras_id_obras,
                        'valor_bruto' => 0,
                        'percentual' =>
                        $percentualContrato
                            * ($percentualParticipacao / 100),
                        'impostos' => 0,
                        'valor_calculado' => 0,
                        'valor_final' => 0,
                        'status_pagamento' => false,
                        'quantidade_vendida' => 0,
                        'valor_liquido_vendas' => 0,
                        'competencia' => $venda->competencia,
                        'memoria_calculo' => [
                            'percentual_contrato' =>
                            $percentualContrato,
                            'percentual_participacao' =>
                            $percentualParticipacao,
                            'contrato' =>
                            $contrato->numero_contrato,
                            'vendas' => [],
                        ],
                    ]);
                }

                $resultado = $resultados->get($chave);

                $resultado['valor_bruto'] +=
                    (float) $venda->valor_bruto;

                $resultado['valor_liquido_vendas'] +=
                    $valorLiquido;

                $resultado['quantidade_vendida'] +=
                    (int) $venda->quantidade;

                $resultado['valor_calculado'] +=
                    $valorAutor;

                $resultado['valor_final'] +=
                    $valorAutor;

                $resultado['memoria_calculo']['vendas'][] = [
                    'id_venda' => $venda->id_vendas,
                    'data_venda' => Carbon::parse(
                        $venda->data_venda
                    )->toDateString(),
                    'quantidade' =>
                    (int) $venda->quantidade,
                    'valor_liquido' =>
                    round($valorLiquido, 2),
                    'royalty_calculado' =>
                    round($valorAutor, 2),
                ];

                $resultado['valor_bruto'] = round(
                    $resultado['valor_bruto'],
                    2
                );

                $resultado['valor_liquido_vendas'] = round(
                    $resultado['valor_liquido_vendas'],
                    2
                );

                $resultado['valor_calculado'] = round(
                    $resultado['valor_calculado'],
                    2
                );

                $resultado['valor_final'] = round(
                    $resultado['valor_final'],
                    2
                );

                $resultado['memoria_calculo'] =
                    $resultado['memoria_calculo'];

                $resultados->put($chave, $resultado);
            }
        }

        return $resultados->values();
    }

    /**
     * Localiza o contrato válido para a data da venda.
     */
    private function obterContratoValido(
        Venda $venda
    ): mixed {
        if (!$venda->obra) {
            return null;
        }

        $dataVenda = Carbon::parse(
            $venda->data_venda
        )->startOfDay();

        return $venda->obra->contratos
            ->filter(
                fn($contrato) =>
                (bool) $contrato->status
            )
            ->filter(function ($contrato) use ($dataVenda) {
                $inicio = Carbon::parse(
                    $contrato->data_inicio
                )->startOfDay();

                $fim = Carbon::parse(
                    $contrato->data_fim
                )->endOfDay();

                return $dataVenda->betweenIncluded(
                    $inicio,
                    $fim
                );
            })
            ->sortByDesc('data_inicio')
            ->first();
    }

    /**
     * Valida se as datas correspondem ao trimestre.
     */
    private function validarPeriodoTrimestral(
        string $periodoInicio,
        string $periodoFim,
        int $trimestre,
        int $ano
    ): void {
        $periodoEsperado = $this->obterPeriodoTrimestral(
            $ano,
            $trimestre
        );

        $inicioInformado = Carbon::parse(
            $periodoInicio
        )->toDateString();

        $fimInformado = Carbon::parse(
            $periodoFim
        )->toDateString();

        if (
            $inicioInformado
            !== $periodoEsperado['periodo_inicio']
            || $fimInformado
            !== $periodoEsperado['periodo_fim']
        ) {
            throw ValidationException::withMessages([
                'periodo_inicio' => [
                    'As datas informadas não correspondem ao trimestre selecionado.',
                ],
            ]);
        }
    }

    /**
     * Localiza a apuração do período informado ou cria uma nova,
     * seguindo os mesmos valores padrão usados em store().
     */
    private function localizarOuCriarApuracao(
        int $ano,
        int $trimestre
    ): Apuracao {
        $apuracao = Apuracao::query()
            ->where('ano', $ano)
            ->where('trimestre', $trimestre)
            ->first();

        if ($apuracao) {
            return $apuracao;
        }

        $periodo = $this->obterPeriodoTrimestral(
            $ano,
            $trimestre
        );

        return Apuracao::create([
            'ano' => $ano,
            'trimestre' => $trimestre,
            'periodo_inicio' => $periodo['periodo_inicio'],
            'periodo_fim' => $periodo['periodo_fim'],
            'status' => false,
            'etapa' => 'verificacao',
            'situacao' => 'em_andamento',
            'data_processamento' => now()->toDateString(),
            'total_importacoes' => 0,
            'total_vendas' => 0,
            'total_autores' => 0,
            'total_documentos' => 0,
            'valor_bruto' => 0,
            'valor_royalties' => 0,
        ]);
    }

    /**
     * Calcula o primeiro e último dia do trimestre.
     */
    private function obterPeriodoTrimestral(
        int $ano,
        int $trimestre
    ): array {
        $mesInicial = (($trimestre - 1) * 3) + 1;

        $inicio = Carbon::create(
            $ano,
            $mesInicial,
            1
        )->startOfMonth();

        $fim = $inicio
            ->copy()
            ->addMonths(2)
            ->endOfMonth();

        return [
            'ano' => $ano,
            'trimestre' => $trimestre,
            'periodo_inicio' => $inicio->toDateString(),
            'periodo_fim' => $fim->toDateString(),
        ];
    }
}
