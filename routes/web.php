<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvitationTemplateController;

// HOME
Route::get('/', function () {
    return view('pages.home');
})->name('home');


// UNDANGAN DIGITAL
Route::get('/undangan-digital', [
    InvitationTemplateController::class,
    'index'
])->name('undangan');


// DETAIL UNDANGAN DIGITAL
Route::get('/undangan-digital/{slug}', [
    InvitationTemplateController::class,
    'show'
])->name('undangan.detail');


// PHOTOBOOTH
Route::get('/photobooth', function () {
    return view('pages.photobooth');
})->name('photobooth');


// HARGA & PAKET
Route::get('/harga', function () {
    return view('pages.harga');
})->name('harga');