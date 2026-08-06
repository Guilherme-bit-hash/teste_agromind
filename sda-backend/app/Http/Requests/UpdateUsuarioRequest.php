<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('usuario');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($id),
            ],

            'role' => [
                'required',
                Rule::in([
                    'admin',
                    'analista',
                    'autor',
                ]),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' =>
                'O nome do usuário é obrigatório.',

            'email.required' =>
                'O e-mail é obrigatório.',

            'email.email' =>
                'Informe um e-mail válido.',

            'email.unique' =>
                'Este e-mail já está cadastrado.',

            'role.required' =>
                'Selecione o perfil do usuário.',

            'role.in' =>
                'O perfil selecionado é inválido.',

            'password.min' =>
                'A senha deve ter pelo menos 8 caracteres.',

            'password.confirmed' =>
                'A confirmação da senha não confere.',
        ];
    }
}