<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('Accept-Language');
        $locale = 'en';

        if (!empty($header)) {
            $lang = strtolower(substr(trim($header), 0, 2));
            if ($lang === 'ar') {
                $locale = 'ar';
            }
        }

        app()->setLocale($locale);

        return $next($request);
    }
}