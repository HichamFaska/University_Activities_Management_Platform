<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService {

    public function register(array $data): User {
    
        $role = Role::where("name", UserRole::default()->value)
            ->firstOrFail();
        
        $user = User::create([
            'last_name' => $data['last_name'],
            'first_name' => $data['first_name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role_id' => $role->id,
        ]);

        return $user;
    }

    public function login(string $email, string $password, bool $remember = false): void {

        if (! Auth::attempt(['email' => $email, 'password' => $password], $remember)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        /** @var User|null $user */
        $user = Auth::user();

        if ($user && ! $user->isActive()) {
            $this->logout();

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        session()->regenerate(); 
    }

    public function logout(): void {

        Auth::logout();

        session()->invalidate();       
        session()->regenerateToken();  
    }
}