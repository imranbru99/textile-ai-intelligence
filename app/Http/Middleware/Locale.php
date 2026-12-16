<?php

namespace App\Http\Middleware;

class Locale
{
    public function handle($request, \Closure $next)
    {
        app()->setLocale($request->user()?->locale ?? session('locale', 'en'));

        return $next($request);
    }
}
