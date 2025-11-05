<?php

use App\Http\Controllers\CariController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\HapusController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\TambahController;
use App\Http\Controllers\UbahController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('prestasi');
});

Route::post('/siswa/download-pdf-by-name', [SiswaController::class, 'downloadPdfByName'])->name('siswa.download.by.name');

Route::get('/chatbot', function () {
    return view('chatbot');
});

Route::get('/pohon_keputusan', function () {
    return view('pohon_keputusan');
});

Route::post('/chatbot/send-message', [DatabaseController::class, 'sendMessageToGemini'])->name('chatbot.send');

// Rute untuk menampilkan form login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Rute untuk memproses data login
Route::post('/login', [LoginController::class, 'login']);

// Semua rute ini HANYA dapat diakses setelah user berhasil login
Route::middleware(['auth'])->group(function () {

// Rute untuk menampilkan halaman data_siswa
Route::get('/data_siswa', [SiswaController::class, 'index'])->name('data_siswa.index');

// Rute untuk Halaman Tambah Data Siswa (diarahkan ke TambahController)
Route::get('/data_siswa/tambah', [TambahController::class, 'create'])->name('data_siswa.tambah');
Route::post('/data_siswa/simpan', [TambahController::class, 'store'])->name('data_siswa.simpan');

// Rute untuk Hapus Data Siswa sesuai (id)
Route::delete('/data_siswa/{id}', [HapusController::class, 'destroy'])->name('data_siswa.hapus');

// Rute untuk Ubah Data Siswa sesuai (id)
Route::put('/data_siswa/{id}', [UbahController::class, 'update'])->name('data_siswa.ubah');

// Rute untuk Pencarian
Route::get('/data_siswa/cari', [CariController::class, 'cari'])->name('data_siswa.cari');
});

// Route untuk Logout
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');