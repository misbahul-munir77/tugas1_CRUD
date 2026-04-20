<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Produkseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('produk')->insert([
            [
                'nama_produk' => 'motor',
                'merek' => 'yamaha',
                'nama' => 'nmax',
                'tahun' => 2016,
                'harga' => 4000000,
                'bbm' => 'pertamax',
                'deskripsi' => 'honda keluarga nyaman berkendara',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_produk' => 'motor',
                'merek' => 'honda',
                'nama' => 'supra x 125',
                'tahun' => 2014,
                'harga' => 1700000,
                'bbm' => 'pertalite',
                'deskripsi' => 'honda irit nyaman berkendara',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
