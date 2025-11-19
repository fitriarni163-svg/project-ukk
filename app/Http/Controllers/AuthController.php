<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('login'); // pastikan file ini: resources/views/login.blade.php
    }

    // Proses login manual
    public function login(Request $request)
    {
        // Validasi form
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Cek username dan password manual
        if ($request->username === 'admin' && $request->password === '12345') {
            // Simpan username di session
            $request->session()->put('username', $request->username);

            // Arahkan ke dashboard
            return redirect()->route('dashboard');
        }

        // Jika salah
        return back()->withErrors([
            'login_error' => 'Username atau password salah!',
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->forget('username');
        return redirect()->route('login.form');
    }
}
