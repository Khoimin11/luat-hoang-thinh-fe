<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLanguage
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->routeIs('en.*') ? 'en' : 'vi');

        return $next($request);
    }
}
