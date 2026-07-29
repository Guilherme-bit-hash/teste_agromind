<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacao extends Model
{
    protected $table = 'notificacoes';

    protected $primaryKey = 'id_notificacoes';

    protected $fillable = [
        'titulo',
        'mensagem',
        'lida',
        'usuarios_id_usuarios',
    ];
}
