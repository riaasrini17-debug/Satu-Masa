
<?php

use Illuminate\Support\Facades\Route;

// HOME
Route::get('/', function () {
    return view('pages.home');
})->name('home');


// UNDANGAN DIGITAL
Route::get('/undangan-digital', function () {
    return view('pages.undangan', [
        'templates' => config('satumasa_template', []),
    ]);
})->name('undangan');


// DETAIL UNDANGAN DIGITAL
Route::get('/undangan-digital/{slug}', function (string $slug) {

    $templates = collect(config('satumasa_template', []))
        ->keyBy('id');

    abort_unless($templates->has($slug), 404);

    return view('pages.detail-undangan', [
        'template' => $templates->get($slug),
        'templates' => $templates->values(),
    ]);

})->name('undangan.detail');


// PHOTOBOOTH
Route::get('/photobooth', function () {
    return view('pages.photobooth');
})->name('photobooth');


// HARGA & PAKET
Route::get('/harga', function () {
    return view('pages.harga');
})->name('harga');
