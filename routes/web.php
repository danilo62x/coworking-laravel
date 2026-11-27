<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppSpaceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site (navbar + footer) ───────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/espacos', [SiteController::class, 'spaces'])->name('spaces');
Route::get('/espacos/{slug}', [SiteController::class, 'spaceDetail'])->name('space.detail');
Route::get('/planos', [SiteController::class, 'plans'])->name('plans');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/esqueci-senha', [AuthController::class, 'showForgotPassword'])->name('password.request');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (gestor — auth-gated, mock) ─────────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/reservas', [AppController::class, 'reservations'])->name('app.reservations');
    Route::get('/app/mapa', [AppSpaceController::class, 'map'])->name('app.map');
    Route::get('/app/membros', [AppController::class, 'members'])->name('app.members');
    Route::get('/app/planos', [AppController::class, 'plans'])->name('app.plans');
    Route::get('/app/financeiro', [AppController::class, 'finance'])->name('app.finance');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
