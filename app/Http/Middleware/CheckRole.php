<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\PosException;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            throw new PosException(__('messages.unauthenticated'), '0104', 401);
        }

        $userRole = $user->role_code;

        if (!$userRole || !in_array($userRole, $roles)) {
            throw new PosException(__('messages.unauthorized_role'), '0104', 403);
        }

        return $next($request);
    }
}
