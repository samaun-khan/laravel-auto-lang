<?php

namespace Samaun\AutoLang\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $languages = ['en', 'bn'];

        $locale = $request->session()->get(
            'auto_lang_locale',
            config('app.locale', 'en')
        );

        if (in_array($locale, $languages, true)) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}