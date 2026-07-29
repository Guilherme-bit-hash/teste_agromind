<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaldoRetido extends Model
{
    protected $table = 'saldos_retidos';

    protected $primaryKey = 'id_saldos_retidos';

    protected $fillable = [
        'valor',
        'status',
        'motivo',
        'data_retencao',
        'autores_id_autores',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'status' => 'boolean',
        'data_retencao' => 'date',
    ];

    public function autor(): BelongsTo
    {
        return $this->belongsTo(
            Autor::class,
            'autores_id_autores',
            'id_autores'
        );
    }
}