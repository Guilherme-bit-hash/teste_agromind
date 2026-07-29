<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApuracaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', 'boolean'],

            'etapa' => [
                'sometimes',
                'string',
                'in:verificacao,calculo,documentos,financeiro,concluida',
            ],

            'situacao' => [
                'sometimes',
                'string',
                'in:em_andamento,concluida,cancelada,erro',
            ],

            'data_processamento' => [
                'sometimes',
                'nullable',
                'date',
            ],

            'periodo_inicio' => [
                'required',
                'date',
            ],

            'periodo_fim' => [
                'required',
                'date',
                'after_or_equal:periodo_inicio',
            ],

            'trimestre' => [
                'required',
                'integer',
                'between:1,4',
            ],

            'ano' => [
                'required',
                'integer',
                'between:2000,2100',
            ],

            'total_importacoes' => [
                'sometimes',
                'integer',
                'min:0',
            ],

            'total_vendas' => [
                'sometimes',
                'integer',
                'min:0',
            ],

            'total_autores' => [
                'sometimes',
                'integer',
                'min:0',
            ],

            'total_documentos' => [
                'sometimes',
                'integer',
                'min:0',
            ],

            'valor_bruto' => [
                'sometimes',
                'numeric',
                'min:0',
            ],

            'valor_royalties' => [
                'sometimes',
                'numeric',
                'min:0',
            ],

            'observacoes' => [
                'sometimes',
                'nullable',
                'string',
                'max:5000',
            ],

            'usuarios_id_usuarios' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:usuarios,id_usuarios',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'periodo_inicio.required' =>
                'A data inicial do período é obrigatória.',

            'periodo_inicio.date' =>
                'A data inicial do período deve ser válida.',

            'periodo_fim.required' =>
                'A data final do período é obrigatória.',

            'periodo_fim.date' =>
                'A data final do período deve ser válida.',

            'periodo_fim.after_or_equal' =>
                'A data final não pode ser anterior à data inicial.',

            'trimestre.required' =>
                'O trimestre é obrigatório.',

            'trimestre.integer' =>
                'O trimestre deve ser um número inteiro.',

            'trimestre.between' =>
                'O trimestre deve estar entre 1 e 4.',

            'ano.required' =>
                'O ano é obrigatório.',

            'ano.integer' =>
                'O ano deve ser um número inteiro.',

            'ano.between' =>
                'O ano informado é inválido.',

            'etapa.in' =>
                'A etapa informada é inválida.',

            'situacao.in' =>
                'A situação informada é inválida.',

            'usuarios_id_usuarios.exists' =>
                'O usuário informado não existe.',

            'integer' =>
                'O campo :attribute deve ser um número inteiro.',

            'numeric' =>
                'O campo :attribute deve ser numérico.',

            'boolean' =>
                'O campo :attribute deve ser verdadeiro ou falso.',

            'date' =>
                'O campo :attribute deve ser uma data válida.',

            'min' =>
                'O campo :attribute deve ser maior ou igual a :min.',

            'max' =>
                'O campo :attribute não pode exceder :max caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->has('status')
                ? $this->boolean('status')
                : false,

            'etapa' => $this->input(
                'etapa',
                'verificacao'
            ),

            'situacao' => $this->input(
                'situacao',
                'em_andamento'
            ),

            'data_processamento' => $this->input(
                'data_processamento',
                now()->toDateString()
            ),
        ]);
    }
}