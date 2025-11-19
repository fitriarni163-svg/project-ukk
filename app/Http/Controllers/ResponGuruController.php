<?php

namespace App\Http\Controllers;

use App\Models\ResponGuru;
use Illuminate\Http\Request;

class ResponGuruController extends Controller
{
    public function index()
    {
        // ambil semua data respon dari model
        $responGuru = ResponGuru::all();

        // kirim ke view respon.blade.php
        return view('respon', compact('responGuru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_guru' => 'required',
            'kategori' => 'required',
            'respon' => 'required',
        ]);

        ResponGuru::create($request->all());
        return redirect()->back()->with('success', 'Respon berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_guru' => 'required',
            'kategori' => 'required',
            'respon' => 'required',
        ]);

        $respon = ResponGuru::findOrFail($id);
        $respon->update($request->all());
        return redirect()->back()->with('success', 'Respon berhasil diperbarui!');
    }

    public function destroy($id)
    {
        ResponGuru::destroy($id);
        return redirect()->back()->with('success', 'Respon berhasil dihapus!');
    }
}
