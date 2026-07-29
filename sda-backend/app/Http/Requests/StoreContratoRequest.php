<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContratoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'numero_contrato' => ['required', 'string', 'max:255', Rule::unique('contratos', 'numero_contrato')],
            'tipo_contrato' => 'required|string|max:255',
            'percentual_royalty' => 'required|string|max:255',
            'adiantamento' => 'required|string|max:255',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date',
            'status' => 'required|boolean',
            'obras_id_obras' => 'required|integer|exists:obras,id_obras',
            'documentos_id_documentos' => 'required|integer|exists:documentos,id_documentos',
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
