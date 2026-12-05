<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive {

    public function handle(Request $request, Closure $next): Response {

        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if ($user->isActive()) {
            return $next($request);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()
            ->route('login')
            ->with('error', 'Votre compte est désactivé. Contactez l’administration.');
    }
}
