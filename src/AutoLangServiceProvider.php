<?php

namespace Samaun\AutoLang;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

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
        $sourcePath = __DIR__ . '/../resources/lang';
        $targetPath = $this->app->resourcePath('lang');

        // Create resources/lang directory
        if (!File::isDirectory($targetPath)) {
            File::makeDirectory(
                $targetPath,
                0755,
                true,
                true
            );
        }

        // Copy language files without overwriting existing files
        if (File::isDirectory($sourcePath)) {
            foreach (File::allFiles($sourcePath) as $file) {
                $relativePath = $file->getRelativePathname();

                $destination = $targetPath
                    . DIRECTORY_SEPARATOR
                    . $relativePath;

                $directory = dirname($destination);

                if (!File::isDirectory($directory)) {
                    File::makeDirectory(
                        $directory,
                        0755,
                        true,
                        true
                    );
                }

                if (!File::exists($destination)) {
                    File::copy(
                        $file->getPathname(),
                        $destination
                    );
                }
            }
        }

        $this->loadTranslationsFrom($targetPath);

        // Manual publishing support
        $this->publishes([
            $sourcePath => $targetPath,
        ], 'auto-lang');

        // Load package routes
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}