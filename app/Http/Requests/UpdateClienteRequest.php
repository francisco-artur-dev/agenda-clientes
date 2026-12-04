<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validate client updates without allowing duplicate email addresses.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('clientes', 'email')
                    ->where(fn ($query) => $query->where('user_id', $this->user()->id))
                    ->ignore($this->route('cliente')),
            ],
            'data_nascimento' => ['required', 'date'],
            'profissao' => ['nullable', 'string', 'max:255'],
            'genero' => ['required', 'string', 'in:masculino,feminino,outro'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'endereco' => ['required', 'string', 'max:255'],
        ];
    }
}
