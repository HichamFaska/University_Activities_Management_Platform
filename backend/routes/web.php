<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Logout;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\NewPassword;
use App\Livewire\Auth\PasswordUpdated;
use App\Livewire\Dashboard;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/new-password/{token}', NewPassword::class)->name('password.reset');
    Route::get('/password-updated', PasswordUpdated::class)->name('password.updated');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
});

Route::get('/logout', Logout::class)
    ->middleware('auth')
    ->name('logout');
