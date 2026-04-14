<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Tampilkan Halaman Signup
    public function showSignup()
    {
        return view('auth.signup');
    }

    // 2. Proses Simpan Data Signup
    public function processSignup(Request $request)
    {
     
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ], [
            'email.unique' => 'Pengguna sudah terdaftar, silahkan Login.',
            'email.email' => 'Format email tidak valid.',
            'password.min' => 'Password minimal harus 6 karakter.',
        ]);


        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // 3. Tampilkan Halaman Login
    public function showLogin()
    {
        return view('auth.login');
    }

   
    public function processLogin(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required',
            'password' => 'required',
        ]);

        
        $credentials = [
            'name' => $request->name, 
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        // Jika Gagal
        return back()->withErrors([
            'login_error' => 'Username atau Password salah!',
        ])->onlyInput('name');
    }

    // 5. Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}