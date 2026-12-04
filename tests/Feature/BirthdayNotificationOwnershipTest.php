<?php

use App\Models\User;
use App\Notifications\AniversarioProximoNotification;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;

test('birthday notifications are sent only to each verified owner with their own clients', function () {
    Notification::fake();

    $owner = User::factory()->create(['email_verified_at' => now()]);
    $other = User::factory()->create(['email_verified_at' => now()]);

    $birthday = now()->addDay()->subYears(30)->toDateString();

    $owner->clientes()->create([
        'nome' => 'Cliente do primeiro utilizador',
        'email' => 'first-client@example.com',
        'data_nascimento' => $birthday,
        'genero' => 'outro',
        'endereco' => 'Huambo',
    ]);

    $other->clientes()->create([
        'nome' => 'Cliente do segundo utilizador',
        'email' => 'second-client@example.com',
        'data_nascimento' => $birthday,
        'genero' => 'outro',
        'endereco' => 'Luanda',
    ]);

    Artisan::call('aniversarios:notificar');

    Notification::assertSentTo($owner, AniversarioProximoNotification::class, function ($notification) {
        return $notification->clientes->flatten(1)->pluck('email')->all() === ['first-client@example.com'];
    });

    Notification::assertSentTo($other, AniversarioProximoNotification::class, function ($notification) {
        return $notification->clientes->flatten(1)->pluck('email')->all() === ['second-client@example.com'];
    });
});
