<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // file: resources/views/auth/login.blade.php
    }

    public function login(Request $request)
    {
        $request->validate([
            'nipp' => 'required',
            'password' => 'required',
        ]);

        // Ambil user berdasarkan nipp
        $user = User::where('nipp', $request->nipp)->first();

        // Cek apakah user ada dan passwordnya cocok (plaintext)
        if ($user && $request->password === $user->password) {
            Auth::login($user);
            session()->put('logged_nipp', $user->nipp);
          return redirect()->intended('dashboard')->with('success', 'Login berhasil! Selamat datang 👋');

        }

        return redirect()->route('login.form')->withErrors([
            'login' => 'NIPP atau Password salah.',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        session()->flush();
        return redirect()->route('login.form');
    }
}
