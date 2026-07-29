<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    protected $table = 'documentos';

    protected $primaryKey = 'id_documentos';

    protected $fillable = [
        'tipo_documento',
        'arquivo',
        'nome_arquivo',
        'mime_type',
        'tamanho',
        'status',
        'data_geracao',
        'autores_id_autores',
        'usuarios_id_usuarios',
        'apuracoes_id_apuracoes',
        'royalties_id_royalties',
    ];

    protected $casts = [
        'data_geracao' => 'datetime',
        'tamanho' => 'integer',
    ];

    public function autor(): BelongsTo
    {
        return $this->belongsTo(
            Autor::class,
            'autores_id_autores',
            'id_autores'
        );
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'usuarios_id_usuarios',
            'id_usuarios'
        );
    }

    public function apuracao(): BelongsTo
    {
        return $this->belongsTo(
            Apuracao::class,
            'apuracoes_id_apuracoes',
            'id_apuracoes'
        );
    }

    public function royalty(): BelongsTo
    {
        return $this->belongsTo(
            Royalty::class,
            'royalties_id_royalties',
            'id_royalties'
        );
    }
}