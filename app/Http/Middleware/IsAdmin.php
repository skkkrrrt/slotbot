<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(\Illuminate\Http\Request $request, \Closure $next)
{
    // If user is NOT logged in OR NOT an admin, block them.
    if (! $request->user() || ! $request->user()->is_admin) {
        return response()->json(['message' => 'Access Denied. Admins Only.'], 403);
    }

    return $next($request);
}
}
