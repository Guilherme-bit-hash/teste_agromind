<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $primaryKey = 'id_categorias';

    protected $fillable = [
        'nome',
        'descricao',
    ];

    protected static function booted()
    {
        static::addGlobalScope('ordenacao', function ($builder) {
            $builder->orderBy('nome', 'desc');
        });
    }
}
