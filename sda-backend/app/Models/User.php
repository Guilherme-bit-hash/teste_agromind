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
        'role',
        'password',
        'ativo',
        'ultimo_acesso',
        // 👉 NOVO — autor_id vincula o usuário ao seu registro de autor
        'autor_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'ativo'             => 'boolean',
        ];
    }

    /*
     * 👉 NOVO — relacionamento com o Model Autor.
     *    BelongsTo = "pertence a" (User pertence a um Autor).
     *    Permite usar $user->autor para acessar os dados do autor vinculado.
     *    Exemplo: $user->autor->nome, $user->autor->cpf_cnpj
     */
    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autor::class, 'autor_id', 'id_autores');
    }
}