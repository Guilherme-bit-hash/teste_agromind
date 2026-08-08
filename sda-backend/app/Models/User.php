<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'ativo',
        'ultimo_acesso',
        'deve_trocar_senha',
        'senha_temporaria',
        'autor_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'senha_temporaria',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'ativo'             => 'boolean',
            'deve_trocar_senha' => 'boolean',
        ];
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autor::class, 'autor_id', 'id_autores');
    }
}