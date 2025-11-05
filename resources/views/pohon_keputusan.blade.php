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
    <title>Pohon Keputusan</title>

    <style>
        .main-content {
            min-height: calc(100vh - 100px);
        }

        .main-title {
            text-align: center;
            color: #1e8449;
            font-size: 2.2em;
            line-height: 1.3;
        }

        .decision-tree-display {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 30px;
            font-family: monospace;
            white-space: pre-wrap;
            color: #333;
        }

        footer {
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            background-color: #f1f1f1;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="container main-content">
        <h2 class="main-title">Pohon Keputusan <br> Klasifikasi Prestasi Siswa SD Islam Annida</h2>

        <div class="mb-4">
            <a href="/" class="btn btn-primary">Kembali ke Halaman Prestasi</a>
        </div>

        <div class="decision-tree-display">
<pre>
if Kedisiplinan == "tidak disiplin":
    Prestasi = "Tidak"

if Kedisiplinan == "disiplin" and Akademik == "sedang":
    Prestasi = "Berprestasi"

if Kedisiplinan == "disiplin" and Akademik == "rendah":
    Prestasi = "Tidak"

if Kedisiplinan == "disiplin" and Akademik == "tinggi" and Presensi == "baik":
    Prestasi = "Berprestasi"

if Kedisiplinan == "disiplin" and Akademik == "tinggi" and Presensi == "cukup":
    Prestasi = "Berprestasi"

if Kedisiplinan == "disiplin" and Akademik == "tinggi" and Presensi == "kurang":
    Prestasi = "Tidak"
</pre>
        </div>
    </div>

    <footer>
        <p>© 2025 Sistem Klasifikasi Prestasi Siswa Sekolah Dasar. Copyright Rin Exparini</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
