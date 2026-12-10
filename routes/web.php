<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Authentication Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'public.landing')->name('public.landing');
Route::view('/login', 'auth.login')->name('login');

Route::get('/registrasi-mitra', function () {
    $path = resource_path('views/public/registrasi-mitra.blade.php');

    return (is_file($path) && filesize($path) > 0)
        ? view('public.registrasi-mitra')
        : redirect('/#paket-pemilik');
})->name('registrasi-mitra');

/*
|--------------------------------------------------------------------------
| Role-Based Portal Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/penghuni.php';
require __DIR__.'/admin-kos.php';
require __DIR__.'/admin-super.php';
