<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
})->name('beranda');

Route::get('/tentang-kami', function () {
    return view('pages.tentang-kami');
})->name('tentang-kami');

Route::get('/layanan', function () {
    return view('pages.layanan');
})->name('layanan');

Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');

