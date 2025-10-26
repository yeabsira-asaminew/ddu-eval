<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle($request, Closure $next)
    {
        // try session first, then fallback to cookie, then config default
        $locale = $request->session()->get('locale')
            ?? $request->cookie('locale')
            ?? config('app.locale', 'en');

        // ensure it's an allowed locale
        $available = ['en','am','om','so'];
        if (! in_array($locale, $available)) {
            $locale = 'en';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
