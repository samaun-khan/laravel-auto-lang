# Laravel Auto Lang

Laravel 11/12 session localization, English and Bengali by default.

## Install locally
Extract beside your Laravel project. Add the package repository to the project's composer.json:
```json
"repositories": [
  {"type": "path", "url": "../laravel-auto-lang"}
]
```
Run `composer require samaun/laravel-auto-lang:@dev`.
The relative path is resolved from your Laravel project. For other layouts change the path.
Commit the lockfile. For production, distribute the package (or use a repository accessible to Composer on the server), then run composer install.

## Usage
```blade
{{ __('messages.welcome') }}
<a href="{{ route('auto-lang.switch', 'en') }}">English</a>
<a href="{{ route('auto-lang.switch', 'bn') }}">বাংলা</a>
```
The package registers the middleware in web, registers the switch route and copies missing starter files to lang/en and lang/bn on application boot. It never overwrites existing files. No publish or manual middleware registration required. Session storage must work.
Default locale is Laravel's app.locale (set to en for English default).
Only English and Bengali are enabled; additional languages require custom changes.
The package route uses redirect()->back() (Laravel's normal fallback).
Test your actual middleware order, session driver, and translations in your application. Boot-time file writes require writable lang directory and may not work on read-only deployments; precreate the language files in those environments.

## Public installation
After publishing to Packagist:
```bash
composer require samaun/laravel-auto-lang
```
For GitHub-only installation add this to the consuming project's composer.json:
```json
"repositories": [{"type":"vcs","url":"https://github.com/samaun-khan/laravel-auto-lang"}]
```
Then run `composer require samaun/laravel-auto-lang:^1.0`.
