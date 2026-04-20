<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReadController extends Controller
{
    public function read(){
        // ambil semua data dari tabel produk
        $produk = DB::table('produk')->get();
        return view('read', compact('produk'));
                          // kirim data ke view
    }
}
