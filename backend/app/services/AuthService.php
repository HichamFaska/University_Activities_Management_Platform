<?php

namespace App\Services;

use App\Models\User;
use app\Models\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    private const MAX_ATTEMPTS = 5;
    private const DEFAULT_ROLE= "user";

    public function register(array $data): User
    {
       $user = User::create([
            'last_name'  => $data['last_name'],
            'first_name' => $data['first_name'],
            'email'      => $data['email'],
            'password'   => $data['password'], // hashé par le cast du modèle
            'role_id'    => Role::where('name', self::DEFAULT_ROLE)->firstOrFail()->role_id,
        ]);

        return $user;
    }

    public function login(string $email, string $password): void
    {
        $key = $this->throttleKey($email);

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            throw ValidationException::withMessages([
                'email' => __('auth.throttle', [
                    'seconds' => RateLimiter::availableIn($key),
                    'minutes' => ceil(RateLimiter::availableIn($key) / 60),
                ]),
            ]);
        }

        if (! Auth::attempt(['email' => $email, 'password' => $password])) {
            RateLimiter::hit($key);

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($key);
        session()->regenerate(); // prevents session fixation
    }

    public function logout(): void
    {
        Auth::guard('web')->logout();

        session()->invalidate();       // destroys the session in Redis
        session()->regenerateToken();  // new CSRF token
    }

    private function throttleKey(string $email): string
    {
        return Str::transliterate(Str::lower($email) . '|' . request()->ip());
    }
}