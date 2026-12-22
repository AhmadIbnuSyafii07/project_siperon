<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->status !== 'aktif' || ! in_array($user->role, $roles, true)) {
            abort(403, 'Akses ditolak untuk role Anda.');
        }

        return $next($request);
    }
}