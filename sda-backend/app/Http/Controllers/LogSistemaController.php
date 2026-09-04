<?php

namespace App\Http\Controllers;

use App\Models\LogSistema;
use Illuminate\Http\Request;

use App\Http\Requests\StoreLogSistemaRequest;
use App\Http\Requests\UpdateLogSistemaRequest;

class LogSistemaController extends Controller
{
    /**
     * Display a listing of the resource (paginado, filtros no banco).
     */
    public function index(Request $request)
    {
        $query = LogSistema::query()
            ->leftJoin('users', 'users.id', '=', 'logs_sistema.users_id')
            ->select([
                'logs_sistema.id_logs_sistema',
                'logs_sistema.acao',
                'logs_sistema.tabela_afetada',
                'logs_sistema.data_hora',
                'logs_sistema.ip',
                'users.name as usuario_nome',
            ]);

        // Filtros aplicados no banco (não no frontend)
        if ($request->filled('acao')) {
            $query->where(
                'logs_sistema.acao',
                $request->string('acao')->toString()
            );
        }

        if ($request->filled('tabela')) {
            $query->where(
                'logs_sistema.tabela_afetada',
                $request->string('tabela')->toString()
            );
        }

        $termoBusca = trim($request->string('busca')->toString());

        if ($termoBusca !== '') {
            $query->where(function ($subquery) use ($termoBusca): void {
                $subquery
                    ->where('users.name', 'like', "%{$termoBusca}%")
                    ->orWhere('logs_sistema.tabela_afetada', 'like', "%{$termoBusca}%")
                    ->orWhere('logs_sistema.acao', 'like', "%{$termoBusca}%");
            });
        }

        $query->orderByDesc('logs_sistema.data_hora')
            ->orderByDesc('logs_sistema.id_logs_sistema');

        $logs = $query->paginate(
            max(1, min($request->integer('per_page', 10), 100)),
            ['*'],
            'page',
            $request->integer('page', 1)
        );

        $logs->getCollection()
            ->transform(function ($log): array {
                return [
                    'id' => $log->id_logs_sistema,
                    'titulo' => $this->formatarTituloAtividade(
                        $log->acao,
                        $log->tabela_afetada
                    ),
                    'acao' => $log->acao,
                    'tabela' => $log->tabela_afetada,
                    'usuario' => $log->usuario_nome ?? 'Sistema',
                    'ip' => $log->ip,
                    'data_hora' => $log->data_hora,
                ];
            });

        return response()->json($logs);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLogSistemaRequest $request)
    {
        $log = LogSistema::create($request->validated());
        return response()->json($log, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $log = LogSistema::find($id);
        if (!$log){
            return response()->json(['mensagem' => 'Log não encontrado'], 404);
        }
        return response()->json($log);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLogSistemaRequest $request, string $id)
    {
        $log = LogSistema::find($id);
        if(!$log){
            return response()->json(['mensagem' => 'log não encontrado'], 404);
        }
        $log->update($request->validated());
        return response()->json($log);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $log = LogSistema::find($id);
        if(!$log){
            return response()->json(['mensagem' => 'Log não encontrado'], 404);
        }
        $log->delete();
        return response()->json(['mensagem' => 'Log apagado com sucesso']);
    }

    /**
     * Formata o título legível da atividade (mesmo padrão do dashboard).
     */
    private function formatarTituloAtividade(
        ?string $acao,
        ?string $tabela
    ): string {
        $acaoNormalizada = strtolower(trim((string) $acao));
        $tabelaNormalizada = strtolower(trim((string) $tabela));

        $acaoFormatada = match ($acaoNormalizada) {
            'create', 'created', 'criado', 'criacao', 'criação' => 'Cadastro realizado',
            'update', 'updated', 'atualizado', 'atualizacao', 'atualização' => 'Registro atualizado',
            'delete', 'deleted', 'excluido', 'excluído', 'exclusao', 'exclusão' => 'Registro excluído',
            'importacao', 'importação' => 'Importação realizada',
            'login', 'logout' => ucfirst($acaoNormalizada),
            default => $acao
                ? ucfirst($acao)
                : 'Atividade realizada',
        };

        $tabelaFormatada = match ($tabelaNormalizada) {
            'autores' => 'de autor',
            'obras' => 'de obra',
            'importacoes' => 'de vendas',
            'vendas' => 'de venda',
            'apuracoes' => 'de apuração',
            'royalties' => 'de royalties',
            'pagamentos' => 'de pagamento',
            'documentos' => 'de documento',
            'saldos_retidos' => 'de saldo retido',
            'contratos' => 'de contrato',
            'users' => 'de usuário',
            default => $tabela
                ? 'em ' . str_replace('_', ' ', $tabela)
                : '',
        };

        return trim($acaoFormatada . ' ' . $tabelaFormatada);
    }
}
