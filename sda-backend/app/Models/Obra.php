<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obra extends Model
{
    use HasFactory;

    protected $table = 'obras';

    protected $primaryKey = 'id_obras';

    protected $fillable = [
        'titulo',
        'isbn',
        'tipo_obra',
        'edicao',
        'ano_publicacao',
        'preco_capa',
        'status',
        'categorias_id_categorias',
        'autor_royalty_id',
    ];

    protected $casts = [
        'ano_publicacao' => 'integer',
        'preco_capa' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(
            Categoria::class,
            'categorias_id_categorias',
            'id_categorias'
        );
    }

    public function autores(): BelongsToMany
    {
        return $this->belongsToMany(
            Autor::class,
            'obras_autores',
            'obras_id_obras',
            'autores_id_autores',
            'id_obras',
            'id_autores'
        )
            ->withPivot([
                'id_obras_autores',
                'percentual_participacao',
            ])
            ->withTimestamps();
    }

    public function autorRoyalty(): BelongsTo
    {
        return $this->belongsTo(
            Autor::class,
            'autor_royalty_id',
            'id_autores'
        );
    }

    public function vendas(): HasMany
    {
        return $this->hasMany(
            Venda::class,
            'obras_id_obras',
            'id_obras'
        );
    }

    public function royalties(): HasMany
    {
        return $this->hasMany(
            Royalty::class,
            'obras_id_obras',
            'id_obras'
        );
    }

    public function contratos(): HasMany
    {
        return $this->hasMany(
            Contrato::class,
            'obras_id_obras',
            'id_obras'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePorStatus(
        Builder $query,
        ?string $status
    ): Builder {
        if (!$status) {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopePublicadas(Builder $query): Builder
    {
        return $query->where('status', 'publicado');
    }

    public function scopeRascunhos(Builder $query): Builder
    {
        return $query->where('status', 'rascunho');
    }

    public function scopeEsgotadas(Builder $query): Builder
    {
        return $query->where('status', 'esgotado');
    }

    public function scopeDescontinuadas(Builder $query): Builder
    {
        return $query->where('status', 'descontinuado');
    }

    public function scopePorCategoria(
        Builder $query,
        int $categoriaId
    ): Builder {
        return $query->where(
            'categorias_id_categorias',
            $categoriaId
        );
    }

    public function scopeDoAno(
        Builder $query,
        int $ano
    ): Builder {
        return $query->where(
            'ano_publicacao',
            $ano
        );
    }

    public function scopePorTipo(
        Builder $query,
        string $tipo
    ): Builder {
        return $query->where(
            'tipo_obra',
            $tipo
        );
    }

    public function scopeBuscar(
        Builder $query,
        string $termo
    ): Builder {
        return $query->where(function (Builder $subquery) use ($termo) {
            $subquery
                ->where('titulo', 'like', "%{$termo}%")
                ->orWhere('isbn', 'like', "%{$termo}%")
                ->orWhere('tipo_obra', 'like', "%{$termo}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos auxiliares
    |--------------------------------------------------------------------------
    */

    public function estaPublicada(): bool
    {
        return $this->status === 'publicado';
    }

    public function estaEmRascunho(): bool
    {
        return $this->status === 'rascunho';
    }

    public function estaEsgotada(): bool
    {
        return $this->status === 'esgotado';
    }

    public function estaDescontinuada(): bool
    {
        return $this->status === 'descontinuado';
    }

    public function podeReceberVendas(): bool
    {
        return in_array(
            $this->status,
            [
                'publicado',
                'esgotado',
            ],
            true
        );
    }

    public function possuiAutores(): bool
    {
        if ($this->relationLoaded('autores')) {
            return $this->autores->isNotEmpty();
        }

        return $this->autores()->exists();
    }

    public function quantidadeDeAutores(): int
    {
        if ($this->relationLoaded('autores')) {
            return $this->autores->count();
        }

        return $this->autores()->count();
    }

    public function percentualTotalDeParticipacao(): float
    {
        if ($this->relationLoaded('autores')) {
            return round(
                (float) $this->autores->sum(
                    'pivot.percentual_participacao'
                ),
                2
            );
        }

        return round(
            (float) $this->autores()
                ->sum('obras_autores.percentual_participacao'),
            2
        );
    }

    public function participacoesSaoValidas(): bool
    {
        return abs(
            $this->percentualTotalDeParticipacao() - 100
        ) < 0.01;
    }

    public function quantidadeVendidaTotal(): int
    {
        if ($this->relationLoaded('vendas')) {
            return (int) $this->vendas->sum('quantidade');
        }

        return (int) $this->vendas()->sum('quantidade');
    }

    public function valorLiquidoTotalDeVendas(): float
    {
        if ($this->relationLoaded('vendas')) {
            return (float) $this->vendas->sum('valor_liquido');
        }

        return (float) $this->vendas()->sum('valor_liquido');
    }

    public function valorTotalDeRoyalties(): float
    {
        if ($this->relationLoaded('royalties')) {
            return (float) $this->royalties->sum('valor_final');
        }

        return (float) $this->royalties()->sum('valor_final');
    }

    public function precoCapaFormatado(): string
    {
        return 'R$ ' . number_format(
            (float) $this->preco_capa,
            2,
            ',',
            '.'
        );
    }
}
