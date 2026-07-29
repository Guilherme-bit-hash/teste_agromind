<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data_venda' => 'sometimes|required|date',
            'quantidade' => 'sometimes|required|integer',
            'valor_bruto' => 'sometimes|required|numeric',
            'descontos' => 'sometimes|required|numeric',
            'valor_liquido' => 'sometimes|required|numeric',
            'total_registrados' => 'sometimes|required|integer',
            'obras_id_obras' => 'sometimes|required|integer|exists:obras,id_obras',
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
