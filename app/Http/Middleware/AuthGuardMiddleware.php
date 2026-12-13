<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthGuardMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $guard): Response
    {
        if (! auth($guard)->check() || auth($guard)->user()->status == 0) {
            return redirect()->route($guard.'.login');
        }

        if ($guard === 'admin' && auth($guard)->user()->role !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}
