<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLogSistemaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data_hora' => 'sometimes|required|date',
            'tabela_afetada' => 'sometimes|required|string|max:255',
            'acao' => 'sometimes|required|string|max:255',
            'usuarios_id_usuarios' => 'sometimes|required|integer|exists:usuarios,id_usuarios',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'string' => 'O campo :attribute deve ser uma string.',
            'email' => 'O campo :attribute deve ser um e-mail válido.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'numeric' => 'O campo :attribute deve ser numérico.',
            'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.',
            'date' => 'O campo :attribute deve ser uma data válida.',
            'exists' => 'O campo :attribute é inválido.',
            'unique' => 'O campo :attribute já está em uso.',
            'min' => 'O campo :attribute deve ter no mínimo :min caracteres.',
            'max' => 'O campo :attribute não pode exceder :max caracteres.',
        ];
    }
}
