<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Icon --}}
    <link rel="icon" type="image/png" href="{{ asset('img/Logo-transparan-sdi.png') }}">

    <title>Login</title>
    <style>
        /* Gaya tambahan untuk membatasi ukuran logo */
        .login-logo {
            max-height: 50px;
            width: auto;
        }

        /* CSS KHUSUS UNTUK TOMBOL LOGIN */
        .btn-custom-success {
            /* Warna latar belakang dan border diset ke #28a745 */
            background-color: #28a745;
            border-color: #28a745;
            /* Tombol dibuat penuh lebar (full-width) */
            width: 100%;
        }

        .btn-custom-success:hover {
            /* Efek hover (warna sedikit lebih gelap) */
            background-color: #218838;
            border-color: #1e7e34;
        }

        /* CSS BARU untuk membuat konten berada di tengah vertikal */
        html,
        body {
            height: 100%;
        }

        /* Tambahan: Pastikan body memiliki tinggi minimal 100vh untuk centering */
        body {
            min-height: 100vh;
            /* Tambahkan background warna hijau muda sesuai gambar referensi */
            background-color: #f0fff0;
        }

        /* CSS untuk teks "Login" di header card (warna hijau) */
        .card-title-login {
            color: #28a745;
            /* Warna hijau success */
            font-size: 1.5rem;
            /* Sesuaikan ukuran font */
            font-weight: bold;
        }
    </style>
</head>

{{-- Menggunakan min-vh-100 dan d-flex align-items-center untuk centering --}}

<body class="d-flex align-items-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                {{-- Card menggunakan styling default Bootstrap dengan bayangan besar (shadow-lg) --}}
                <div class="card shadow-lg">

                    {{-- PERBAIKAN HEADER: Ganti gambar dengan teks "Login" sesuai referensi --}}
                    <div class="card-header text-center border-0">
                        <img src="{{ asset('img/Logo-transparan-sdi.png') }}" alt="Logo Sekolah"
                            style="width: 50px; margin-right: 10px;">
                        {{-- <span class="card-title-login">Login</span> --}}
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="nama" class="form-label">Username:</label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                    id="nama" name="nama" value="{{ old('nama') }}" required autofocus
                                    placeholder="Username">
                                @error('nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password:</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" required placeholder="Password">
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                {{-- PERBAIKAN TOMBOL: Menggunakan class kustom yang sudah Anda buat --}}
                                <button type="submit" class="btn btn-custom-success text-white">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success_login'))
        <script>
            // Ambil pesan dari session flash 'success_login'
            const successMessage = "{{ session('success_login') }}";

            Swal.fire({
                // Ganti 'success_login' dengan judul yang lebih baik jika perlu
                title: "Login Berhasil!",
                text: successMessage,
                icon: "success", // Gunakan ikon 'success'
                confirmButtonText: "OK",
                draggable: true,
                timer: 3000, // Opsional: tutup setelah 3 detik
                timerProgressBar: true
            });
        </script>
    @endif

    {{-- Script Gagal: Sudah benar, akan muncul jika ada error validasi/otentikasi --}}
    @if ($errors->any())
        <script>
            const errorMessage = "{!! $errors->first() !!}";

            Swal.fire({
                title: "Login Gagal!",
                text: errorMessage,
                icon: "error",
                draggable: true
            });
        </script>
    @endif

    @if (session('success_logout'))
        <script>
            Swal.fire({
                title: "Logout Berhasil!",
                text: "{{ session('success_logout') }}",
                icon: "success",
                confirmButtonText: "OK",
                draggable: true
            });
        </script>
    @endif

</body>

</html>
