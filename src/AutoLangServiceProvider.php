<?php
namespace Samaun\AutoLang;
use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\File;
class AutoLangServiceProvider extends ServiceProvider {
    public function boot(Router $router): void {
        foreach (['en','bn'] as $locale) {
            $dir = $this->app->langPath($locale);
            $target = $dir.'/messages.php';
            if (!File::exists($target)) {
                if (!File::isDirectory($dir)) File::makeDirectory($dir,0755,true);
                File::copy(__DIR__."/../resources/lang/$locale/messages.php",$target);
            }
        }
        $router->pushMiddlewareToGroup('web', SetLocale::class);
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang','auto-lang');
    }
}
