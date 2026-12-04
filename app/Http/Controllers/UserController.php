<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $clientes = $request->user()
            ->clientes()
            ->orderBy('nome')
            ->paginate(15);

        return view('cliente.index', compact('clientes'));
    }

    public function create(): View
    {
        return view('cliente.cadastro');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable', 'email', 'max:255',
                Rule::unique('clientes', 'email')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
            'data_nascimento' => ['required', 'date'],
            'profissao' => ['nullable', 'string', 'max:255'],
            'genero' => ['required', 'string', 'in:masculino,feminino,outro'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'endereco' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->clientes()->create($validated);

        return redirect()
            ->route('cliente.index')
            ->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function show(Request $request, int $cliente): View
    {
        $cliente = $this->findOwnedCliente($request, $cliente);

        return view('cliente.show', compact('cliente'));
    }

    public function edit(Request $request, int $cliente): View
    {
        $cliente = $this->findOwnedCliente($request, $cliente);

        return view('cliente.editar', compact('cliente'));
    }

    public function update(UpdateClienteRequest $request, int $cliente): RedirectResponse
    {
        $this->findOwnedCliente($request, $cliente)->update($request->validated());

        return redirect()
            ->route('cliente.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Request $request, int $cliente): RedirectResponse
    {
        $this->findOwnedCliente($request, $cliente)->delete();

        return redirect()
            ->route('cliente.index')
            ->with('success', 'Cliente excluído com sucesso!');
    }

    private function findOwnedCliente(Request $request, int $cliente): Cliente
    {
        return $request->user()->clientes()->findOrFail($cliente);
    }
}
