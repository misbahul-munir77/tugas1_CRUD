<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreateController extends Controller
{
    public function index(Request $request){
        DB::table('produk')->insert([
            'nama_produk' => $request->nama_produk,
            'merek' => $request->merek,
            'nama' => $request->nama,
            'tahun' => $request->tahun,
            'harga' => $request->harga,
            'bbm' => $request->bbm,
            'deskripsi' => $request->deskripsi,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return redirect('/create')->with('success', 'Data berhasil ditambahkan');
    }

    // tampilkan data ke form
    public function edit($id){
        $produk = DB::table('produk')->where('id', $id)->first();
        return view('update', compact('produk'));
    }

    // simpan perubahan
    public function update(Request $request, $id){
        DB::table('produk')->where('id', $id)->update([
            'nama_produk' => $request->nama_produk,
            'merek' => $request->merek,
            'nama' => $request->nama,
            'tahun' => $request->tahun,
            'harga' => $request->harga,
            'bbm' => $request->bbm,
            'deskripsi' => $request->deskripsi,
            'updated_at' => now()
        ]);

        return redirect('/read')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id){
        DB::table('produk')->where('id', $id)->delete();
        return redirect('/read')->with('success', 'Data berhasil dihapus');
    }
}
