<?php

namespace App\Services;

use App\Models\Apuracao;
use App\Models\Royalty;
use DomainException;
use Illuminate\Support\Collection;

class DocumentoService
{
    public function gerar(Apuracao $apuracao): Collection
    {
        $this->validarApuracao($apuracao);

        $documentos = collect();

        $documentos = $documentos->merge(
            $this->gerarDemonstrativos($apuracao)
        );

        $documentos = $documentos->merge(
            $this->gerarPedidosPagamento($apuracao)
        );

        $carta = $this->gerarCartaSolicitacao($apuracao);

        if ($carta !== null) {
            $documentos->push($carta);
        }

        return $documentos;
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

    private function gerarDemonstrativos(
        Apuracao $apuracao
    ): Collection {
        $royaltiesPorObra = $this
            ->buscarRoyaltiesDaApuracao($apuracao)
            ->filter(
                fn (Royalty $royalty): bool => $royalty->possuiObra()
            )
            ->groupBy('obras_id_obras');

        return $royaltiesPorObra
            ->map(function (
                Collection $royaltiesDaObra
            ) use ($apuracao): array {

                /** @var Royalty $primeiroRoyalty */
                $primeiroRoyalty = $royaltiesDaObra->first();

                return [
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
            })
            ->values();
    }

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

    private function gerarPedidosPagamento(
        Apuracao $apuracao
    ): Collection {
        return collect();
    }

    private function gerarCartaSolicitacao(
        Apuracao $apuracao
    ): mixed {
        return null;
    }
}