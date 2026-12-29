<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::middleware('web')->get('/language/{locale}', function (Request $request, string $locale) {
    $supported = array_filter(config('auto-lang.locales', ['en','bn']), 'is_string');
    abort_unless(in_array($locale, $supported, true), 404);
    $request->session()->put('locale', $locale);
    return redirect()->back();
})->where('locale', '[a-zA-Z_-]+')->name('auto-lang.switch');
