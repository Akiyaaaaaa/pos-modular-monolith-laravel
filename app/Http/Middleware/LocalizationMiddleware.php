<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocalizationMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $lang = $request->header('Accept-Language');

        if ($lang) {
            $langCode = substr($lang, 0, 2);
            if (in_array($langCode, ['en', 'id'])) {
                App::setLocale($langCode);
            }
        }

        return $next($request);
    }
}
