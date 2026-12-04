<?php

use App\Models\Cliente;
use App\Models\User;

function clientePayload(array $overrides = []): array
{
    return array_merge([
        'nome' => 'Cliente de teste',
        'email' => 'cliente@example.com',
        'data_nascimento' => '1990-01-01',
        'profissao' => 'Engenheiro',
        'genero' => 'outro',
        'telefone' => '923000000',
        'endereco' => 'Huambo',
    ], $overrides);
}

test('a lista apresenta apenas clientes do utilizador autenticado', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $owner->clientes()->create(clientePayload());
    $other->clientes()->create(clientePayload(['email' => 'outro@example.com']));

    $this->actingAs($owner)->get(route('cliente.index'))
        ->assertOk()
        ->assertSee('cliente@example.com')
        ->assertDontSee('outro@example.com');
});

test('um utilizador não pode consultar, editar, actualizar ou apagar clientes de outro utilizador', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $cliente = $owner->clientes()->create(clientePayload());

    $this->actingAs($intruder)->get(route('cliente.show', $cliente))->assertNotFound();
    $this->actingAs($intruder)->get(route('cliente.editar', $cliente))->assertNotFound();
    $this->actingAs($intruder)->put(route('cliente.update', $cliente), clientePayload())->assertNotFound();
    $this->actingAs($intruder)->delete(route('cliente.destroy', $cliente))->assertNotFound();

    expect(Cliente::query()->find($cliente->id))->not->toBeNull();
});

test('um cliente criado pertence sempre ao utilizador autenticado', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('cliente.store'), clientePayload())
        ->assertRedirect(route('cliente.index'));

    expect($user->clientes()->where('email', 'cliente@example.com')->exists())->toBeTrue();
});

test('clientes antigos sem proprietário não são expostos a utilizadores autenticados', function () {
    $user = User::factory()->create();
    $legacy = Cliente::create(clientePayload());

    $this->actingAs($user)->get(route('cliente.show', $legacy))->assertNotFound();
});

test('o dashboard apresenta apenas os clientes do utilizador autenticado', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $birthday = now()->addDays(3)->subYears(30)->toDateString();

    $owner->clientes()->create(clientePayload([
        'nome' => 'Cliente privado do dono',
        'data_nascimento' => $birthday,
    ]));
    $other->clientes()->create(clientePayload([
        'nome' => 'Cliente privado de outra conta',
        'email' => 'privado@example.com',
        'data_nascimento' => $birthday,
    ]));

    $this->actingAs($owner)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Cliente privado do dono')
        ->assertDontSee('Cliente privado de outra conta')
        ->assertDontSee('privado@example.com');
});

test('utilizadores diferentes podem registar clientes com o mesmo email', function () {
    $first = User::factory()->create();
    $second = User::factory()->create();

    $first->clientes()->create(clientePayload());

    $this->actingAs($second)->post(route('cliente.store'), clientePayload())
        ->assertRedirect(route('cliente.index'))
        ->assertSessionHasNoErrors();

    expect($second->clientes()->where('email', 'cliente@example.com')->exists())->toBeTrue();
});

test('o mesmo utilizador não pode duplicar o email de um cliente', function () {
    $user = User::factory()->create();
    $user->clientes()->create(clientePayload());

    $this->actingAs($user)->from(route('cliente.cadastro'))
        ->post(route('cliente.store'), clientePayload(['nome' => 'Duplicado']))
        ->assertSessionHasErrors('email');

    expect($user->clientes()->count())->toBe(1);
});
