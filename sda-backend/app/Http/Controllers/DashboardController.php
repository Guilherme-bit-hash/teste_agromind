<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Importacao;
use App\Models\LogSistema;
use App\Models\Obra;
use App\Models\Pagamento;
use App\Models\Royalty;
use App\Models\SaldoRetido;
use App\Models\Venda;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    /**
     * Dashboard do administrador.
     */
    public function admin(): JsonResponse
    {
        $hoje = Carbon::now();

        /*
        |--------------------------------------------------------------------------
        | Trimestre atual
        |--------------------------------------------------------------------------
        */

        $numeroTrimestreAtual = (int) ceil($hoje->month / 3);

        $mesInicialTrimestre = (($numeroTrimestreAtual - 1) * 3) + 1;

        $inicioTrimestreAtual = Carbon::create(
            $hoje->year,
            $mesInicialTrimestre,
            1
        )->startOfDay();

        $fimTrimestreAtual = $inicioTrimestreAtual
            ->copy()
            ->addMonths(3)
            ->subSecond();

        /*
        |--------------------------------------------------------------------------
        | Trimestre anterior
        |--------------------------------------------------------------------------
        */

        $inicioTrimestreAnterior = $inicioTrimestreAtual
            ->copy()
            ->subMonths(3)
            ->startOfDay();

        $fimTrimestreAnterior = $inicioTrimestreAtual
            ->copy()
            ->subSecond();

        $numeroTrimestreAnterior = (int) ceil(
            $inicioTrimestreAnterior->month / 3
        );

        /*
        |--------------------------------------------------------------------------
        | Indicadores
        |--------------------------------------------------------------------------
        */

        $autoresAtivos = Autor::query()
            ->where('ativo', true)
            ->count();

        $obrasCadastradas = Obra::query()->count();

        $importacoesCiclo = Importacao::query()
            ->whereBetween('created_at', [
                $inicioTrimestreAtual,
                $fimTrimestreAtual,
            ])
            ->count();

        $saldosRetidos = SaldoRetido::query()
            ->where('status', true)
            ->sum('valor');

        $pagoUltimoCiclo = Pagamento::query()
            ->whereBetween('data_pagamento', [
                $inicioTrimestreAnterior->toDateString(),
                $fimTrimestreAnterior->toDateString(),
            ])
            ->sum('valor_pago');

        /*
        |--------------------------------------------------------------------------
        | Autores mostrados no dashboard (eager loading — evita N+1)
        |--------------------------------------------------------------------------
        */

        $autores = Autor::query()
            ->where('ativo', true)
            ->withCount('obras')
            ->withSum(
                ['saldosRetidos' => fn ($query) => $query->where('status', true)],
                'valor'
            )
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function (Autor $autor): array {
                return [
                    'id' => $autor->id_autores,
                    'nome' => $autor->nome,
                    'cpf_cnpj' => $autor->cpf_cnpj,
                    'obras_count' => (int) $autor->obras_count,
                    'saldo_retido' => (float) ($autor->saldos_retidos_sum_valor ?? 0),
                    'ativo' => (bool) $autor->ativo,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Últimas atividades
        |--------------------------------------------------------------------------
        */

        $ultimasAtividades = LogSistema::query()
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'logs_sistema.users_id'
            )
            ->orderByDesc('logs_sistema.data_hora')
            ->limit(5)
            ->get([
                'logs_sistema.id_logs_sistema',
                'logs_sistema.acao',
                'logs_sistema.tabela_afetada',
                'logs_sistema.data_hora',
                'users.name as usuario_nome',
            ])
            ->map(function ($atividade): array {
                return [
                    'id' => $atividade->id_logs_sistema,
                    'titulo' => $this->formatarTituloAtividade(
                        $atividade->acao,
                        $atividade->tabela_afetada
                    ),
                    'acao' => $atividade->acao,
                    'tabela' => $atividade->tabela_afetada,
                    'usuario' => $atividade->usuario_nome ?? 'Sistema',
                    'data_hora' => $atividade->data_hora,
                ];
            })
            ->values();

        return response()->json([
            'ciclo_atual' => [
                'numero' => $numeroTrimestreAtual,
                'ano' => $hoje->year,
                'nome' => "{$numeroTrimestreAtual}º Trimestre {$hoje->year}",
                'periodo' => $this->formatarPeriodo(
                    $inicioTrimestreAtual,
                    $fimTrimestreAtual
                ),
                'data_inicio' => $inicioTrimestreAtual->toDateString(),
                'data_fim' => $fimTrimestreAtual->toDateString(),
                'status' => 'ABERTO',
            ],

            'ultimo_ciclo' => [
                'numero' => $numeroTrimestreAnterior,
                'ano' => $inicioTrimestreAnterior->year,
                'nome' => "{$numeroTrimestreAnterior}º Trimestre {$inicioTrimestreAnterior->year}",
            ],

            'indicadores' => Cache::remember(
                'dashboard_admin_indicadores',
                now()->addSeconds(60),
                function () use (
                    $autoresAtivos,
                    $obrasCadastradas,
                    $importacoesCiclo,
                    $saldosRetidos,
                    $pagoUltimoCiclo
                ): array {
                    return [
                        'autores_ativos' => $autoresAtivos,
                        'obras_cadastradas' => $obrasCadastradas,
                        'importacoes_ciclo' => $importacoesCiclo,
                        'saldos_retidos' => (float) $saldosRetidos,
                        'pago_ultimo_ciclo' => (float) $pagoUltimoCiclo,
                    ];
                }
            ),

            'ultimas_atividades' => $ultimasAtividades,
            'autores' => $autores,
        ]);
    }

    /**
     * Dashboard do analista.
     */
    public function analista(): JsonResponse
    {
        $totalVendasMes = Venda::query()
            ->whereMonth('data_venda', now()->month)
            ->whereYear('data_venda', now()->year)
            ->sum('valor_bruto');

        $royaltiesPendentes = Royalty::query()
            ->where('status_pagamento', false)
            ->sum('valor_final');

        $autoresPendentes = Autor::query()
            ->where(function ($query) {
                $query
                    ->whereNull('banco')
                    ->orWhereNull('agencia')
                    ->orWhereNull('conta');
            })
            ->count();

        $autoresPendencias = Autor::query()
            ->where(function ($query) {
                $query
                    ->whereNull('banco')
                    ->orWhereNull('agencia')
                    ->orWhereNull('conta');
            })
            ->limit(5)
            ->get([
                'id_autores',
                'nome',
                'cpf_cnpj',
                'email',
            ]);

        return response()->json([
            'total_vendas_mes' => (float) $totalVendasMes,
            'royalties_estimados' => (float) $royaltiesPendentes,
            'autores_pendentes' => $autoresPendentes,
            'autores_pendencias' => $autoresPendencias,
        ]);
    }

    /**
     * Dashboard do autor.
     */
    public function autor(Request $request): JsonResponse
    {
        $autorId = $request->query('autor_id');

        if (!$autorId) {
            return response()->json([
                'mensagem' => 'Autor não identificado.',
            ], 400);
        }

        $autor = Autor::query()->find($autorId);

        if (!$autor) {
            return response()->json([
                'mensagem' => 'Autor não encontrado.',
            ], 404);
        }

        $saldoAReceber = Royalty::query()
            ->where('autores_id_autores', $autorId)
            ->where('status_pagamento', false)
            ->sum('valor_final');

        $totalRecebido = Pagamento::query()
            ->whereHas('royalty', function ($query) use ($autorId) {
                $query->where(
                    'autores_id_autores',
                    $autorId
                );
            })
            ->sum('valor_pago');

        $obrasPublicadas = $autor->obras()->count();

        $ultimoPagamento = Pagamento::query()
            ->whereHas('royalty', function ($query) use ($autorId) {
                $query->where(
                    'autores_id_autores',
                    $autorId
                );
            })
            ->orderByDesc('data_pagamento')
            ->first();

        $previsaoProximoRepasse = 'Não disponível';

        if ($ultimoPagamento?->data_pagamento) {
            $previsaoProximoRepasse = Carbon::parse(
                $ultimoPagamento->data_pagamento
            )
                ->addMonth()
                ->format('d/m/Y');
        }

        return response()->json([
            'saldo_a_receber' => (float) $saldoAReceber,
            'total_recebido' => (float) $totalRecebido,
            'obras_publicadas' => $obrasPublicadas,
            'previsao_proximo_repasse' => $previsaoProximoRepasse,
            'autor_nome' => $autor->nome,
        ]);
    }

    private function formatarPeriodo(
        Carbon $inicio,
        Carbon $fim
    ): string {
        $meses = [
            1 => 'Jan',
            2 => 'Fev',
            3 => 'Mar',
            4 => 'Abr',
            5 => 'Mai',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Ago',
            9 => 'Set',
            10 => 'Out',
            11 => 'Nov',
            12 => 'Dez',
        ];

        return $meses[$inicio->month]
            . ' - '
            . $meses[$fim->month];
    }

    private function formatarTituloAtividade(
        ?string $acao,
        ?string $tabela
    ): string {
        $acaoNormalizada = strtolower(trim((string) $acao));
        $tabelaNormalizada = strtolower(trim((string) $tabela));

        $acaoFormatada = match ($acaoNormalizada) {
            'create',
            'created',
            'criado',
            'criacao',
            'criação' => 'Cadastro realizado',

            'update',
            'updated',
            'atualizado',
            'atualizacao',
            'atualização' => 'Registro atualizado',

            'delete',
            'deleted',
            'excluido',
            'excluído',
            'exclusao',
            'exclusão' => 'Registro excluído',

            'importacao',
            'importação' => 'Importação realizada',

            default => $acao
                ? ucfirst($acao)
                : 'Atividade realizada',
        };

        $tabelaFormatada = match ($tabelaNormalizada) {
            'autores' => 'de autor',
            'obras' => 'de obra',
            'importacoes' => 'de vendas',
            'apuracoes' => 'de apuração',
            'royalties' => 'de royalties',
            'pagamentos' => 'de pagamento',
            'documentos' => 'de documento',
            'saldos_retidos' => 'de saldo retido',

            default => $tabela
                ? 'em ' . str_replace('_', ' ', $tabela)
                : '',
        };

        return trim($acaoFormatada . ' ' . $tabelaFormatada);
    }
}