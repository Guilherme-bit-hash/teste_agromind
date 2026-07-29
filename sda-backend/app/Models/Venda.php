<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Venda extends Model
{
    use HasFactory;

    protected $table = 'vendas';

    protected $primaryKey = 'id_vendas';

    protected $fillable = [
        'importacoes_id_importacoes',
        'origem',
        'competencia',
        'data_venda',
        'quantidade',
        'valor_bruto',
        'descontos',
        'valor_liquido',
        'total_registrados',
        'obras_id_obras',
        'canal_venda_id_canal_venda',
    ];

    protected $casts = [
        'data_venda' => 'date:Y-m-d',
        'quantidade' => 'integer',
        'total_registrados' => 'integer',
        'valor_bruto' => 'decimal:2',
        'descontos' => 'decimal:2',
        'valor_liquido' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function obra(): BelongsTo
    {
        return $this->belongsTo(
            Obra::class,
            'obras_id_obras',
            'id_obras'
        );
    }

    public function canalVenda(): BelongsTo
    {
        return $this->belongsTo(
            CanalVenda::class,
            'canal_venda_id_canal_venda',
            'id_canal_venda'
        );
    }

    public function importacao(): BelongsTo
    {
        return $this->belongsTo(
            Importacao::class,
            'importacoes_id_importacoes',
            'id_importacoes'
        );
    }

    public function apuracoes(): BelongsToMany
    {
        return $this->belongsToMany(
            Apuracao::class,
            'apuracoes_vendas',
            'vendas_id_vendas',
            'apuracoes_id_apuracoes',
            'id_vendas',
            'id_apuracoes'
        )
            ->withPivot([
                'id_apuracoes_vendas',
                'royalties_id_royalties',
            ])
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePorCompetencia(
        Builder $query,
        string $competencia
    ): Builder {
        return $query->where('competencia', $competencia);
    }

    public function scopePorOrigem(
        Builder $query,
        string $origem
    ): Builder {
        return $query->where('origem', $origem);
    }

    public function scopePorObra(
        Builder $query,
        int $obraId
    ): Builder {
        return $query->where(
            'obras_id_obras',
            $obraId
        );
    }

    public function scopePorCanal(
        Builder $query,
        int $canalVendaId
    ): Builder {
        return $query->where(
            'canal_venda_id_canal_venda',
            $canalVendaId
        );
    }

    public function scopePorImportacao(
        Builder $query,
        int $importacaoId
    ): Builder {
        return $query->where(
            'importacoes_id_importacoes',
            $importacaoId
        );
    }

    public function scopeDoPeriodo(
        Builder $query,
        string $inicio,
        string $fim
    ): Builder {
        return $query
            ->whereDate('data_venda', '>=', $inicio)
            ->whereDate('data_venda', '<=', $fim);
    }

    public function scopeNaoApuradas(
        Builder $query
    ): Builder {
        return $query->whereDoesntHave('apuracoes');
    }

    public function scopeApuradas(
        Builder $query
    ): Builder {
        return $query->whereHas('apuracoes');
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos auxiliares
    |--------------------------------------------------------------------------
    */

    public function foiApurada(): bool
    {
        if ($this->relationLoaded('apuracoes')) {
            return $this->apuracoes->isNotEmpty();
        }

        return $this->apuracoes()->exists();
    }

    public function possuiCanalVenda(): bool
    {
        return $this->canal_venda_id_canal_venda !== null;
    }

    public function possuiImportacao(): bool
    {
        return $this->importacoes_id_importacoes !== null;
    }

    public function valorUnitarioBruto(): float
    {
        if ($this->quantidade <= 0) {
            return 0.0;
        }

        return round(
            (float) $this->valor_bruto / $this->quantidade,
            2
        );
    }

    public function valorUnitarioLiquido(): float
    {
        if ($this->quantidade <= 0) {
            return 0.0;
        }

        return round(
            (float) $this->valor_liquido / $this->quantidade,
            2
        );
    }

    public function percentualDeDesconto(): float
    {
        $valorBruto = (float) $this->valor_bruto;

        if ($valorBruto <= 0) {
            return 0.0;
        }

        return round(
            ((float) $this->descontos / $valorBruto) * 100,
            2
        );
    }

    public function valorBrutoFormatado(): string
    {
        return 'R$ ' . number_format(
            (float) $this->valor_bruto,
            2,
            ',',
            '.'
        );
    }

    public function valorLiquidoFormatado(): string
    {
        return 'R$ ' . number_format(
            (float) $this->valor_liquido,
            2,
            ',',
            '.'
        );
    }
}