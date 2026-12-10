<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.form');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|max:20',
        ]);

        session([
            'nama' => $request->nama,
            'nim' => $request->nim
        ]);

        return redirect()->route('mahasiswa.hasil');
    }

    public function hasil()
    {
        if (!session()->has('nama') || !session()->has('nim')) {
            return redirect()->route('mahasiswa.form');
        }

        return view('mahasiswa.hasil', [
            'nama' => session('nama'),
            'nim' => session('nim')
        ]);
    }
}
