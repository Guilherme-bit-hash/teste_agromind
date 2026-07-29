<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Autor extends Model
{
    use HasFactory;

    protected $table = 'autores';

    protected $primaryKey = 'id_autores';

    protected $fillable = [
        'nome',
        'cpf_cnpj',
        'email',
        'telefone',
        'tipo_pessoa',
        'logradouro',
        'cidade',
        'estado',
        'banco',
        'agencia',
        'conta',
        'pix',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relacionamentos
    |--------------------------------------------------------------------------
    */

    public function obras(): BelongsToMany
    {
        return $this->belongsToMany(
            Obra::class,
            'obras_autores',
            'autores_id_autores',
            'obras_id_obras',
            'id_autores',
            'id_obras'
        )
        ->withPivot([
            'id_obras_autores',
            'percentual_participacao',
        ])
        ->withTimestamps();
    }

    public function royalties(): HasMany
    {
        return $this->hasMany(
            Royalty::class,
            'autores_id_autores',
            'id_autores'
        );
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(
            Pagamento::class,
            'autores_id_autores',
            'id_autores'
        );
    }

    public function saldosRetidos(): HasMany
    {
        return $this->hasMany(
            SaldoRetido::class,
            'autores_id_autores',
            'id_autores'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true);
    }

    public function scopeInativos(Builder $query): Builder
    {
        return $query->where('ativo', false);
    }

    public function scopePessoaFisica(Builder $query): Builder
    {
        return $query->where('tipo_pessoa', 'F');
    }

    public function scopePessoaJuridica(Builder $query): Builder
    {
        return $query->where('tipo_pessoa', 'J');
    }

    public function scopeBuscar(
        Builder $query,
        string $texto
    ): Builder {
        return $query->where(function (Builder $q) use ($texto) {
            $q->where('nome', 'like', "%{$texto}%")
              ->orWhere('cpf_cnpj', 'like', "%{$texto}%")
              ->orWhere('email', 'like', "%{$texto}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos auxiliares
    |--------------------------------------------------------------------------
    */

    public function estaAtivo(): bool
    {
        return $this->ativo;
    }

    public function possuiPix(): bool
    {
        return !empty($this->pix);
    }

    public function quantidadeDeObras(): int
    {
        if ($this->relationLoaded('obras')) {
            return $this->obras->count();
        }

        return $this->obras()->count();
    }

    public function quantidadeDeRoyalties(): int
    {
        if ($this->relationLoaded('royalties')) {
            return $this->royalties->count();
        }

        return $this->royalties()->count();
    }

    public function valorTotalDeRoyalties(): float
    {
        if ($this->relationLoaded('royalties')) {
            return (float) $this->royalties->sum('valor_final');
        }

        return (float) $this->royalties()->sum('valor_final');
    }

    public function percentualMedioNasObras(): float
    {
        if (!$this->obras()->exists()) {
            return 0;
        }

        return round(
            (float) $this->obras()
                ->avg('obras_autores.percentual_participacao'),
            2
        );
    }

    public function nomeFormatado(): string
    {
        return mb_convert_case(
            $this->nome,
            MB_CASE_TITLE,
            'UTF-8'
        );
    }
}