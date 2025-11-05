<?php

namespace App\Http\Controllers;

use App\Models\DataSiswa;
use Illuminate\Http\Request;

class HapusController extends Controller
{
    /**
     * Menghapus data siswa berdasarkan ID.
     */
    public function destroy($id)
    {
        $siswa = DataSiswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('data_siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}