<?php

namespace App\Http\Controllers;

use App\Models\IdeSiswa;
use App\Models\Kritik;
use App\Models\Saran;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil jumlah data dari database
        $data = [
            'totalIde'      => IdeSiswa::count(),
            'totalKritik'   => Kritik::count(),
            'totalSaran'    => Saran::count(),
            'totalKategori' => Kategori::count(),
        ];

       return view('dashboard', [
    'totalIde'      => IdeSiswa::count(),
    'totalKritik'   => Kritik::count(),
    'totalSaran'    => Saran::count(),
    'totalKategori' => Kategori::count(),
]);

    }
}
