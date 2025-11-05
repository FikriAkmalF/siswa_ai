<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataSiswa;

class TambahController extends Controller
{
    /**
     * Menampilkan halaman form untuk menambah data siswa.
     */
    public function create()
    {
        return view('tambah-data');
    }

    /**
     * Menyimpan data siswa baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'nama'          => 'required|string|max:255',
            'akademik'      => 'required|string|max:255',
            'presensi'      => 'required|string|max:255',
            'kedisiplinan'  => 'required|string|max:255',
            'prestasi'      => 'nullable|string|max:255',
            'kelas'      => 'nullable|string|max:255',
            'akhwat_ikhwan'      => 'nullable|string|max:255',
        ]);

        // Membuat instance model DataSiswa dan menyimpan data
        DataSiswa::create($request->all());

        // Mengarahkan kembali ke halaman daftar siswa dengan pesan sukses
        return redirect()->route('data_siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }
}