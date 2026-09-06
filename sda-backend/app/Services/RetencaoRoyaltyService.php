<?php

namespace App\Services;

use App\Models\Royalty;
use App\Models\SaldoRetido;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class RetencaoRoyaltyService
{
    private const VALOR_MINIMO_PAGAMENTO = 50.00;
    private const DATA_LIBERACAO_OBRIGATORIA = '01-31'; // 31 de janeiro

    public function aplicarRegraDe50(Collection $royaltiesCalculados, int $ano, int $trimestre): Collection
    {
        $royaltiesProcessados = collect();

        foreach ($royaltiesCalculados as $royalty) {
            $valorFinal = (float) $royalty['valor_calculado'];

            if ($valorFinal < self::VALOR_MINIMO_PAGAMENTO) {
                $royaltyRetido = $this->reterRoyalty($royalty, $ano, $trimestre);
                $royaltiesProcessados->push($royaltyRetido);
            } else {
                $royalty['valor_retido'] = 0;
                $royalty['status_retencao'] = 'nao_retido';
                $royalty['motivo_retencao'] = null;
                $royalty['data_liberacao_obrigatoria'] = null;
                $royaltiesProcessados->push($royalty);
            }
        }

        return $royaltiesProcessados;
    }

    private function reterRoyalty(array $royalty, int $ano, int $trimestre): array
    {
        $valorFinal = (float) $royalty['valor_calculado'];
        
        $dataLiberacao = $this->obterDataLiberacaoObrigatoria($ano);

        $royalty['valor_retido'] = $valorFinal;
        $royalty['valor_final'] = 0;
        $royalty['valor_calculado'] = 0;
        $royalty['status_retencao'] = 'retido';
        $royalty['data_liberacao_obrigatoria'] = $dataLiberacao;
        $royalty['motivo_retencao'] = sprintf(
            'Valor de R$ %.2f é inferior ao mínimo de R$ %.2f. Será acumulado para próximo período.',
            $valorFinal,
            self::VALOR_MINIMO_PAGAMENTO
        );

        $this->registrarSaldoRetido(
            $royalty['autores_id_autores'],
            $royalty['obras_id_obras'],
            $valorFinal,
            $ano,
            $trimestre,
            $dataLiberacao
        );

        return $royalty;
    }

    private function registrarSaldoRetido(
        int $autorId,
        int $obraId,
        float $valor,
        int $ano,
        int $trimestre,
        string $dataLiberacao
    ): void {
        $saldoRetido = SaldoRetido::query()
            ->where('autores_id_autores', $autorId)
            ->where('obras_id_obras', $obraId)
            ->where('ano_retencao', $ano)
            ->where('trimestre_retencao', $trimestre)
            ->first();

        if ($saldoRetido) {
            $novoSaldo = (float) $saldoRetido->saldo_retido + $valor;
            $saldoRetido->update([
                'saldo_retido' => $novoSaldo,
            ]);
            $saldoRetido->adicionarMovimentacao(
                'Adição de royalty retido',
                $valor
            );
        } else {
            SaldoRetido::create([
                'autores_id_autores' => $autorId,
                'obras_id_obras' => $obraId,
                'saldo_retido' => $valor,
                'ano_retencao' => $ano,
                'trimestre_retencao' => $trimestre,
                'data_liberacao_obrigatoria' => $dataLiberacao,
                'status' => 'retido',
                'historico_movimentacoes' => [
                    [
                        'data' => now()->toDateTimeString(),
                        'descricao' => 'Criação de saldo retido',
                        'valor' => $valor,
                        'saldo_anterior' => 0,
                    ],
                ],
            ]);
        }
    }

    public function liberarSaldoRetidoObrigatorio(): void
    {
        $dataAtual = now();
        $anoAtual = $dataAtual->year;
        $mesAtual = $dataAtual->month;

        if ($mesAtual >= 2) {
            $anoAlvo = $anoAtual;
        } else {
            $anoAlvo = $anoAtual - 1;
        }

        $saldosAtrasados = SaldoRetido::query()
            ->where('status', 'retido')
            ->where('ano_retencao', '<=', $anoAlvo)
            ->where('data_liberacao_obrigatoria', '<=', now())
            ->get();

        foreach ($saldosAtrasados as $saldo) {
            $this->liberarSaldo($saldo);
        }
    }

    private function liberarSaldo(SaldoRetido $saldo): void
    {
        $saldo->update([
            'status' => 'liberado',
        ]);

        $saldo->adicionarMovimentacao(
            'Liberação obrigatória por data de vencimento',
            -(float) $saldo->saldo_retido
        );
    }

    public function obterRoyaltiesRetidosPorAutor(int $autorId): Collection
    {
        return SaldoRetido::query()
            ->where('autores_id_autores', $autorId)
            ->where('status', 'retido')
            ->with(['obra:id_obras,titulo'])
            ->get();
    }

    private function obterDataLiberacaoObrigatoria(int $ano): string
    {
        $proximoAno = $ano + 1;
        return Carbon::createFromDate($proximoAno, 1, 31, 'America/Sao_Paulo')
            ->endOfDay()
            ->toDateTimeString();
    }
}
