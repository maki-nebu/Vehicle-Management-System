<?php

namespace App\Http\Middleware;

use App\Services\JsonTranslation;
use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle($request, Closure $next)
    {
        $locale = $request->cookie('vms_locale')
            ?: Session::get('locale')
            ?: Session::get('lang_code')
            ?: config('app.locale', 'en');

        if (!in_array($locale, JsonTranslation::supportedLocales(), true)) {
            $locale = 'en';
        }

        App::setLocale($locale);
        Session::put('locale', $locale);
        Session::put('lang_code', $locale);

        return $next($request);
    }
}
