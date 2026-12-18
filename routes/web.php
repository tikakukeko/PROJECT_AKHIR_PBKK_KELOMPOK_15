<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketResponseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('tickets', TicketController::class);
    Route::post('/tickets/{ticket}/triage', [TicketController::class, 'triage'])->name('tickets.triage');
    Route::post('/tickets/{ticket}/start', [TicketController::class, 'startProgress'])->name('tickets.start');
    Route::post('/tickets/{ticket}/resolve', [TicketController::class, 'resolve'])->name('tickets.resolve');
    Route::post('/tickets/{ticket}/lock', [TicketController::class, 'lock'])->name('tickets.lock');
    Route::post('/tickets/{ticket}/responses', [TicketResponseController::class, 'store'])->name('tickets.responses.store');

    Route::middleware('role:koordinator')->group(function (): void {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::post('/sla/escalate', [TicketController::class, 'runEscalation'])->name('sla.escalate');
    });
});
