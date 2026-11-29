
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('pages.home');})->name('home');

// Katalog dan detail mengambil data dari satu sumber yang sama.
Route::get('/undangan-digital', function () {
    return view('pages.undangan', [
        'templates' => config('satumasa_template', []),
    ]);
})->name('undangan');

Route::get('/undangan-digital/{slug}', function (string $slug) {
    $templates = collect(config('satumasa_template', []))->keyBy('id');
    abort_unless($templates->has($slug), 404);

    return view('pages.detail-undangan', [
        'template' => $templates->get($slug),
    ]);
})->name('undangan.detail');



Route::get('/photobooth', function () {return view('pages.photobooth');})->name('photobooth');

Route::get('/harga', function () {return view('pages.harga');})->name('harga');