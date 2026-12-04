<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $hoje = Carbon::today();
        $clientes = $request->user()->clientes()->get();

        $totalClientes = $clientes->count();

        $aniversariosHoje = $clientes->filter(
            fn ($cliente) => $cliente->data_nascimento->format('m-d') === $hoje->format('m-d')
        )->count();

        $proximos = $clientes->map(function ($cliente) use ($hoje) {
            $aniversario = $cliente->data_nascimento
                ->copy()
                ->year($hoje->year)
                ->startOfDay();

            if ($aniversario->lt($hoje)) {
                $aniversario->addYear();
            }

            $cliente->dias_restantes = (int) $hoje->diffInDays($aniversario, false);

            return $cliente;
        })->filter(
            fn ($cliente) => $cliente->dias_restantes >= 0 && $cliente->dias_restantes <= 7
        )->sortBy('dias_restantes');

        $proximos7Dias = $proximos->count();

        return view('dashboard', compact(
            'totalClientes',
            'aniversariosHoje',
            'proximos7Dias',
            'proximos'
        ));
    }
}
