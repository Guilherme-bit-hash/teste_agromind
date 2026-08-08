<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        // Se for requisição de API (espera JSON), retorna null
        // Isso faz o Laravel retornar 401 em vez de redirecionar
        return $request->expectsJson() ? null : null;
    }
}