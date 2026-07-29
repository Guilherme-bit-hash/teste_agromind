<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuarios';

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'ativo',
        'ultimo_acesso',
    ];
}
