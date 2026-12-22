<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $locale = auth()->user()->locale ?? 'fr';
            app()->setLocale($locale);
            // RTL pour l'arabe
            if ($locale === 'ar') {
                config(['app.rtl' => true]);
            }
        }

        return $next($request);
    }
}
