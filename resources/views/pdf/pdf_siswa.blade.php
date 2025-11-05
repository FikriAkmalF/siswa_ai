<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">


    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Ancizar+Serif:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <title>Detail Prestasi Siswa</title>
    <style>
        body {
            font-family: "Ancizar Serif", serif;
            margin: 40px;
            /* Margin lebih besar dari tepi halaman */
            color: #333;
            line-height: 1.6;
        }

        .header-pdf {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #28a745;
            /* Garis bawah header */
        }

        .header-pdf img {
            width: 80px;
            /* Ukuran logo yang sesuai */
            height: auto;
            margin-bottom: 15px;
            /* Jarak antara logo dan teks */
        }

        .header-pdf h2 {
            font-size: 1.8em;
            /* Ukuran teks identitas */
            color: #28a745;
            margin: 0;
            line-height: 1.2;
        }

        h1 {
            text-align: center;
            color: #000000;
            margin-bottom: 40px;
            font-size: 2.2em;
            border-bottom: none;
            /* Hapus border-bottom dari h1 jika sudah ada di header-pdf */
            padding-bottom: 0;
        }

        /* Styles for the table */
        .siswa-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto 50px auto;
            max-width: 800px; /* Adjusted max-width to accommodate more columns */
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            overflow: hidden;
        }

        .siswa-table th,
        .siswa-table td {
            padding: 12px 15px;
            text-align: left;
            border: 1px solid #777; /* Light blue border for cells */
        }

        .siswa-table th {
            background-color: #92d050; /* Green color from your Excel example */
            color: black; /* Changed to black for better contrast on this green */
            font-weight: bold;
            font-size: 1.1em;
        }

        .siswa-table tbody tr {
            background-color: white; /* Ensure white background for data rows */
        }

        .siswa-table tbody tr:nth-child(even) {
            background-color: #f2f2f2; /* Light grey for even rows, optional for subtle striping */
        }

        .siswa-table tbody tr:hover {
            background-color: #e6f7ff; /* Highlight on hover */
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 60px;
            font-size: 0.95em;
            color: #777;
            text-align: center;
            border-top: 1px solid #e0e0e0;
            padding-top: 15px;
        }
    </style>
</head>

<body>
    <div class="header-pdf">
        <img src="{{ public_path('img/Logo-transparan-sdi.png') }}" alt="Logo Sekolah">
        <h2>Klasifikasi Prestasi Siswa SD Islam Annida</h2>
    </div>

    <h1>Detail Prestasi Siswa</h1>

    @if ($siswa)
        <table class="siswa-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Nilai Akademik</th>
                    <th>Nilai Presensi</th>
                    <th>Nilai Kedisiplinan</th>
                    <th>Prestasi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->akademik }}</td>
                    <td>{{ $siswa->presensi }}</td>
                    <td>{{ $siswa->kedisiplinan }}</td>
                    <td>{{ $siswa->prestasi }}</td>
                </tr>
            </tbody>
        </table>
    @else
        <p class="text-center">Data siswa tidak ditemukan.</p>
    @endif

    <div class="footer">
        <p>Laporan ini dibuat oleh Sistem Klasifikasi Prestasi Siswa.</p>
        <p>Tanggal: {{ date('d-m-Y') }}</p>
    </div>
</body>

</html>