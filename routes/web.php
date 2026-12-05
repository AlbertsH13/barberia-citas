<?php

declare(strict_types=1);

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservaInvitadoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/reservar', [ReservaInvitadoController::class, 'create'])->name('reservas.create');
Route::get('/reservar/horarios', [ReservaInvitadoController::class, 'horarios'])->name('reservas.horarios');
Route::get('/reserva/demo', [ReservaInvitadoController::class, 'demo'])->name('reservas.demo');

Route::middleware(['auth'])->group(function (): void {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
