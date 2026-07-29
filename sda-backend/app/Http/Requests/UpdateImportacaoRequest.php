<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateImportacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'sometimes',
                'string',
                'max:30',
                Rule::in([
                    'pendente',
                    'processando',
                    'concluido',
                    'erro',
                    'cancelado',
                ]),
            ],

            'origem' => [
                'sometimes',
                'string',
                'max:100',
            ],

            'arquivo' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'nome_arquivo' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'caminho_arquivo' => [
                'sometimes',
                'nullable',
                'string',
                'max:500',
            ],

            'competencia' => [
                'sometimes',
                'string',
                'max:20',
            ],

            'protocolo' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                Rule::unique('importacoes', 'protocolo')
                    ->ignore($this->route('importacao'), 'id_importacoes'),
            ],

            'hash' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                Rule::unique('importacoes', 'hash')
                    ->ignore($this->route('importacao'), 'id_importacoes'),
            ],

            'total_registros' => [
                'sometimes',
                'integer',
                'min:0',
            ],

            'registros_validos' => [
                'sometimes',
                'integer',
                'min:0',
            ],

            'registros_rejeitados' => [
                'sometimes',
                'integer',
                'min:0',
            ],

            'valor_total' => [
                'sometimes',
                'numeric',
                'min:0',
            ],

            'mensagem_erro' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'caminho_relatorio_erros' => [
                'sometimes',
                'nullable',
                'string',
                'max:500',
            ],

            'processado_em' => [
                'sometimes',
                'nullable',
                'date',
            ],

            'usuarios_id_usuarios' => [
                'sometimes',
                'integer',
                'exists:usuarios,id_usuarios',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'O status informado é inválido.',
            'usuarios_id_usuarios.exists' => 'O usuário informado não foi encontrado.',
            'protocolo.unique' => 'Já existe uma importação com este protocolo.',
            'hash.unique' => 'Este arquivo já foi importado anteriormente.',
        ];
    }
}