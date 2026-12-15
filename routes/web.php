<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tournaments', [TournamentController::class, 'index'])->name('tournaments.index');
Route::get('/tournaments/{tournament}', [TournamentController::class, 'show'])->name('tournaments.show');
Route::get('/players', [PlayerController::class, 'index'])->name('players.index');
Route::get('/players/{player}', [PlayerController::class, 'show'])->name('players.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/password', [AuthController::class, 'showPassword'])->name('password.edit');
    Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/tournaments/{tournament}/register', [RegistrationController::class, 'store'])->name('tournaments.register');
    Route::delete('/tournaments/{tournament}/register', [RegistrationController::class, 'destroy'])->name('tournaments.unregister');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.tournaments.index'))->name('dashboard');
    Route::resource('tournaments', Admin\TournamentController::class)->except('show');
    Route::resource('players', Admin\PlayerController::class)->except('show');
    Route::post('tournaments/{tournament}/participants', [Admin\TournamentController::class, 'addParticipant'])->name('tournaments.participants.add');
    Route::delete('tournaments/{tournament}/participants/{player}', [Admin\TournamentController::class, 'removeParticipant'])->name('tournaments.participants.remove');
    Route::post('tournaments/{tournament}/next-round', [Admin\TournamentController::class, 'nextRound'])->name('tournaments.next-round');
    Route::delete('tournaments/{tournament}/last-round', [Admin\TournamentController::class, 'cancelRound'])->name('tournaments.cancel-round');
    Route::get('tournaments/{tournament}/rounds/{round}', [Admin\TournamentController::class, 'round'])->whereNumber('round')->name('tournaments.round');
    Route::post('games/{game}/result', [Admin\TournamentController::class, 'setResult'])->name('games.result');
});
