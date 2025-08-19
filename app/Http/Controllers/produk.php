<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class produk extends Controller
{
    public function index(){
        $data_toko = [
            'nama_toko' => 'makmur jaya abadi',
            'alamat' => 'jl. raya no 1',
            'telepon' => '08123456789',
        ];
        return view('pages.produk', compact('data_toko'));
    }
    public function tambahproduk(){
        return view('pages.addproduk');
    }
}
