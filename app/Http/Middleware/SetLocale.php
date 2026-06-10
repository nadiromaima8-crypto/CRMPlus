<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = null;

        if (auth()->check()) {
            $locale = auth()->user()->locale;
        }

        if (!$locale) {
            $locale = session('locale') ?? $request->cookie('locale') ?? config('app.locale');
        }

        if ($locale && in_array($locale, ['fr', 'en', 'ar', 'es'], true)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
