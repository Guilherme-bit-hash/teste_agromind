<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'mensagem' => [
                'sometimes',
                'required',
                'string',
                'max:1000',
            ],

            'lida' => [
                'sometimes',
                'required',
                'boolean',
            ],

            'users_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:users,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' =>
                'O título da notificação é obrigatório.',

            'mensagem.required' =>
                'A mensagem da notificação é obrigatória.',

            'lida.boolean' =>
                'O estado da notificação é inválido.',

            'users_id.exists' =>
                'O usuário informado não existe.',
        ];
    }
}