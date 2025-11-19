<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IdeSiswa;

class IdeSiswaController extends Controller
{
    public function index()
    {
        $ideSiswa = IdeSiswa::all();
      return view('ide-siswa', compact('ideSiswa'));


    }

    public function store(Request $request)
    {
        IdeSiswa::create($request->all());
        return redirect()->back()->with('success', 'Ide berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $data = IdeSiswa::findOrFail($id);
        $data->update($request->all());
        return redirect()->back()->with('success', 'Ide berhasil diperbarui');
    }

    public function destroy($id)
    {
        $data = IdeSiswa::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'Ide berhasil dihapus');
    }
}
