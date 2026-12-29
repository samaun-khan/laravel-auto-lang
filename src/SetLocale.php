<?php
namespace Samaun\AutoLang;
use Closure;
use Illuminate\Http\Request;
class SetLocale {
    public function handle(Request $request, Closure $next) {
        $locale = $request->session()->get('locale', config('app.locale','en'));
        if (!in_array($locale,['en','bn'],true)) $locale=config('app.locale','en');
        app()->setLocale($locale);
        return $next($request);
    }
}
