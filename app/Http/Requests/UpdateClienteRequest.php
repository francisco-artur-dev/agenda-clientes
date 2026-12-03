<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validate updates while excluding the current route-bound client from email uniqueness.
     */
    public function rules(): array
    {
        $cliente = $this->route('cliente');

        return [
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:clientes,email,' . $cliente->id],
            'data_nascimento' => ['required', 'date'],
            'profissao' => ['nullable', 'string', 'max:255'],
            'genero' => ['required', 'string', 'in:masculino,feminino,outro'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'endereco' => ['required', 'string', 'max:255'],
        ];
    }
}
