<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);

        if (in_array($locale, ['ar', 'fr', 'en'])) {
            app()->setLocale($locale);
            session(['locale' => $locale]);
        } else {
            $locale = session('locale', config('app.locale', 'fr'));
            app()->setLocale($locale);
        }

        // Share direction for RTL
        view()->share('isRtl', app()->getLocale() === 'ar');
        view()->share('currentLocale', app()->getLocale());

        return $next($request);
    }
}
