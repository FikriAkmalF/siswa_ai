<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    {{-- Icon --}}
    <link rel="icon" type="image/png" href="{{ asset('img/Logo-transparan-sdi.png') }}">
    <title>Data Siswa</title>
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 100px;
        }

        /* Style untuk tabel dengan garis */
        .table-bordered-custom th,
        .table-bordered-custom td {
            border: 1px solid #dee2e6;
        }

        .table-bordered-custom th:last-child,
        .table-bordered-custom td:last-child {
            width: 1%;
            white-space: nowrap;
        }

        /* CSS kustom untuk memberikan jarak antar tombol di SweetAlert */
        .swal2-actions .swal2-cancel {
            margin-right: 10px;
            /* Atur jarak sesuai keinginan Anda */
        }

        /* CSS kustom untuk merampingkan kolom Aksi */
        .action-buttons .btn {
            padding: 0.375rem 0.5rem;
            /* Mengurangi padding tombol */
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow fixed-top" style="background-color: #28a745;">
        <div class="container-fluid">
            {{-- <a class="navbar-brand" href="#"> --}}
            <img src="{{ asset('img/Logo-transparan-sdi.png') }}" alt="Logo Sekolah"
                style="width: 50px; margin-right: 10px;">
            <h5 class="text-white">Klasifikasi Prestasi Siswa SD Islam Annida</h5>
            {{-- </a> --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    {{-- TOMBOL LOGOUT BARU --}}
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                    </li>
                    {{-- FORM TERSEMBUNYI UNTUK LOGOUT (POST request) --}}
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    {{-- AKHIR TOMBOL LOGOUT --}}
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Daftar Data Siswa</h2>
            <div class="d-flex">
                <form action="{{ route('data_siswa.cari') }}" method="GET" class="me-2">
                    <div class="input-group">
                        <input type="text" name="search_query" class="form-control" placeholder="Cari Nama Siswa..."
                            value="{{ request('search_query') }}">
                        <button class="btn btn-primary" type="submit">Cari</button>
                    </div>
                </form>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
                    Tambah Data Siswa
                </button>
            </div>
        </div>

        @if ($siswas->isEmpty())
            <div class="alert alert-danger" role="alert">
                Tidak ada data siswa yang tersedia.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered-custom shadow-sm">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Akademik</th>
                            <th scope="col">Presensi</th>
                            <th scope="col">Kedisiplinan</th>
                            <th scope="col">Prestasi</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Akhwat/Ikhwan</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswas as $siswa)
                            <tr>
                                <td>{{ $siswa->id }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->akademik }}</td>
                                <td>{{ $siswa->presensi }}</td>
                                <td>{{ $siswa->kedisiplinan }}</td>
                                <td>{{ $siswa->prestasi }}</td>
                                <td>{{ $siswa->kelas }}</td>
                                <td>{{ $siswa->akhwat_ikhwan }}</td>
                                <td>
                                    <div class="d-flex action-buttons">
                                        <button class="btn btn-warning btn-sm text-white me-1" data-bs-toggle="modal"
                                            data-bs-target="#ubahDataModal"
                                            onclick="fillEditForm({{ $siswa->id }}, '{{ $siswa->nama }}', '{{ $siswa->akademik }}', '{{ $siswa->presensi }}', '{{ $siswa->kedisiplinan }}', '{{ $siswa->prestasi }}', '{{ $siswa->kelas }}', '{{ $siswa->akhwat_ikhwan }}')">
                                            Ubah
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                            onclick="confirmDelete({{ $siswa->id }})">Hapus</button>
                                        <form id="delete-form-{{ $siswa->id }}"
                                            action="{{ route('data_siswa.hapus', $siswa->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $siswas->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahDataModalLabel">Form Tambah Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('data_siswa.simpan') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="akademik" class="form-label">Akademik</label>
                            <input type="text" class="form-control" id="akademik" name="akademik" required>
                        </div>
                        <div class="mb-3">
                            <label for="presensi" class="form-label">Presensi</label>
                            <input type="text" class="form-control" id="presensi" name="presensi" required>
                        </div>
                        <div class="mb-3">
                            <label for="kedisiplinan" class="form-label">Kedisiplinan</label>
                            <input type="text" class="form-control" id="kedisiplinan" name="kedisiplinan"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="prestasi" class="form-label">Prestasi</label>
                            <input type="text" class="form-control" id="prestasi" name="prestasi">
                        </div>
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas</label>
                            <select class="form-control" id="kelas" name="kelas">
                                <option value="" disabled selected>Pilih Kelas</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="akhwat_ikhwan" class="form-label">Akhwat/Ikhwan</label>
                            <select class="form-control" id="akhwat_ikhwan" name="akhwat_ikhwan">
                                <option value="" disabled selected>Pilih Akhwat/Ikhwan</option>
                                <option value="Akhwat">Akhwat</option>
                                <option value="Ikhwan">Ikhwan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="ubahDataModal" tabindex="-1" aria-labelledby="ubahDataModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ubahDataModalLabel">Form Ubah Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="edit_nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_akademik" class="form-label">Akademik</label>
                            <input type="text" class="form-control" id="edit_akademik" name="akademik" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_presensi" class="form-label">Presensi</label>
                            <input type="text" class="form-control" id="edit_presensi" name="presensi" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_kedisiplinan" class="form-label">Kedisiplinan</label>
                            <input type="text" class="form-control" id="edit_kedisiplinan" name="kedisiplinan"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_prestasi" class="form-label">Prestasi</label>
                            <input type="text" class="form-control" id="edit_prestasi" name="prestasi">
                        </div>
                        <div class="mb-3">
                            <label for="edit_kelas" class="form-label">Kelas</label>
                            <select class="form-control" id="edit_kelas" name="kelas">
                                <option value="" disabled selected>Pilih Kelas</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_akhwat_ikhwan" class="form-label">Akhwat/Ikhwan</label>
                            <select class="form-control" id="edit_akhwat_ikhwan" name="akhwat_ikhwan">
                                <option value="" disabled>Pilih</option>
                                <option value="Akhwat">Akhwat</option>
                                <option value="Ikhwan">Ikhwan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" onclick="confirmUpdate()">Simpan
                            Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Script untuk notifikasi CRUD/lainnya --}}
    @if (session('success'))
        <script>
            Swal.fire({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
                draggable: true
            });
        </script>
    @endif

    {{-- Script untuk notifikasi Login Berhasil (SUDAH BENAR) --}}
    @if (session('success_login'))
        <script>
            // Ambil pesan dari session flash 'success_login'
            const successMessage = "{{ session('success_login') }}";

            Swal.fire({
                title: "Login Berhasil!",
                text: successMessage,
                icon: "success", // Gunakan ikon 'success'
                // confirmButtonText: "OK",
                draggable: true,
                timer: 3500, // Notifikasi akan hilang setelah 3.5 detik
                timerProgressBar: true
            });
        </script>
    @endif

    <script>
        function fillEditForm(id, nama, akademik, presensi, kedisiplinan, prestasi, kelas, akhwat_ikhwan) {
            document.getElementById('editForm').action = `{{ url('data_siswa') }}/${id}`;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_akademik').value = akademik;
            document.getElementById('edit_presensi').value = presensi;
            document.getElementById('edit_kedisiplinan').value = kedisiplinan;
            document.getElementById('edit_prestasi').value = prestasi;
            document.getElementById('edit_kelas').value = kelas;
            document.getElementById('edit_akhwat_ikhwan').value = akhwat_ikhwan;
        }

        function confirmDelete(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger swal2-cancel"
                },
                buttonsStyling: false
            });

            swalWithBootstrapButtons.fire({
                title: "Anda yakin?",
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batalkan",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                } else if (
                    /* Read more about handling dismissals below */
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                    swalWithBootstrapButtons.fire({
                        title: "Dibatalkan",
                        text: "Data Anda aman :)",
                        icon: "error"
                    });
                }
            });
        }

        function confirmUpdate() {
            Swal.fire({
                title: "Apa Anda yakin mengubahnya?",
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: "Simpan",
                denyButtonText: `Batalkan`
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    document.getElementById('editForm').submit();
                } else if (result.isDenied) {
                    Swal.fire("Perubahan dibatalkan", "", "info");
                }
            });
        }
    </script>
</body>

</html>
