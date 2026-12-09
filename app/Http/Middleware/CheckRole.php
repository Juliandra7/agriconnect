<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        abort_if(!auth()->check(), 401);
        abort_unless(auth()->user()->role === $role, 403);

        return $next($request);
    }
}
