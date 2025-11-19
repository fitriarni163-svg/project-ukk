<?php

namespace App\Http\Controllers;

use App\Models\Saran;
use Illuminate\Http\Request;

class SaranController extends Controller
{
  public function index()
{
    $saranSiswa = Saran::all();
    return view('saran', compact('saranSiswa'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'saran' => 'required',
        ]);

        Saran::create($request->all());
        return redirect()->back()->with('success', 'Saran berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $saran = Saran::findOrFail($id);
        return response()->json($saran);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'saran' => 'required',
        ]);

        $saran = Saran::findOrFail($id);
        $saran->update($request->all());

        return redirect()->back()->with('success', 'Saran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Saran::destroy($id);
        return redirect()->back()->with('success', 'Saran berhasil dihapus!');
    }
}
