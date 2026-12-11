<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan halaman form
    public function form()
    {
        return view('form');
    }

    // Menyimpan nama & NIM ke session
    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim'  => 'required|numeric',
        ]);

        session([
            'nama' => $request->nama,
            'nim'  => $request->nim,
        ]);

        return redirect()->route('tampil');
    }

    // Mengambil data dari session lalu menampilkannya
    public function tampil()
    {
        $nama = session('nama');
        $nim  = session('nim');

        return view('tampil', compact('nama', 'nim'));
    }
}