<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaldoRetido extends Model
{
    use HasFactory;

    protected $table = 'saldos_retidos';

    protected $primaryKey = 'id_saldos_retidos';

    protected $fillable = [
        'autores_id_autores',
        'obras_id_obras',
        'saldo_retido',
        'ano_retencao',
        'trimestre_retencao',
        'data_liberacao_obrigatoria',
        'status',
        'historico_movimentacoes',
    ];

    protected $casts = [
        'saldo_retido' => 'decimal:2',
        'data_liberacao_obrigatoria' => 'datetime',
        'historico_movimentacoes' => 'array',
    ];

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

    public function estaRetido(): bool
    {
        return $this->status === 'retido';
    }

    public function foiLiberado(): bool
    {
        return $this->status === 'liberado';
    }

    public function adicionarMovimentacao(string $descricao, float $valor): void
    {
        $movimentacoes = $this->historico_movimentacoes ?? [];

        $movimentacoes[] = [
            'data' => now()->toDateTimeString(),
            'descricao' => $descricao,
            'valor' => $valor,
            'saldo_anterior' => (float) $this->saldo_retido,
        ];

        $this->update([
            'historico_movimentacoes' => $movimentacoes,
        ]);
    }
}
