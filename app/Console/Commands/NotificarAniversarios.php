<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\AniversarioProximoNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class NotificarAniversarios extends Command
{
    protected $signature = 'aniversarios:notificar';

    protected $description = 'Notifica cada utilizador sobre os aniversários dos seus clientes';

    public function handle(): int
    {
        $hoje = Carbon::today();
        $notificacoesEnviadas = 0;

        User::query()
            ->whereNotNull('email_verified_at')
            ->whereHas('clientes')
            ->with('clientes')
            ->chunkById(100, function ($users) use ($hoje, &$notificacoesEnviadas) {
                foreach ($users as $user) {
                    $clientes = $user->clientes->map(function ($cliente) use ($hoje) {
                        $aniversario = $cliente->data_nascimento
                            ->copy()
                            ->year($hoje->year)
                            ->startOfDay();

                        if ($aniversario->lt($hoje)) {
                            $aniversario->addYear();
                        }

                        $dias = (int) $hoje->diffInDays($aniversario, false);

                        if ($dias < 0 || $dias > 3) {
                            return null;
                        }

                        $cliente->dia_relativo = match ($dias) {
                            0 => 'hoje',
                            1 => 'amanhã',
                            2 => 'daqui a 2 dias',
                            3 => 'daqui a 3 dias',
                        };

                        return $cliente;
                    })->filter();

                    if ($clientes->isEmpty()) {
                        continue;
                    }

                    $ordem = [
                        'hoje' => 0,
                        'amanhã' => 1,
                        'daqui a 2 dias' => 2,
                        'daqui a 3 dias' => 3,
                    ];

                    $agrupados = $clientes
                        ->groupBy('dia_relativo')
                        ->sortBy(fn ($grupo, $dia) => $ordem[$dia] ?? 999);

                    $user->notify(new AniversarioProximoNotification($agrupados));
                    $notificacoesEnviadas++;
                }
            });

        $this->info("Notificações enviadas: {$notificacoesEnviadas}");

        return self::SUCCESS;
    }
}
