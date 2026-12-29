<?php

namespace Samaun\AutoLang\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LanguageController
{
    public function switch(
        Request $request,
        string $locale
    ): RedirectResponse {
        $languages = ['en', 'bn'];

        abort_unless(
            in_array($locale, $languages, true),
            404
        );

        $request->session()->put(
            'auto_lang_locale',
            $locale
        );

        app()->setLocale($locale);

        return redirect()->back();
    }
}