<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        // 2. Langsung arahkan ke dashboard (Simulasi login berhasil)
        return redirect()->route('dashboard');
    }

    // Proses logout
    public function logout()
    {
        return redirect()->route('login');
    }
}