<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNotificacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => [
                'required',
                'string',
                'max:255',
            ],

            'mensagem' => [
                'required',
                'string',
                'max:1000',
            ],

            'lida' => [
                'sometimes',
                'boolean',
            ],

            'users_id' => [
                'sometimes',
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

            'titulo.max' =>
                'O título não pode ultrapassar 255 caracteres.',

            'mensagem.required' =>
                'A mensagem da notificação é obrigatória.',

            'mensagem.max' =>
                'A mensagem não pode ultrapassar 1000 caracteres.',

            'lida.boolean' =>
                'O estado da notificação é inválido.',

            'users_id.exists' =>
                'O usuário informado não existe.',
        ];
    }
}