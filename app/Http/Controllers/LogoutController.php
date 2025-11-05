<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Menangani proses logout pengguna.
     * Setelah logout, pengguna diarahkan ke halaman utama dengan notifikasi Sweet Alert.
     */
    public function logout(Request $request)
    {
        // 1. Lakukan proses logout
        Auth::logout();

        // 2. Hapus semua data session dan buat session ID baru (keamanan)
        $request->session()->invalidate();

        // 3. Regenerasi token CSRF (keamanan)
        $request->session()->regenerateToken();

        // 4. Redirect ke halaman login (diasumsikan route utama '/') 
        //    sambil mengirimkan flash session 'success_logout'
        return redirect('/login')->with('success_logout', 'Anda telah berhasil logout!');
    }
}