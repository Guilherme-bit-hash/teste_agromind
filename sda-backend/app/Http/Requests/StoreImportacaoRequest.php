<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreImportacaoRequest extends FormRequest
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
                'required',
                'string',
                'max:100',
            ],

            'arquivo' => [
                'nullable',
                'string',
                'max:255',
            ],

            'nome_arquivo' => [
                'nullable',
                'string',
                'max:255',
            ],

            'caminho_arquivo' => [
                'nullable',
                'string',
                'max:500',
            ],

            'competencia' => [
                'required',
                'string',
                'max:20',
            ],

            'protocolo' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('importacoes', 'protocolo'),
            ],

            'hash' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('importacoes', 'hash'),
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
                'nullable',
                'string',
            ],

            'caminho_relatorio_erros' => [
                'nullable',
                'string',
                'max:500',
            ],

            'processado_em' => [
                'nullable',
                'date',
            ],

            'usuarios_id_usuarios' => [
                'required',
                'integer',
                'exists:usuarios,id_usuarios',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.string' => 'O status deve ser um texto.',
            'status.max' => 'O status não pode exceder 30 caracteres.',
            'status.in' => 'O status informado é inválido.',

            'origem.required' => 'A origem da importação é obrigatória.',
            'origem.string' => 'A origem deve ser um texto.',
            'origem.max' => 'A origem não pode exceder 100 caracteres.',

            'arquivo.string' => 'O arquivo deve ser informado como texto.',
            'arquivo.max' => 'O arquivo não pode exceder 255 caracteres.',

            'nome_arquivo.string' => 'O nome do arquivo deve ser um texto.',
            'nome_arquivo.max' => 'O nome do arquivo não pode exceder 255 caracteres.',

            'caminho_arquivo.string' => 'O caminho do arquivo deve ser um texto.',
            'caminho_arquivo.max' => 'O caminho do arquivo não pode exceder 500 caracteres.',

            'competencia.required' => 'A competência é obrigatória.',
            'competencia.string' => 'A competência deve ser um texto.',
            'competencia.max' => 'A competência não pode exceder 20 caracteres.',

            'protocolo.string' => 'O protocolo deve ser um texto.',
            'protocolo.max' => 'O protocolo não pode exceder 255 caracteres.',
            'protocolo.unique' => 'Já existe uma importação com este protocolo.',

            'hash.string' => 'O hash deve ser um texto.',
            'hash.max' => 'O hash não pode exceder 255 caracteres.',
            'hash.unique' => 'Este arquivo já foi importado.',

            'total_registros.integer' => 'O total de registros deve ser um número inteiro.',
            'total_registros.min' => 'O total de registros não pode ser negativo.',

            'registros_validos.integer' => 'O total de registros válidos deve ser um número inteiro.',
            'registros_validos.min' => 'O total de registros válidos não pode ser negativo.',

            'registros_rejeitados.integer' => 'O total de registros rejeitados deve ser um número inteiro.',
            'registros_rejeitados.min' => 'O total de registros rejeitados não pode ser negativo.',

            'valor_total.numeric' => 'O valor total deve ser numérico.',
            'valor_total.min' => 'O valor total não pode ser negativo.',

            'mensagem_erro.string' => 'A mensagem de erro deve ser um texto.',

            'caminho_relatorio_erros.string' =>
                'O caminho do relatório de erros deve ser um texto.',

            'caminho_relatorio_erros.max' =>
                'O caminho do relatório de erros não pode exceder 500 caracteres.',

            'processado_em.date' => 'A data de processamento deve ser válida.',

            'usuarios_id_usuarios.required' => 'O usuário responsável é obrigatório.',
            'usuarios_id_usuarios.integer' => 'O usuário responsável é inválido.',
            'usuarios_id_usuarios.exists' => 'O usuário responsável não foi encontrado.',
        ];
    }
}