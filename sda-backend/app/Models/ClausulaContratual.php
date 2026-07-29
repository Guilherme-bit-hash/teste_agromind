<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClausulaContratual extends Model
{
    protected $table = 'clausulas_contratuais';

    protected $primaryKey = 'id_clausulas_contratuais';

    protected $fillable = [
        'titulo',
        'descricao',
        'contratos_id_contratos',
    ];
}
