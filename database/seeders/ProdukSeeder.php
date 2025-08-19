<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tb_produk')->insert([
            'nama_produk'=>'smart tv',
        'harga'=>'1500000',
        'stok'=>'10',
        'created_at' => now(),
        ]);
        
        


    }
}
