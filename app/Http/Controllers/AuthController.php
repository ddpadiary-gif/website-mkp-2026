<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Menampilkan Form Login
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect('/admin/pendaftar');
        }
        return view('auth.login');
    }

    // 2. Memproses Akun Admin (Login)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/pendaftar');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah!',
        ])->onlyInput('email');
    }

    // 3. Keluar Sistem (Logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil keluar dari sistem admin.');
    }
}
