<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apuracao extends Model
{
    use HasFactory;

    protected $table = 'apuracoes';

    protected $primaryKey = 'id_apuracoes';

    protected $fillable = [
        'status',
        'etapa',
        'situacao',

        'total_importacoes',
        'total_vendas',
        'total_autores',
        'total_documentos',

        'valor_bruto',
        'valor_royalties',

        'calculado_em',
        'documentos_gerados_em',
        'enviado_financeiro_em',
        'concluido_em',

        'observacoes',

        'data_processamento',
        'periodo_inicio',
        'periodo_fim',

        'trimestre',
        'ano',

        'usuarios_id_usuarios',
    ];

    protected $casts = [
        'status' => 'boolean',

        'total_importacoes' => 'integer',
        'total_vendas' => 'integer',
        'total_autores' => 'integer',
        'total_documentos' => 'integer',

        'valor_bruto' => 'decimal:2',
        'valor_royalties' => 'decimal:2',

        'data_processamento' => 'date:Y-m-d',
        'periodo_inicio' => 'date:Y-m-d',
        'periodo_fim' => 'date:Y-m-d',

        'calculado_em' => 'datetime',
        'documentos_gerados_em' => 'datetime',
        'enviado_financeiro_em' => 'datetime',
        'concluido_em' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'usuarios_id_usuarios',
            'id_usuarios'
        );
    }

    public function royalties(): HasMany
    {
        return $this->hasMany(
            Royalty::class,
            'apuracoes_id_apuracoes',
            'id_apuracoes'
        );
    }

    public function vendas(): BelongsToMany
    {
        return $this->belongsToMany(
            Venda::class,
            'apuracoes_vendas',
            'apuracoes_id_apuracoes',
            'vendas_id_vendas',
            'id_apuracoes',
            'id_vendas'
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

    public function scopePorSituacao(
        Builder $query,
        ?string $situacao
    ): Builder {
        if (!$situacao) {
            return $query;
        }

        return $query->where('situacao', $situacao);
    }

    public function scopePorEtapa(
        Builder $query,
        ?string $etapa
    ): Builder {
        if (!$etapa) {
            return $query;
        }

        return $query->where('etapa', $etapa);
    }

    public function scopeDoAno(
        Builder $query,
        int $ano
    ): Builder {
        return $query->where('ano', $ano);
    }

    public function scopeDoTrimestre(
        Builder $query,
        int $trimestre
    ): Builder {
        return $query->where('trimestre', $trimestre);
    }

    public function scopeDoPeriodo(
        Builder $query,
        string $inicio,
        string $fim
    ): Builder {
        return $query
            ->whereDate('periodo_inicio', '>=', $inicio)
            ->whereDate('periodo_fim', '<=', $fim);
    }

    public function scopeEmAndamento(Builder $query): Builder
    {
        return $query->where('situacao', 'em_andamento');
    }

    public function scopeConcluidas(Builder $query): Builder
    {
        return $query->where('situacao', 'concluida');
    }

    public function scopeCanceladas(Builder $query): Builder
    {
        return $query->where('situacao', 'cancelada');
    }

    public function scopeComFalha(Builder $query): Builder
    {
        return $query->where('situacao', 'falha');
    }

    public function scopeFechadas(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function scopeAbertas(Builder $query): Builder
    {
        return $query->where('status', false);
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos auxiliares
    |--------------------------------------------------------------------------
    */

    public function estaPendente(): bool
    {
        return !$this->status
            && in_array(
                $this->situacao,
                ['pendente', 'em_andamento'],
                true
            );
    }

    public function estaEmAndamento(): bool
    {
        return $this->situacao === 'em_andamento';
    }

    public function estaConcluida(): bool
    {
        return $this->status === true
            || $this->situacao === 'concluida';
    }

    public function estaCancelada(): bool
    {
        return $this->situacao === 'cancelada';
    }

    public function possuiFalha(): bool
    {
        return $this->situacao === 'falha';
    }

    public function estaFechada(): bool
    {
        return $this->status === true;
    }

    public function podeSerProcessada(): bool
    {
        return !$this->estaConcluida()
            && !$this->estaCancelada()
            && in_array(
                $this->situacao,
                ['pendente', 'em_andamento', 'falha'],
                true
            );
    }

    public function possuiPeriodoValido(): bool
    {
        if (!$this->periodo_inicio || !$this->periodo_fim) {
            return false;
        }

        return $this->periodo_inicio
            ->lessThanOrEqualTo($this->periodo_fim);
    }

    public function quantidadeDeVendas(): int
    {
        if ($this->relationLoaded('vendas')) {
            return $this->vendas->count();
        }

        return $this->vendas()->count();
    }

    public function valorTotalDeRoyalties(): float
    {
        if ($this->relationLoaded('royalties')) {
            return (float) $this->royalties->sum('valor_final');
        }

        return (float) $this->royalties()->sum('valor_final');
    }

    public function codigo(): string
    {
        if (!$this->ano || !$this->trimestre) {
            return sprintf(
                'AP-%s',
                str_pad(
                    (string) $this->id_apuracoes,
                    4,
                    '0',
                    STR_PAD_LEFT
                )
            );
        }

        return sprintf(
            'AP-%dT%d',
            $this->ano,
            $this->trimestre
        );
    }

    public function nomeDoCiclo(): string
    {
        if (!$this->ano || !$this->trimestre) {
            return 'Apuração sem ciclo definido';
        }

        return sprintf(
            '%dº Trimestre %d',
            $this->trimestre,
            $this->ano
        );
    }
    public function documentos(): HasMany
    {
        return $this->hasMany(
            Documento::class,
            'apuracoes_id_apuracoes',
            'id_apuracoes'
        );
    }
}
