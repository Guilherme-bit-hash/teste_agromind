<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Cria um novo usuário e já devolve um token.
     */
public function register(Request $request)
{
    $dados = $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'role'     => 'nullable|in:admin,analista,autor',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::create([
        'name'     => $dados['name'],
        'email'    => $dados['email'],
        'role'     => $dados['role'] ?? 'autor',
        'password' => Hash::make($dados['password']),
    ]);

    $token = $user->createToken('sda')->plainTextToken;

    return response()->json([
        'user'  => $user,
        'token' => $token,
    ], 201);
}
    /**
     * Valida email e senha e devolve um token.
     */
    public function login(Request $request)
    {
        $dados = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $dados['email'])->first();

        if (! $user || ! Hash::check($dados['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        $token = $user->createToken('sda')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ]);
    }

    /**
     * Apaga o token usado na requisição atual.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['mensagem' => 'Logout realizado.']);
    }

    /**
     * Devolve o usuário dono do token enviado.
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}