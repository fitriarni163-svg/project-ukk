<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Middleware agar halaman ini hanya untuk user yang login
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('is_login')) {
                return redirect()->route('login');
            }
            return $next($request);
        });
    }

    // Halaman dashboard
    public function index()
    {
        return view('home'); // resources/views/dashboard.blade.php
    }

    // Halaman profil
    public function profil()
    {
        return view('profil'); // resources/views/profil.blade.php
    }

    // Halaman pegawai
    public function pegawai()
    {
        return view('pegawai'); // resources/views/pegawai.blade.php
    }
}
