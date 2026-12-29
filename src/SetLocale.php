<?php
namespace Samaun\AutoLang;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $supported = array_filter(config('auto-lang.locales', ['en','bn']), 'is_string');
        $fallback = config('app.locale', 'en');
        $locale = $request->session()->get('locale', $fallback);
        if (!in_array($locale, $supported, true)) $locale = $fallback;
        app()->setLocale($locale);
        return $next($request);
    }
}
