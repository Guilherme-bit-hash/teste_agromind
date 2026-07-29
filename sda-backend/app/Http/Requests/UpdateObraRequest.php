<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateObraRequest extends FormRequest
{
    /**
     * Define se o usuário está autorizado a realizar a requisição.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação para atualização de uma obra.
     */
    public function rules(): array
    {
        $obraId = $this->route('obra')
            ?? $this->route('apuraco')
            ?? $this->route('id');

        return [
            'titulo' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'isbn' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('obras', 'isbn')
                    ->ignore($obraId, 'id_obras'),
            ],

            'tipo_obra' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'edicao' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'ano_publicacao' => [
                'sometimes',
                'nullable',
                'integer',
                'between:1000,9999',
            ],

            'preco_capa' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
            ],

            'status' => [
                'sometimes',
                'required',
                Rule::in([
                    'rascunho',
                    'publicado',
                    'esgotado',
                    'descontinuado',
                ]),
            ],

            'categorias_id_categorias' => [
                'sometimes',
                'required',
                'integer',
                'exists:categorias,id_categorias',
            ],

            'autores' => [
                'sometimes',
                'required',
                'array',
                'min:1',
            ],

            'autores.*.id_autores' => [
                'required_with:autores',
                'integer',
                'distinct',
                'exists:autores,id_autores',
            ],

            'autores.*.percentual_participacao' => [
                'required_with:autores',
                'numeric',
                'min:0.01',
                'max:100',
            ],
        ];
    }

    /**
     * Validações adicionais.
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (!$this->has('autores')) {
                    return;
                }

                $autores = $this->input('autores', []);

                if (!is_array($autores) || empty($autores)) {
                    return;
                }

                $totalParticipacao = collect($autores)->sum(
                    fn (array $autor): float =>
                        (float) ($autor['percentual_participacao'] ?? 0)
                );

                if (abs($totalParticipacao - 100) > 0.01) {
                    $validator->errors()->add(
                        'autores',
                        'A soma dos percentuais de participação dos autores deve ser exatamente 100%.'
                    );
                }
            },
        ];
    }

    /**
     * Mensagens personalizadas.
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'O título da obra é obrigatório.',
            'titulo.string' => 'O título da obra deve ser um texto.',
            'titulo.max' => 'O título da obra não pode exceder 255 caracteres.',

            'isbn.required' => 'O ISBN é obrigatório.',
            'isbn.string' => 'O ISBN deve ser um texto.',
            'isbn.max' => 'O ISBN não pode exceder 255 caracteres.',
            'isbn.unique' => 'Já existe uma obra cadastrada com este ISBN.',

            'tipo_obra.required' => 'O tipo da obra é obrigatório.',
            'tipo_obra.string' => 'O tipo da obra deve ser um texto.',
            'tipo_obra.max' => 'O tipo da obra não pode exceder 255 caracteres.',

            'edicao.string' => 'A edição deve ser um texto.',
            'edicao.max' => 'A edição não pode exceder 255 caracteres.',

            'ano_publicacao.integer' => 'O ano de publicação deve ser um número inteiro.',
            'ano_publicacao.between' => 'O ano de publicação deve possuir quatro dígitos válidos.',

            'preco_capa.required' => 'O preço de capa é obrigatório.',
            'preco_capa.numeric' => 'O preço de capa deve ser numérico.',
            'preco_capa.min' => 'O preço de capa não pode ser negativo.',

            'status.required' => 'O status da obra é obrigatório.',
            'status.in' => 'O status informado é inválido.',

            'categorias_id_categorias.required' => 'A categoria da obra é obrigatória.',
            'categorias_id_categorias.integer' => 'A categoria informada é inválida.',
            'categorias_id_categorias.exists' => 'A categoria informada não foi encontrada.',

            'autores.required' => 'É necessário informar pelo menos um autor.',
            'autores.array' => 'Os autores devem ser enviados em formato de lista.',
            'autores.min' => 'É necessário informar pelo menos um autor.',

            'autores.*.id_autores.required_with' => 'O identificador do autor é obrigatório.',
            'autores.*.id_autores.integer' => 'O identificador do autor é inválido.',
            'autores.*.id_autores.distinct' => 'Um mesmo autor não pode ser informado mais de uma vez.',
            'autores.*.id_autores.exists' => 'Um dos autores informados não foi encontrado.',

            'autores.*.percentual_participacao.required_with' =>
                'O percentual de participação de cada autor é obrigatório.',

            'autores.*.percentual_participacao.numeric' =>
                'O percentual de participação deve ser numérico.',

            'autores.*.percentual_participacao.min' =>
                'O percentual de participação deve ser maior que zero.',

            'autores.*.percentual_participacao.max' =>
                'O percentual de participação não pode exceder 100%.',
        ];
    }

    /**
     * Nomes amigáveis dos campos.
     */
    public function attributes(): array
    {
        return [
            'titulo' => 'título',
            'isbn' => 'ISBN',
            'tipo_obra' => 'tipo da obra',
            'edicao' => 'edição',
            'ano_publicacao' => 'ano de publicação',
            'preco_capa' => 'preço de capa',
            'status' => 'status',
            'categorias_id_categorias' => 'categoria',
            'autores' => 'autores',
            'autores.*.id_autores' => 'autor',
            'autores.*.percentual_participacao' => 'percentual de participação',
        ];
    }
}