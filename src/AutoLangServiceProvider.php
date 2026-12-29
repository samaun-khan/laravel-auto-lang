<?php

namespace Samaun\AutoLang;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Samaun\AutoLang\Middleware\SetLocale;

class AutoLangServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->useLangPath(
            $this->app->resourcePath('lang')
        );
    }

    public function boot(): void
    {
        $this->installLanguageFiles();

        $router = $this->app['router'];

        // Register middleware alias
        $router->aliasMiddleware(
            'auto.locale',
            SetLocale::class
        );

        // Automatically execute middleware on web routes
        $router->pushMiddlewareToGroup(
            'web',
            SetLocale::class
        );

        // Automatically register package routes
        $this->loadRoutesFrom(
            __DIR__ . '/../routes/web.php'
        );

        // Optional manual publish
        $this->publishes([
            __DIR__ . '/../resources/lang'
            => $this->app->resourcePath('lang'),
        ], 'auto-lang');
    }

    protected function installLanguageFiles(): void
    {
        $source = __DIR__ . '/../resources/lang';
        $destination = $this->app->resourcePath('lang');

        if (!File::isDirectory($source)) {
            return;
        }

        if (!File::isDirectory($destination)) {
            File::makeDirectory(
                $destination,
                0755,
                true,
                true
            );
        }

        foreach (File::allFiles($source) as $file) {
            $target = $destination
                . DIRECTORY_SEPARATOR
                . $file->getRelativePathname();

            $directory = dirname($target);

            if (!File::isDirectory($directory)) {
                File::makeDirectory(
                    $directory,
                    0755,
                    true,
                    true
                );
            }

            // Never overwrite user translations
            if (!File::exists($target)) {
                File::copy(
                    $file->getPathname(),
                    $target
                );
            }
        }
    }
}