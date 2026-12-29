<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
Route::middleware('web')->get('/language/{locale}',function(Request $request,string $locale){
    abort_unless(in_array($locale,['en','bn'],true),404);
    $request->session()->put('locale',$locale);
    return redirect()->back();
})->name('auto-lang.switch');
