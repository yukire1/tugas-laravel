<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class produkcontroller extends Controller
{
    public function index(){
        $toko = [
            'nama_toko' => 'makmur jaya abadi',
            'alamat' => 'jl. raya no 1',
            'telepon' => '08123456789',
        ];

        $produk = Produk::get();

        return view('pages.produk.show', [
            'data_toko' => $toko,
            'data_produk' => $produk,
        ]);
    }
    public function create(){
        return view('pages.produk.add');
    }

    public function store(){
dd("berhasil");
    }
}
