<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Importacao extends Model
{
    use HasFactory;

    protected $table = 'importacoes';

    protected $primaryKey = 'id_importacoes';

    protected $fillable = [
        'status',
        'origem',
        'arquivo',
        'nome_arquivo',
        'caminho_arquivo',
        'competencia',
        'protocolo',
        'hash',
        'total_registros',
        'registros_validos',
        'registros_rejeitados',
        'valor_total',
        'mensagem_erro',
        'caminho_relatorio_erros',
        'processado_em',
        'usuarios_id_usuarios',
    ];

    protected $casts = [
        'total_registros' => 'integer',
        'registros_validos' => 'integer',
        'registros_rejeitados' => 'integer',
        'valor_total' => 'decimal:2',
        'processado_em' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'pendente',
        'total_registros' => 0,
        'registros_validos' => 0,
        'registros_rejeitados' => 0,
        'valor_total' => 0,
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'usuarios_id_usuarios',
            'id'
        );
    }

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id', 'id');
    }

    public function vendas(): HasMany
    {
        return $this->hasMany(
            Venda::class,
            'importacoes_id_importacoes',
            'id_importacoes'
        );
    }

    public function estaPendente(): bool
    {
        return $this->status === 'pendente';
    }

    public function estaProcessando(): bool
    {
        return $this->status === 'processando';
    }

    public function estaConcluida(): bool
    {
        return $this->status === 'concluido';
    }

    public function possuiErro(): bool
    {
        return $this->status === 'erro';
    }

    public function foiCancelada(): bool
    {
        return $this->status === 'cancelado';
    }

    public function podeSerReprocessada(): bool
    {
        return in_array(
            $this->status,
            [
                'erro',
                'cancelado',
            ],
            true
        );
    }

    public function possuiRegistrosRejeitados(): bool
    {
        return $this->registros_rejeitados > 0;
    }

    public function percentualAproveitamento(): float
    {
        if ($this->total_registros <= 0) {
            return 0;
        }

        return round(
            ($this->registros_validos / $this->total_registros) * 100,
            2
        );
    }
}