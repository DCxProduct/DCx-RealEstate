<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class LocalizationMiddleware
{
    public function handle($request, Closure $next)
    {
        $locale = $request->session()->get('locale', 'en');
        if (!in_array($locale, ['en', 'km'], true)) $locale = 'en';
        $request->session()->put('locale', $locale);
        App::setLocale($locale);
        \Carbon\Carbon::setLocale($locale);
        return $next($request);
    }
}
