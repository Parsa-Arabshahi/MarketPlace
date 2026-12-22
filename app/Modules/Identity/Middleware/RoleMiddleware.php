<?php

namespace App\Modules\Identity\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();
        abort_unless($user && $user->role->value === $role, 403);

        if ($role === 'seller') {
            abort_unless($user->seller()->exists(), 403);
        }

        return $next($request);
    }
}
