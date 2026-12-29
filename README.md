# Laravel Auto Lang
Automatic session-based localization for Laravel.
## Installation
After Packagist publication: `composer require samaun/laravel-auto-lang`
Requires PHP >=8.2 and Illuminate >=10.0. Future releases are not tested. GitHub-only: add a Composer VCS repository pointing to your package repository and require `samaun/laravel-auto-lang:^1.1`.
## Blade
```blade
{{ __('messages.welcome') }}
<a href="{{ route('auto-lang.switch','en') }}">English</a>
<a href="{{ route('auto-lang.switch','bn') }}">বাংলা</a>
```
Package namespace: `auto-lang::messages.welcome`.
Missing English and Bengali starter files are copied into the application lang directory at boot; existing files are not overwritten. This requires writable directories. The switch uses session and redirect back.
