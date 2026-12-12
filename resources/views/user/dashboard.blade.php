<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Sistem Informasi Barang Hilang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #19376D;">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('user.dashboard') }}">
            Sistem Informasi Barang Hilang
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-white">
                Halo, {{ Auth::user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">
                    Logout
                </button>
            </form>
        </div>

    </div>
</nav>

<!-- Konten Dashboard -->
<div class="container py-5">

    <div class="p-4 bg-white rounded shadow-sm">

        <h3>Selamat Datang, {{ Auth::user()->name }}!</h3>

        <p class="text-muted">
            Selamat datang di halaman pengguna Sistem Informasi Barang Hilang.
        </p>

        <hr>

        <h5>Menu Pengguna</h5>

        <p>
            Melalui halaman ini, kamu dapat melihat barang yang ditemukan,
            melaporkan barang yang hilang, dan melihat riwayat laporan.
        </p>

        <div class="d-flex gap-2 flex-wrap">

            <a href="{{ route('pengunjung.index') }}" class="btn btn-primary">
                Lihat Daftar Barang
            </a>

            <a href="{{ route('user.laporan.create') }}" class="btn btn-success">
                Buat Laporan Kehilangan
            </a>

            <a href="{{ route('user.laporan.index') }}" class="btn btn-outline-primary">
                Riwayat Laporan Saya
            </a>

        </div>

    </div>

</div>

</body>
</html>
