<?php
namespace Samaun\AutoLang;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\File;

class AutoLangServiceProvider extends ServiceProvider
{
    public function boot(Router $router): void
    {
        $this->ensureLanguages();
        $router->pushMiddlewareToGroup('web', SetLocale::class);
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'auto-lang');
    }

    private function ensureLanguages(): void
    {
        foreach (['en','bn'] as $locale) {
            $path = $this->app->langPath($locale);
            if (!File::isDirectory($path)) File::makeDirectory($path, 0755, true);
            $target = $path.'/messages.php';
            if (!File::exists($target)) {
                File::copy(__DIR__."/../resources/lang/$locale/messages.php", $target);
            }
        }
    }
}
