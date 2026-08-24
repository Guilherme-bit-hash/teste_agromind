<?php

namespace App\Http\Requests;

use App\Models\Obra;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AtualizarAutorRoyaltyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'autor_royalty_id' => [
                'nullable',
                'integer',
                Rule::exists('autores', 'id_autores'),
                function ($attribute, $value, $fail) {
                    if ($value === null) {
                        return;
                    }

                    /** @var Obra $obra */
                    $obra = $this->route('obra');

                    $pertenceAObra = $obra
                        ->autores()
                        ->where('autores.id_autores', $value)
                        ->exists();

                    if (!$pertenceAObra) {
                        $fail('O autor selecionado precisa estar vinculado a esta obra.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'autor_royalty_id.exists' => 'O autor selecionado não existe.',
        ];
    }
}