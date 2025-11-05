<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ancizar+Serif:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('img/Logo-transparan-sdi.png') }}">
    <link rel="stylesheet" href="css/style.css">
    <title>Klasifikasi Prestasi Siswa</title>

    <style>
        /* Gaya khusus untuk form PDF agar tidak merusak layout asli */
        .pdf-download-form-container {
            margin-top: 30px;
            /* Memberi jarak dari elemen di atasnya */
            padding: 20px;
            background-color: #f8f9fa;
            /* Warna latar belakang netral */
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            /* Batasi lebar form */
            margin-left: auto;
            margin-right: auto;
        }

        /* Untuk memberi jarak antara tombol Cek Sekarang dan form PDF */
        .cta-button+.pdf-download-form-container {
            margin-top: 40px;
            /* Jarak yang lebih besar setelah cta-button */
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow fixed-top" style="background-color: #28a745;">
        <div class="container-fluid">
            {{-- <a class="navbar-brand" href="#"> --}}
                <img src="{{ asset('img/Logo-transparan-sdi.png') }}" alt="Logo Sekolah"
                    style="width: 50px; margin-right: 10px;">
                Klasifikasi Prestasi Siswa SD Islam Annida
            {{-- </a> --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang-sistem">Tentang Sistem</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cara-kerja">Cara Kerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/chatbot">Cek Sekarang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/data_siswa">Kelola Data Siswa</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="tentang-sistem" class="container mt-4">
        <h2>Tentang Sistem</h2>
        <p>Selamat datang di Sistem Klasifikasi Prestasi Siswa SD Islam Annida, Solusi Inovatif untuk Klasifikasi
            Prestasi Siswa SD Menggunakan Algoritma C4.5 dan Gemini. Sistem kami membantu mengidentifikasi potensi
            penurunan prestasi siswa, memastikan tindakan pendampingan yang tepat dan mendukung pencapaian hasil belajar
            yang optimal.</p>
    </section>

    <section class="container">
        <h2>Fitur Utama</h2>
        <ul>
            <li><strong>Prediksi Akurat:</strong> Menggunakan algoritma C4.5 untuk menganalisis data dan
                mengklasifikasikan kemungkinan tingkat prestasi siswa.</li>
            <li><strong>Bantuan AI:</strong> Gemini memberikan wawasan dan rekomendasi berdasarkan hasil klasifikasi
                untuk membantu meningkatkan kualitas pembelajaran</li>
            <li><strong>Antarmuka Intuitif:</strong> Desain yang ramah pengguna untuk memudahkan input data siswa dan
                menampilkan hasil klasifikasi secara informatif.</li>
            <li><strong>Laporan Detail:</strong> Menghasilkan laporan lengkap mengenai klasifikasi prestasi siswa dan
                strategi pendampingan yang sesuai.</li>
            <li><strong>Keamanan Data:</strong> Menjamin perlindungan data pendidikan dengan protokol keamanan yang
                kuat.</li>
        </ul>
    </section>

    <section id="cara-kerja" class="container">
        <h2>Cara Kerja</h2>
        <ol>
            <li><strong>Pengumpulan Data:</strong> Masukkan data terkait Prestasi Siswa ke dalam sistem.</li>
            <li><strong>Proses Prediksi:</strong> Algoritma C4.5 menganalisis data untuk mengklasifikasikan kemungkinan
                prestasi siswa.</li>
            <li><strong>Interaksi AI:</strong> Gemini memberikan penjelasan dan saran untuk mengelola risiko yang
                teridentifikasi.</li>
            <li><strong>Generasi Laporan:</strong> Terima laporan terperinci mengenai Klasifikasi dan tindakan yang
                direkomendasikan.</li>
        </ol>
    </section>

    <section class="container text-center">
        <h2>Mulai Sekarang</h2>
        <p>Ambil langkah proaktif dalam mendukung perkembangan akademik siswa Anda. Cobalah Sistem Klasifikasi Prestasi
            Siswa kami hari ini dan tetaplah di depan potensi masalah dalam pencapaian belajar.</p>

        <a href="/chatbot" class="cta-button">Cek Sekarang</a>

        {{-- Menampilkan pesan error atau sukses dari controller --}}
        @if(session('error'))
        <div class="alert alert-danger mb-3 mt-4" role="alert"> {{-- Tambah mt-4 untuk jarak --}}
            {{ session('error') }}
        </div>
        @endif
        @if(session('success'))
        <div class="alert alert-success mb-3 mt-4" role="alert"> {{-- Tambah mt-4 untuk jarak --}}
            {{ session('success') }}
        </div>
        @endif

        {{-- Form untuk memasukkan nama siswa dan langsung mengunduh PDF --}}
        <div class="pdf-download-form-container">
            <h4 class="mb-3">Unduh Laporan Prestasi Siswa (PDF)</h4>
            <form action="{{ route('siswa.download.by.name') }}" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Masukkan nama siswa..."
                        aria-label="Nama Siswa" name="nama" required>
                    <button class="btn btn-primary" type="submit">Unduh PDF</button>
                </div>
                <small class="form-text text-muted">Ketik nama lengkap siswa dan tekan tombol untuk mengunduh laporan
                    detail prestasi.</small>
            </form>
        </div>
        
        <a href="/pohon_keputusan" class="cta-button mt-3">Lihat Pohon Keputusan</a>

    </section>
    <footer>
        <p>© 2025 Sistem Klasifikasi Prestasi Siswa Sekolah Dasar. Copyright Rin Exparini</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>