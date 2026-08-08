<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAutorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $autorId = $this->route('autore');

        return [
            'nome' => 'sometimes|required|string|max:255',
            'cpf_cnpj' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('autores', 'cpf_cnpj')->ignore($autorId, 'id_autores')],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('autores', 'email')->ignore($autorId, 'id_autores')],
            'telefone' => 'sometimes|nullable|string|max:255',
            'tipo_pessoa' => 'sometimes|required|string|max:255',
            'logradouro' => 'sometimes|nullable|string|max:255',
            'cidade' => 'sometimes|nullable|string|max:255',
            'estado' => 'sometimes|nullable|string|max:255',
            'banco' => 'sometimes|nullable|string|max:255',
            'agencia' => 'sometimes|nullable|string|max:255',
            'conta' => 'sometimes|nullable|string|max:255',
            'pix' => ['sometimes', 'nullable', 'string', 'max:255', Rule::unique('autores', 'pix')->ignore($autorId, 'id_autores')],
            'ativo' => 'sometimes|required|boolean',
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
