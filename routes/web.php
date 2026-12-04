<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'));

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/clientes', [UserController::class, 'index'])->name('cliente.index');
    Route::get('/clientes/create', [UserController::class, 'create'])->name('cliente.cadastro');
    Route::post('/clientes', [UserController::class, 'store'])->name('cliente.store');
    Route::get('/clientes/{cliente}/edit', [UserController::class, 'edit'])->name('cliente.editar');
    Route::get('/clientes/{cliente}', [UserController::class, 'show'])->name('cliente.show');
    Route::put('/clientes/{cliente}', [UserController::class, 'update'])->name('cliente.update');
    Route::delete('/clientes/{cliente}', [UserController::class, 'destroy'])->name('cliente.destroy');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
