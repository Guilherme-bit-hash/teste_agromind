<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CanalVenda extends Model
{
    use HasFactory;

    protected $table = 'canal_venda';

    protected $primaryKey = 'id_canal_venda';

    protected $fillable = [
        'nome',
        'tipo',
        'vendas_id_vendas',
    ];
}
