<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contrato extends Model
{
    protected $table = 'contratos';

    protected $primaryKey = 'id_contratos';

    protected $fillable = [
        'numero_contrato',
        'tipo_contrato',
        'percentual_royalty',
        'adiantamento',
        'data_inicio',
        'data_fim',
        'status',
        'obras_id_obras',
        'documentos_id_documentos',
    ];

    protected $casts = [
        'status' => 'boolean',
        'percentual_royalty' => 'decimal:2',
        'adiantamento' => 'decimal:2',
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function obra(): BelongsTo
    {
        return $this->belongsTo(
            Obra::class,
            'obras_id_obras',
            'id_obras'
        );
    }

    public function documento(): BelongsTo
    {
        return $this->belongsTo(
            Documento::class,
            'documentos_id_documentos',
            'id_documentos'
        );
    }
}