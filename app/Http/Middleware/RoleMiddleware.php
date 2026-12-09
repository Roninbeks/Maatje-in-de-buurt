<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();

        $allowedRoles = explode('|', $roles);

        $hasRole = collect($allowedRoles)->contains(
            fn ($role) => $user?->hasRole($role)
        );

        abort_unless($hasRole, 403);

        return $next($request);
    }
}
