<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/jurusan', function () {
    return view('jurusan');
})->name('jurusan');

Route::get('/prestasi', function () {
    return view('prestasi');
})->name('prestasi');

Route::get('/hubungi', function () {
    return view('hubungi');
})->name('hubungi');
