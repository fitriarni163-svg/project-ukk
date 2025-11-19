<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kritik;

class KritikController extends Controller
{
public function index()
{
    $kritiks = Kritik::all();
    return view('kritik', compact('kritiks'));
}


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kritik' => 'required|string',
        ]);

        Kritik::create($request->all());
        return redirect()->back()->with('success', 'Kritik berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kritik = Kritik::findOrFail($id);
        $kritik->update($request->all());
        return redirect()->back()->with('success', 'Kritik berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Kritik::destroy($id);
        return redirect()->back()->with('success', 'Kritik berhasil dihapus!');
    }
}
