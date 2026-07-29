<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAutorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'cpf_cnpj' => ['required', 'string', 'max:255', Rule::unique('autores', 'cpf_cnpj')],
            'email' => ['required', 'email', 'max:255', Rule::unique('autores', 'email')],
            'telefone' => 'nullable|string|max:255',
            'tipo_pessoa' => 'required|string|max:255',
            'logradouro' => 'nullable|string|max:255',
            'cidade' => 'nullable|string|max:255',
            'estado' => 'nullable|string|max:255',
            'banco' => 'nullable|string|max:255',
            'agencia' => 'nullable|string|max:255',
            'conta' => 'nullable|string|max:255',
            'pix' => ['nullable', 'string', 'max:255', Rule::unique('autores', 'pix')],
            'ativo' => 'required|boolean',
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
