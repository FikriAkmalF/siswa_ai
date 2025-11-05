<?php

namespace App\Http\Controllers;

use App\Models\DataSiswa;
use Illuminate\Http\Request;

class UbahController extends Controller
{
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $siswa = DataSiswa::findOrFail($id);

        $siswa->nama = $request->nama;
        $siswa->akademik = $request->akademik;
        $siswa->presensi = $request->presensi;
        $siswa->kedisiplinan = $request->kedisiplinan;
        $siswa->prestasi = $request->prestasi;
        $siswa->kelas = $request->kelas;
        $siswa->akhwat_ikhwan = $request->akhwat_ikhwan;

        $siswa->save();

        return redirect()->route('data_siswa.index')->with('success', 'Data siswa berhasil diubah!');
    }
}