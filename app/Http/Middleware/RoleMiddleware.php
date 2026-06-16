<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (! $user || ! $user->perfil) {
            return redirect('/login');
        }

        $allowed = collect($roles)
            ->map(fn ($role) => strtolower(trim($role)))
            ->contains(strtolower($user->perfil->nome));

        if (! $allowed) {
            return redirect('/')->with('error', 'Você não possui permissão para acessar esta tela.');
        }

        return $next($request);
    }
}
