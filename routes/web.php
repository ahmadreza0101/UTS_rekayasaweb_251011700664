<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'page.home', [
    'title' => 'Beranda - ghifarisport',
])->name('home');

Route::get('/produk/data', [ProdukController::class, 'data'])->name('produk.data');
Route::resource('produk', ProdukController::class)->whereNumber('produk');

Route::get('/produk-list', [ProdukController::class, 'index'])->name('produk');
Route::get('/daftar', [ProdukController::class, 'daftar'])->name('daftar');

Route::view('/about', 'page.about', [
    'title' => 'Tentang - SportApp',
])->name('about');
