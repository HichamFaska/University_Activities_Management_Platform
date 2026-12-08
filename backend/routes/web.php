<?php

use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\NewPassword;
use App\Livewire\Auth\PasswordUpdated;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard;
use App\Livewire\Profile\EditProfile;
use App\Livewire\Roles\CreateRole;
use App\Livewire\Roles\EditRole;
use App\Livewire\Roles\IndexRole;
use App\Livewire\Roles\ManageRolePermissions;
use Illuminate\Support\Facades\Route;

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
    Route::get('/profile', EditProfile::class)->name('profile');
    
    Route::get('/roles', IndexRole::class)->name('roles.index');
    Route::get('/roles/create', CreateRole::class)->name('roles.create');
    Route::get('/roles/{role}/edit', EditRole::class)->name('roles.edit');
    Route::get('/roles/{role}/permissions', ManageRolePermissions::class)->name('roles.permissions');
});
