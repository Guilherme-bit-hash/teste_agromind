<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreObraRequest;
use App\Http\Requests\UpdateObraRequest;
use App\Models\Obra;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use App\Http\Requests\AtualizarAutorRoyaltyRequest;


class ObraController extends Controller
{
    /**
     * Lista as obras com filtros opcionais.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Obra::query()
            ->with([
                'categoria',
                'autores',
            ]);

        if ($request->filled('autor_id')) {
            $autorId = $request->integer('autor_id');

            $query->whereHas(
                'autores',
                fn ($autorQuery) =>
                    $autorQuery->where('autores.id_autores', $autorId)
            );
        }

        /*
         * Compatibilidade temporária com o nome utilizado pelo frontend antigo.
         * O filtro agora é feito pela tabela pivô, e não por uma coluna em obras.
         */
        if (
            !$request->filled('autor_id')
            && $request->filled('autores_id_autores')
        ) {
            $autorId = $request->integer('autores_id_autores');

            $query->whereHas(
                'autores',
                fn ($autorQuery) =>
                    $autorQuery->where('autores.id_autores', $autorId)
            );
        }

        if ($request->filled('categoria_id')) {
            $query->where(
                'categorias_id_categorias',
                $request->integer('categoria_id')
            );
        }

        if ($request->filled('categorias_id_categorias')) {
            $query->where(
                'categorias_id_categorias',
                $request->integer('categorias_id_categorias')
            );
        }

        if ($request->filled('status')) {
            $status = strtolower($request->string('status')->toString());

            // "inativas"/"inativos" = tudo que não está publicado.
            if (in_array($status, ['inativas', 'inativa', 'inativos', 'inativo'], true)) {
                $query->where('status', '!=', 'publicado');
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('tipo_obra')) {
            $query->where(
                'tipo_obra',
                $request->string('tipo_obra')->toString()
            );
        }

        if ($request->filled('ano_publicacao')) {
            $query->where(
                'ano_publicacao',
                $request->integer('ano_publicacao')
            );
        }

        if ($request->filled('busca')) {
            $busca = trim($request->string('busca')->toString());

            $query->where(function ($subquery) use ($busca): void {
                $subquery
                    ->where('titulo', 'like', "%{$busca}%")
                    ->orWhere('isbn', 'like', "%{$busca}%");
            });
        }

        $query->orderBy('titulo');

        if ($request->boolean('paginar')) {
            $porPagina = max(
                1,
                min($request->integer('por_pagina', 15), 100)
            );

            return response()->json(
                $query->paginate($porPagina)
            );
        }

        return response()->json($query->get());
    }

    /**
     * Cadastra uma obra e vincula seus autores.
     */
    public function store(StoreObraRequest $request): JsonResponse
    {
        try {
            $obra = DB::transaction(function () use ($request): Obra {
                $dadosValidados = $request->validated();
                $dadosValidados['edicao'] = 'Senac';
                $autores = $dadosValidados['autores'];

                unset($dadosValidados['autores']);

                $obra = Obra::create($dadosValidados);

                $obra->autores()->sync(
                    $this->prepararAutoresParaSincronizacao($autores)
                );

                return $obra;
            });

            $obra->load([
                'categoria',
                'autores',
            ]);

            return response()->json(
                [
                    'mensagem' => 'Obra cadastrada com sucesso.',
                    'obra' => $obra,
                ],
                201
            );
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(
                [
                    'mensagem' => 'Não foi possível cadastrar a obra.',
                ],
                500
            );
        }
    }

    /**
     * Exibe uma obra específica.
     */
    public function show(string $id): JsonResponse
    {
        $obra = Obra::query()
            ->with([
                'categoria',
                'autores',
                'contratos',
            ])
            ->find($id);

        if (!$obra) {
            return response()->json(
                [
                    'mensagem' => 'Obra não encontrada.',
                ],
                404
            );
        }

        return response()->json($obra);
    }

    /**
     * Atualiza os dados da obra e, quando informados, seus autores.
     */
    public function update(
        UpdateObraRequest $request,
        string $id
    ): JsonResponse {
        $obra = Obra::find($id);

        if (!$obra) {
            return response()->json(
                [
                    'mensagem' => 'Obra não encontrada.',
                ],
                404
            );
        }

        try {
            DB::transaction(function () use ($request, $obra): void {
                $dadosValidados = $request->validated();
                $dadosValidados = $request->validated();
                $autoresForamInformados = array_key_exists(
                    'autores',
                    $dadosValidados
                );

                $autores = $dadosValidados['autores'] ?? [];

                unset($dadosValidados['autores']);

                if (!empty($dadosValidados)) {
                    $obra->update($dadosValidados);
                }

                if ($autoresForamInformados) {
                    $obra->autores()->sync(
                        $this->prepararAutoresParaSincronizacao($autores)
                    );
                }
            });

            $obra->refresh()->load([
                'categoria',
                'autores',
            ]);

            return response()->json([
                'mensagem' => 'Obra atualizada com sucesso.',
                'obra' => $obra,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(
                [
                    'mensagem' => 'Não foi possível atualizar a obra.',
                ],
                500
            );
        }
    }

    /**
     * Exclui uma obra sem movimentações vinculadas.
     */
    public function destroy(string $id): JsonResponse
    {
        $obra = Obra::find($id);

        if (!$obra) {
            return response()->json(
                [
                    'mensagem' => 'Obra não encontrada.',
                ],
                404
            );
        }

        $vinculos = $this->verificarVinculosDaObra($obra);

        if (!empty($vinculos)) {
            return response()->json(
                [
                    'mensagem' =>
                        'A obra não pode ser excluída porque possui registros vinculados.',
                    'vinculos' => $vinculos,
                ],
                409
            );
        }

        try {
            DB::transaction(function () use ($obra): void {
                $obra->autores()->detach();
                $obra->delete();
            });

            return response()->json([
                'mensagem' => 'Obra apagada com sucesso.',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(
                [
                    'mensagem' => 'Não foi possível excluir a obra.',
                ],
                500
            );
        }
    }


public function atualizarAutorRoyalty(
    AtualizarAutorRoyaltyRequest $request,
    Obra $obra
): JsonResponse {
    try {
        $obra->update([
            'autor_royalty_id' => $request->validated('autor_royalty_id'),
        ]);

        $obra->refresh()->load([
            'categoria',
            'autores',
            'autorRoyalty',
        ]);

        return response()->json([
            'mensagem' => 'Autor responsável pelo royalty atualizado com sucesso.',
            'obra' => $obra,
        ]);
    } catch (Throwable $exception) {
        report($exception);

        return response()->json(
            [
                'mensagem' => 'Não foi possível atualizar o autor responsável pelo royalty.',
            ],
            500
        );
    }
}

    /**
     * Converte a lista recebida no formato esperado pelo método sync().
     *
     * Resultado:
     *
     * [
     *     1 => ['percentual_participacao' => 60],
     *     2 => ['percentual_participacao' => 40],
     * ]
     */
    private function prepararAutoresParaSincronizacao(array $autores): array
    {
        $dadosSincronizacao = [];

        foreach ($autores as $autor) {
            $dadosSincronizacao[(int) $autor['id_autores']] = [
                'percentual_participacao' =>
                    (float) $autor['percentual_participacao'],
            ];
        }

        return $dadosSincronizacao;
    }

    /**
     * Verifica registros que impedem a exclusão da obra.
     */
    private function verificarVinculosDaObra(Obra $obra): array
    {
        $vinculos = [];

        $totalVendas = DB::table('vendas')
            ->where('obras_id_obras', $obra->id_obras)
            ->count();

        $totalContratos = DB::table('contratos')
            ->where('obras_id_obras', $obra->id_obras)
            ->count();

        $totalRoyalties = DB::table('royalties')
            ->where('obras_id_obras', $obra->id_obras)
            ->count();

        if ($totalVendas > 0) {
            $vinculos['vendas'] = $totalVendas;
        }

        if ($totalContratos > 0) {
            $vinculos['contratos'] = $totalContratos;
        }

        if ($totalRoyalties > 0) {
            $vinculos['royalties'] = $totalRoyalties;
        }

        return $vinculos;
    }
}