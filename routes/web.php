<?php

use Illuminate\Support\Facades\Route;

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
Route::get('/about/{id}', function ($id) {
    return view('pages.detail', [
        'nomor' => $id,
    ]);
});
Route::view('/contact','pages.contact');