<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogSistema extends Model
{
    protected $table = 'logs_sistema';

    protected $primaryKey = 'id_logs_sistema'; 

    protected $fillable = [
        'data_hora',
        'tabela_afetada',
        'acao',
        'ip',
        'usuarios_id_usuarios',    
    ];
}
