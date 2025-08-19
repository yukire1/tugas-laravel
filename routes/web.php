<?php

use App\Http\Controllers\produkcontroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\produk; 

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
Route::get('/produk', [produkcontroller::class, 'index']);
Route::get('/produk/create', [produkcontroller::class, 'create']);
Route::post('/produk', [produkcontroller::class, 'store']);