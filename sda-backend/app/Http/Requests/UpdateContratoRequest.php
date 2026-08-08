<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContratoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $contratoId = $this->route('contrato');

        return [
            'numero_contrato' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('contratos', 'numero_contrato')
                    ->ignore($contratoId, 'id_contratos'),
            ],
            'tipo_contrato' => 'sometimes|required|string|max:255',
            'percentual_royalty' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'adiantamento' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
            ],
            'data_inicio' => [
                'sometimes',
                'required',
                'date_format:Y-m-d',
            ],
            'data_fim' => [
                'sometimes',
                'required',
                'date_format:Y-m-d',
                'after_or_equal:data_inicio',
            ],
            'status' => 'sometimes|required|boolean',
            'obras_id_obras' => 'sometimes|required|integer|exists:obras,id_obras',
            'documentos_id_documentos' => 'sometimes|required|integer|exists:documentos,id_documentos',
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
            'data_inicio.date_format' =>
            'A data de início deve estar no formato válido.',

            'data_fim.date_format' =>
            'A data de encerramento deve estar no formato válido.',

            'data_fim.after_or_equal' =>
            'A data de encerramento não pode ser anterior à data de início.',
        ];
    }
}
