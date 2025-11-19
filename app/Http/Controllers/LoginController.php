<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // 🔹 Tampilkan halaman login
    public function showLoginForm()
    {
        return view('login'); // resources/views/login.blade.php
    }

    // 🔹 Proses login
    public function authenticate(Request $request)
    {
        // Pastikan mengambil username dan password, bukan hanya username!
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Cek role user dan arahkan sesuai peran
            if ($user->role === 'admin') {
                return redirect()->route('admin.index');
            } else {
                return redirect()->route('ide-siswa.index');
            }
        }

        // Jika gagal login
        return back()->withErrors([
            'login_error' => 'Username atau password salah.',
        ])->withInput($request->only('username'));
    }

    // 🔹 Logout user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah logout.');
    }
}
