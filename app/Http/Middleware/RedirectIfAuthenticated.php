<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $route = auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard';
            return redirect()->route($route);
        }

        return $next($request);
    }
}
