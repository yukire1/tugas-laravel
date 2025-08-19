<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Produk; 

Route::get('/', function () {
    return view('pages.beranda');
});
Route::get('/about', function () {
    
    return view('pages.about', [
        'nama' => 'John Doe',
        'umur' => 30,
        'alamat'=> 'indonesia',
    ]);
});

Route::view('/contact','pages.contact');
Route::get('/product', [produk::class, 'index']);
Route::get('/product/tambah', [produk::class, 'tambahproduk']);