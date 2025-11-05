<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataSiswa;
use PDF;

class SiswaController extends Controller
{
    // Method downloadPdf() yang mengunduh semua siswa jika masih dibutuhkan.
    // public function downloadPdf()
    // {
    //     $siswa = DataSiswa::select('nama')->get();
    //     $pdf = PDF::loadView('pdf.pdf_siswa', compact('siswa'));
    //     return $pdf->download('daftar_nama_siswa.pdf');
    // }

    // Method ini akan dipanggil dari form di prestasi.blade.php
    public function downloadPdfByName(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $namaSiswa = $request->input('nama');

        // Ambil data siswa yang namanya cocok
        $siswa = DataSiswa::where('nama', $namaSiswa)->first();

        if (!$siswa) {
            // Jika siswa tidak ditemukan, kembali ke halaman sebelumnya (prestasi.blade.php) dengan pesan error
            return redirect()->back()->with('error', 'Siswa dengan nama "' . $namaSiswa . '" tidak ditemukan.');
        }

        // Load view PDF dengan detail siswa yang ditemukan
        $pdf = PDF::loadView('pdf.pdf_siswa', compact('siswa'));

        // Unduh PDF dengan nama file yang spesifik
        return $pdf->download('prestasi_siswa_' . str_replace(' ', '_', $namaSiswa) . '.pdf');
    }

    public function index()
    {
        // Ambil semua data siswa dari database dengan paginasi, 10 data per halaman
        // Diperbaiki untuk menggunakan model 'Siswa'
        $siswas = DataSiswa::paginate(10);

        // Kirim data ke view 'data_siswa'
        return view('data_siswa', compact('siswas'));
    }
    // Method showSearchForm() tidak lagi diperlukan jika prosesnya langsung dari prestasi.blade.php
    // public function showSearchForm()
    // {
    //     return view('siswa.cari_siswa');
    // }
}