<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Royalty extends Model
{
    use HasFactory;

    protected $table = 'royalties';

    protected $primaryKey = 'id_royalties';

    protected $fillable = [
        'apuracoes_id_apuracoes',
        'valor_bruto',
        'percentual',
        'impostos',
        'valor_calculado',
        'valor_final',
        'valor_retido',
        'status_pagamento',
        'status_retencao',
        'data_liberacao_obrigatoria',
        'motivo_retencao',
        'autores_id_autores',
        'obras_id_obras',
        'quantidade_vendida',
        'valor_liquido_vendas',
        'competencia',
        'memoria_calculo',
    ];

    protected $casts = [
        'valor_bruto' => 'decimal:2',
        'percentual' => 'decimal:2',
        'impostos' => 'decimal:2',
        'valor_calculado' => 'decimal:2',
        'valor_final' => 'decimal:2',
        'valor_retido' => 'decimal:2',
        'valor_liquido_vendas' => 'decimal:2',
        'quantidade_vendida' => 'integer',
        'status_pagamento' => 'boolean',
        'data_liberacao_obrigatoria' => 'datetime',
        'memoria_calculo' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function apuracao(): BelongsTo
    {
        return $this->belongsTo(
            Apuracao::class,
            'apuracoes_id_apuracoes',
            'id_apuracoes'
        );
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(
            Autor::class,
            'autores_id_autores',
            'id_autores'
        );
    }

    public function obra(): BelongsTo
    {
        return $this->belongsTo(
            Obra::class,
            'obras_id_obras',
            'id_obras'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePagos(Builder $query): Builder
    {
        return $query->where('status_pagamento', true);
    }

    public function scopePendentes(Builder $query): Builder
    {
        return $query->where('status_pagamento', false);
    }

    public function scopePorAutor(
        Builder $query,
        int $autorId
    ): Builder {
        return $query->where(
            'autores_id_autores',
            $autorId
        );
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

    public function scopePorApuracao(
        Builder $query,
        int $apuracaoId
    ): Builder {
        return $query->where(
            'apuracoes_id_apuracoes',
            $apuracaoId
        );
    }

    public function scopePorCompetencia(
        Builder $query,
        string $competencia
    ): Builder {
        return $query->where(
            'competencia',
            $competencia
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos auxiliares
    |--------------------------------------------------------------------------
    */

    public function estaPago(): bool
    {
        return $this->status_pagamento === true;
    }

    public function estaPendente(): bool
    {
        return $this->status_pagamento === false;
    }

    public function marcarComoPago(): bool
    {
        return $this->update([
            'status_pagamento' => true,
        ]);
    }

    public function marcarComoPendente(): bool
    {
        return $this->update([
            'status_pagamento' => false,
        ]);
    }

    public function possuiObra(): bool
    {
        return $this->obras_id_obras !== null;
    }

    public function possuiApuracao(): bool
    {
        return $this->apuracoes_id_apuracoes !== null;
    }

    public function calcularValorFinal(): float
    {
        $valorCalculado = (float) $this->valor_calculado;
        $impostos = (float) $this->impostos;

        return round(
            max($valorCalculado - $impostos, 0),
            2
        );
    }

    public function percentualFormatado(): string
    {
        return number_format(
            (float) $this->percentual,
            2,
            ',',
            '.'
        ) . '%';
    }

    public function valorFinalFormatado(): string
    {
        return 'R$ ' . number_format(
            (float) $this->valor_final,
            2,
            ',',
            '.'
        );
    }

    public function estaRetido(): bool
    {
        return $this->status_retencao === 'retido';
    }

    public function foiLiberado(): bool
    {
        return $this->status_retencao === 'liberado';
    }

    public function obterValorLiquido(): float
    {
        return (float) $this->valor_final - (float) $this->valor_retido;
    }
}
