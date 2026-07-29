<?php

namespace App\Services;

use App\Models\Apuracao;
use App\Models\Documento;
use App\Models\Royalty;
use Barryvdh\DomPDF\Facade\Pdf;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class DocumentoService
{
    /**
     * Gera e persiste todos os documentos disponíveis para a apuração.
     *
     * @return Collection<int, Documento>
     */
    public function gerar(Apuracao $apuracao): Collection
    {
        $this->validarApuracao($apuracao);

        /** @var Collection<int, Documento> $documentos */
        $documentos = collect();

        try {
            $documentos = $documentos->concat(
                $this->gerarDemonstrativos($apuracao)
            );

            $documentos = $documentos->concat(
                $this->gerarPedidosPagamento($apuracao)
            );

            $carta = $this->gerarCartaSolicitacao($apuracao);

            if ($carta !== null) {
                $documentos->push($carta);
            }

            $this->atualizarApuracaoAposGeracao($apuracao);

            return $documentos->values();
        } catch (Throwable $exception) {
            $this->removerDocumentosGerados($documentos);

            throw $exception;
        }
    }

    private function validarApuracao(Apuracao $apuracao): void
    {
        if (!$apuracao->exists) {
            throw new DomainException(
                'A apuração precisa estar salva antes da geração dos documentos.'
            );
        }

        if ($apuracao->estaCancelada()) {
            throw new DomainException(
                'Não é possível gerar documentos para uma apuração cancelada.'
            );
        }

        if ($apuracao->estaFechada()) {
            throw new DomainException(
                'Não é possível alterar documentos de uma apuração fechada.'
            );
        }

        if (!$apuracao->possuiPeriodoValido()) {
            throw new DomainException(
                'A apuração não possui um período válido.'
            );
        }

        if (!$apuracao->royalties()->exists()) {
            throw new DomainException(
                'A apuração não possui royalties calculados.'
            );
        }
    }

    /**
     * Gera um demonstrativo de venda para cada obra presente na apuração.
     *
     * @return Collection<int, Documento>
     */
    private function gerarDemonstrativos(
        Apuracao $apuracao
    ): Collection {
        $royaltiesPorObra = $this
            ->buscarRoyaltiesDaApuracao($apuracao)
            ->filter(
                fn (Royalty $royalty): bool => $royalty->possuiObra()
            )
            ->groupBy('obras_id_obras');

        if ($royaltiesPorObra->isEmpty()) {
            throw new DomainException(
                'Não existem royalties vinculados a obras para gerar os demonstrativos.'
            );
        }

        /** @var Collection<int, Documento> $documentos */
        $documentos = collect();

        try {
            foreach ($royaltiesPorObra as $royaltiesDaObra) {
                /** @var Royalty|null $primeiroRoyalty */
                $primeiroRoyalty = $royaltiesDaObra->first();

                if (
                    $primeiroRoyalty === null
                    || $primeiroRoyalty->obra === null
                ) {
                    throw new DomainException(
                        'Não foi possível identificar a obra de um dos royalties.'
                    );
                }

                $dados = [
                    'apuracao' => $apuracao,
                    'obra' => $primeiroRoyalty->obra,
                    'royalties' => $royaltiesDaObra,

                    'quantidade_vendida' => (int) $royaltiesDaObra
                        ->sum('quantidade_vendida'),

                    'valor_liquido_vendas' => round(
                        (float) $royaltiesDaObra
                            ->sum('valor_liquido_vendas'),
                        2
                    ),

                    'valor_final' => round(
                        (float) $royaltiesDaObra
                            ->sum('valor_final'),
                        2
                    ),
                ];

                $documentos->push(
                    $this->gerarPdfDemonstrativo($dados)
                );
            }

            return $documentos->values();
        } catch (Throwable $exception) {
            $this->removerDocumentosGerados($documentos);

            throw $exception;
        }
    }

    private function gerarPdfDemonstrativo(array $dados): Documento
    {
        /** @var Apuracao $apuracao */
        $apuracao = $dados['apuracao'];

        $obra = $dados['obra'];

        $identificador = Str::upper(Str::random(10));

        $codigoDocumento = sprintf(
            'DV-%s-%s-%s',
            $apuracao->id_apuracoes,
            $obra->id_obras,
            $identificador
        );

        $nomeArquivo = sprintf(
            'demonstrativo-venda-apuracao-%s-obra-%s-%s.pdf',
            $apuracao->id_apuracoes,
            $obra->id_obras,
            Str::lower($identificador)
        );

        $diretorio = sprintf(
            'documentos/apuracoes/%s/demonstrativos',
            $apuracao->id_apuracoes
        );

        $caminho = $diretorio . '/' . $nomeArquivo;
        $dataGeracao = now();

        $conteudoPdf = Pdf::loadView(
            'pdf.demonstrativo-venda',
            array_merge(
                $dados,
                [
                    'codigoDocumento' => $codigoDocumento,
                    'dataGeracao' => $dataGeracao->format(
                        'd/m/Y H:i:s'
                    ),
                ]
            )
        )
            ->setPaper('a4', 'portrait')
            ->output();

        return $this->salvarDocumento(
            [
                'tipo_documento' => 'demonstrativo_venda',
                'arquivo' => $caminho,
                'nome_arquivo' => $nomeArquivo,
                'mime_type' => 'application/pdf',
                'tamanho' => strlen($conteudoPdf),
                'status' => 'gerado',
                'data_geracao' => $dataGeracao,
                'autores_id_autores' => null,
                'usuarios_id_usuarios' =>
                    $apuracao->usuarios_id_usuarios,
                'apuracoes_id_apuracoes' =>
                    $apuracao->id_apuracoes,
                'royalties_id_royalties' => null,
            ],
            $conteudoPdf
        );
    }

    /**
     * Gera um pedido de pagamento por autor.
     *
     * @return Collection<int, Documento>
     */
    private function gerarPedidosPagamento(
        Apuracao $apuracao
    ): Collection {
        $royaltiesPorAutor = $this
            ->buscarRoyaltiesDaApuracao($apuracao)
            ->filter(
                fn (Royalty $royalty): bool =>
                    $royalty->autor !== null
                    && $royalty->obra !== null
                    && $royalty->estaPendente()
                    && (float) $royalty->valor_final > 0
            )
            ->groupBy('autores_id_autores');

        if ($royaltiesPorAutor->isEmpty()) {
            throw new DomainException(
                'Não existem royalties pendentes por autor para gerar pedidos de pagamento.'
            );
        }

        /** @var Collection<int, Documento> $documentos */
        $documentos = collect();

        try {
            foreach ($royaltiesPorAutor as $royaltiesDoAutor) {
                /** @var Royalty|null $primeiroRoyalty */
                $primeiroRoyalty = $royaltiesDoAutor->first();

                if (
                    $primeiroRoyalty === null
                    || $primeiroRoyalty->autor === null
                ) {
                    throw new DomainException(
                        'Não foi possível identificar o autor de um dos royalties.'
                    );
                }

                $itens = $royaltiesDoAutor
                    ->groupBy('obras_id_obras')
                    ->map(function (
                        Collection $royaltiesDaObra
                    ): array {
                        /** @var Royalty|null $royaltyBase */
                        $royaltyBase = $royaltiesDaObra->first();

                        if (
                            $royaltyBase === null
                            || $royaltyBase->obra === null
                        ) {
                            throw new DomainException(
                                'Não foi possível identificar a obra de um dos royalties do autor.'
                            );
                        }

                        return [
                            'obra' => $royaltyBase->obra,
                            'percentual_participacao' =>
                                (float) $royaltyBase->percentual,
                            'valor' => round(
                                (float) $royaltiesDaObra
                                    ->sum('valor_final'),
                                2
                            ),
                        ];
                    })
                    ->values();

                $valorTotal = round(
                    (float) $itens->sum('valor'),
                    2
                );

                $documentos->push(
                    $this->gerarPdfPedidoPagamento([
                        'apuracao' => $apuracao,
                        'autor' => $primeiroRoyalty->autor,
                        'itens' => $itens,
                        'valorTotal' => $valorTotal,
                    ])
                );
            }

            return $documentos->values();
        } catch (Throwable $exception) {
            $this->removerDocumentosGerados($documentos);

            throw $exception;
        }
    }

    private function gerarPdfPedidoPagamento(
        array $dados
    ): Documento {
        /** @var Apuracao $apuracao */
        $apuracao = $dados['apuracao'];

        $autor = $dados['autor'];

        $identificador = Str::upper(Str::random(10));

        $codigoDocumento = sprintf(
            'PP-%s-%s-%s',
            $apuracao->id_apuracoes,
            $autor->id_autores,
            $identificador
        );

        $nomeArquivo = sprintf(
            'pedido-pagamento-apuracao-%s-autor-%s-%s.pdf',
            $apuracao->id_apuracoes,
            $autor->id_autores,
            Str::lower($identificador)
        );

        $diretorio = sprintf(
            'documentos/apuracoes/%s/pedidos-pagamento',
            $apuracao->id_apuracoes
        );

        $caminho = $diretorio . '/' . $nomeArquivo;
        $dataGeracao = now();

        $conteudoPdf = Pdf::loadView(
            'pdf.pedido-pagamento',
            array_merge(
                $dados,
                [
                    'codigoDocumento' => $codigoDocumento,
                    'dataGeracao' => $dataGeracao->format(
                        'd/m/Y H:i:s'
                    ),
                ]
            )
        )
            ->setPaper('a4', 'portrait')
            ->output();

        return $this->salvarDocumento(
            [
                'tipo_documento' => 'pedido_pagamento',
                'arquivo' => $caminho,
                'nome_arquivo' => $nomeArquivo,
                'mime_type' => 'application/pdf',
                'tamanho' => strlen($conteudoPdf),
                'status' => 'gerado',
                'data_geracao' => $dataGeracao,
                'autores_id_autores' => $autor->id_autores,
                'usuarios_id_usuarios' =>
                    $apuracao->usuarios_id_usuarios,
                'apuracoes_id_apuracoes' =>
                    $apuracao->id_apuracoes,
                'royalties_id_royalties' => null,
            ],
            $conteudoPdf
        );
    }

    /**
     * Gera uma única carta institucional para a apuração.
     */
    private function gerarCartaSolicitacao(
        Apuracao $apuracao
    ): ?Documento {
        $royalties = $this
            ->buscarRoyaltiesDaApuracao($apuracao)
            ->filter(
                fn (Royalty $royalty): bool =>
                    $royalty->autor !== null
                    && $royalty->obra !== null
                    && $royalty->estaPendente()
                    && (float) $royalty->valor_final > 0
            );

        if ($royalties->isEmpty()) {
            return null;
        }

        $autores = $royalties
            ->groupBy('autores_id_autores')
            ->map(function (
                Collection $royaltiesDoAutor
            ): array {
                /** @var Royalty|null $royaltyBase */
                $royaltyBase = $royaltiesDoAutor->first();

                if (
                    $royaltyBase === null
                    || $royaltyBase->autor === null
                ) {
                    throw new DomainException(
                        'Não foi possível identificar um dos autores da carta de solicitação.'
                    );
                }

                return [
                    'autor' => $royaltyBase->autor,
                    'total_obras' => $royaltiesDoAutor
                        ->pluck('obras_id_obras')
                        ->filter()
                        ->unique()
                        ->count(),
                    'valor' => round(
                        (float) $royaltiesDoAutor
                            ->sum('valor_final'),
                        2
                    ),
                ];
            })
            ->sortBy(
                fn (array $item): string =>
                    Str::lower($item['autor']->nome ?? '')
            )
            ->values();

        $valorTotal = round(
            (float) $autores->sum('valor'),
            2
        );

        return $this->gerarPdfCartaSolicitacao([
            'apuracao' => $apuracao,
            'autores' => $autores,
            'totalAutores' => $autores->count(),
            'totalObras' => $royalties
                ->pluck('obras_id_obras')
                ->filter()
                ->unique()
                ->count(),
            'totalPedidosPagamento' => $autores->count(),
            'valorTotal' => $valorTotal,
        ]);
    }

    private function gerarPdfCartaSolicitacao(
        array $dados
    ): Documento {
        /** @var Apuracao $apuracao */
        $apuracao = $dados['apuracao'];

        $identificador = Str::upper(Str::random(10));

        $codigoDocumento = sprintf(
            'CS-%s-%s',
            $apuracao->id_apuracoes,
            $identificador
        );

        $nomeArquivo = sprintf(
            'carta-solicitacao-apuracao-%s-%s.pdf',
            $apuracao->id_apuracoes,
            Str::lower($identificador)
        );

        $diretorio = sprintf(
            'documentos/apuracoes/%s/carta-solicitacao',
            $apuracao->id_apuracoes
        );

        $caminho = $diretorio . '/' . $nomeArquivo;
        $dataGeracao = now();

        $conteudoPdf = Pdf::loadView(
            'pdf.carta-solicitacao',
            array_merge(
                $dados,
                [
                    'codigoDocumento' => $codigoDocumento,
                    'dataGeracao' => $dataGeracao->format(
                        'd/m/Y H:i:s'
                    ),
                ]
            )
        )
            ->setPaper('a4', 'portrait')
            ->output();

        return $this->salvarDocumento(
            [
                'tipo_documento' => 'carta_solicitacao',
                'arquivo' => $caminho,
                'nome_arquivo' => $nomeArquivo,
                'mime_type' => 'application/pdf',
                'tamanho' => strlen($conteudoPdf),
                'status' => 'gerado',
                'data_geracao' => $dataGeracao,
                'autores_id_autores' => null,
                'usuarios_id_usuarios' =>
                    $apuracao->usuarios_id_usuarios,
                'apuracoes_id_apuracoes' =>
                    $apuracao->id_apuracoes,
                'royalties_id_royalties' => null,
            ],
            $conteudoPdf
        );
    }

    /**
     * Salva o arquivo e cria seu registro no banco.
     *
     * Se o banco falhar, o arquivo salvo é removido automaticamente.
     */
    private function salvarDocumento(
        array $atributos,
        string $conteudo
    ): Documento {
        $caminho = $atributos['arquivo'];

        $arquivoSalvo = Storage::disk('public')->put(
            $caminho,
            $conteudo
        );

        if (!$arquivoSalvo) {
            throw new DomainException(
                'Não foi possível salvar o arquivo do documento.'
            );
        }

        try {
            return DB::transaction(
                fn (): Documento => Documento::query()->create(
                    $atributos
                )
            );
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($caminho);

            throw $exception;
        }
    }

    /**
     * @return Collection<int, Royalty>
     */
    private function buscarRoyaltiesDaApuracao(
        Apuracao $apuracao
    ): Collection {
        return Royalty::query()
            ->with([
                'autor',
                'obra',
            ])
            ->porApuracao($apuracao->id_apuracoes)
            ->get();
    }

    private function atualizarApuracaoAposGeracao(
        Apuracao $apuracao
    ): void {
        $totalDocumentos = Documento::query()
            ->where(
                'apuracoes_id_apuracoes',
                $apuracao->id_apuracoes
            )
            ->count();

        $apuracao
            ->forceFill([
                'total_documentos' => $totalDocumentos,
                'documentos_gerados_em' => now(),
            ])
            ->save();

        $apuracao->refresh();
    }

    /**
     * Remove arquivos e registros gerados na execução atual caso o fluxo falhe.
     *
     * @param Collection<int, Documento> $documentos
     */
    private function removerDocumentosGerados(
        Collection $documentos
    ): void {
        $documentos->each(function (Documento $documento): void {
            if ($documento->arquivo) {
                Storage::disk('public')->delete(
                    $documento->arquivo
                );
            }

            $documento->delete();
        });
    }
}