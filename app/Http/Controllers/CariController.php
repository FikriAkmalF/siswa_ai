<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataSiswa;

class CariController extends Controller
{
    /**
     * Handle the search request.
     */
    public function cari(Request $request)
    {
        // Ambil nilai dari input pencarian
        $searchQuery = $request->input('search_query');
        
        // Lakukan pencarian di database berdasarkan nama yang mirip
        $siswas = DataSiswa::where('nama', 'like', "%{$searchQuery}%")
                           ->paginate(10); // Paginate the results

        // Kirim hasil pencarian kembali ke view data_siswa
        return view('data_siswa', compact('siswas'));
    }
}