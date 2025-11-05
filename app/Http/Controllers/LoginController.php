<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Definisikan kolom yang digunakan untuk login (WAJIB: bukan email).
     * Kolom yang digunakan adalah 'nama'.
     */
    public function username()
    {
        return 'nama';
    }
    
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        // Pastikan Anda memiliki view 'auth.login'
        return view('auth.login'); 
    }

/**
     * Proses login: Membedakan error Nama vs Password
     */
    public function login(Request $request)
    {
        // Pastikan validasi dasar dilakukan
        $credentials = $request->validate([
            'nama' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // 1. Cek apakah pengguna (berdasarkan 'nama') ada di database.
        $user = User::where('nama', $credentials['nama'])->first();

        if (!$user) {
            // Jika NAMA tidak ditemukan
            return back()->withErrors([
                // Kita gunakan error 'nama' agar SweetAlert bisa dipicu,
                // dan pesan error muncul di bawah field nama.
                'nama' => 'Nama pengguna tidak terdaftar.', 
            ])->onlyInput('nama'); 
        }

        // 2. Jika nama ada, coba otentikasi (membandingkan password).
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // PENTING: Login Berhasil. SweetAlert akan muncul di halaman /data_siswa
            return redirect()->intended('data_siswa')->with('success_login', 'Selamat datang!');
        }

        // 3. Jika otentikasi gagal di Auth::attempt (berarti password salah)
        return back()->withErrors([
            // Kita gunakan error 'password'
            'password' => 'Password yang Anda masukkan salah.', 
        ])->onlyInput('nama', 'password'); // Pertahankan input 'nama' agar tidak hilang
    }
}