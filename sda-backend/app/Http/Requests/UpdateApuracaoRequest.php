<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApuracaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $apuracaoId = $this->route('apuracao');

        return [
            'status' => [
                'sometimes',
                'boolean',
            ],

            'etapa' => [
                'sometimes',
                'string',
                Rule::in([
                    'verificacao',
                    'calculo',
                    'documentos',
                    'financeiro',
                    'concluida',
                ]),
            ],

            'situacao' => [
                'sometimes',
                'string',
                Rule::in([
                    'em_andamento',
                    'concluida',
                    'cancelada',
                    'erro',
                ]),
            ],

            'data_processamento' => [
                'sometimes',
                'nullable',
                'date',
            ],

            'periodo_inicio' => [
                'sometimes',
                'date',
            ],

            'periodo_fim' => [
                'sometimes',
                'date',
                'after_or_equal:periodo_inicio',
            ],

            'trimestre' => [
                'sometimes',
                'integer',
                'between:1,4',
                Rule::unique('apuracoes', 'trimestre')
                    ->where(
                        fn ($query) => $query->where(
                            'ano',
                            $this->input('ano')
                        )
                    )
                    ->ignore($apuracaoId, 'id_apuracoes'),
            ],

            'ano' => [
                'sometimes',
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

            'calculado_em' => [
                'sometimes',
                'nullable',
                'date',
            ],

            'documentos_gerados_em' => [
                'sometimes',
                'nullable',
                'date',
            ],

            'enviado_financeiro_em' => [
                'sometimes',
                'nullable',
                'date',
            ],

            'concluido_em' => [
                'sometimes',
                'nullable',
                'date',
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
            'status.boolean' =>
                'O status deve ser verdadeiro ou falso.',

            'etapa.in' =>
                'A etapa informada é inválida.',

            'situacao.in' =>
                'A situação informada é inválida.',

            'data_processamento.date' =>
                'A data de processamento deve ser válida.',

            'periodo_inicio.date' =>
                'A data inicial do período deve ser válida.',

            'periodo_fim.date' =>
                'A data final do período deve ser válida.',

            'periodo_fim.after_or_equal' =>
                'A data final não pode ser anterior à data inicial.',

            'trimestre.integer' =>
                'O trimestre deve ser um número inteiro.',

            'trimestre.between' =>
                'O trimestre deve estar entre 1 e 4.',

            'trimestre.unique' =>
                'Já existe uma apuração cadastrada para este trimestre e ano.',

            'ano.integer' =>
                'O ano deve ser um número inteiro.',

            'ano.between' =>
                'O ano informado é inválido.',

            'total_importacoes.integer' =>
                'O total de importações deve ser um número inteiro.',

            'total_vendas.integer' =>
                'O total de vendas deve ser um número inteiro.',

            'total_autores.integer' =>
                'O total de autores deve ser um número inteiro.',

            'total_documentos.integer' =>
                'O total de documentos deve ser um número inteiro.',

            'valor_bruto.numeric' =>
                'O valor bruto deve ser numérico.',

            'valor_royalties.numeric' =>
                'O valor de royalties deve ser numérico.',

            'calculado_em.date' =>
                'A data do cálculo deve ser válida.',

            'documentos_gerados_em.date' =>
                'A data de geração dos documentos deve ser válida.',

            'enviado_financeiro_em.date' =>
                'A data de envio ao financeiro deve ser válida.',

            'concluido_em.date' =>
                'A data de conclusão deve ser válida.',

            'observacoes.string' =>
                'As observações devem ser um texto.',

            'observacoes.max' =>
                'As observações não podem ultrapassar 5000 caracteres.',

            'usuarios_id_usuarios.integer' =>
                'O usuário informado é inválido.',

            'usuarios_id_usuarios.exists' =>
                'O usuário informado não existe.',

            '*.min' =>
                'Os valores numéricos não podem ser negativos.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('status')) {
            $this->merge([
                'status' => $this->boolean('status'),
            ]);
        }
    }
}