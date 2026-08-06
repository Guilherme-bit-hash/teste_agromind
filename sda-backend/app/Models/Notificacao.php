<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacao extends Model
{
    protected $table = 'notificacoes';

    protected $primaryKey = 'id_notificacoes';

    protected $fillable = [
        'titulo',
        'mensagem',
        'lida',
        'users_id',
    ];

    protected $casts = [
        'lida' => 'boolean',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'users_id',
            'id',
        );
    }
}