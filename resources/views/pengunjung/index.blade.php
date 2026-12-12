<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda - Sistem Informasi Barang Hilang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #212529;
            position: relative;
            z-index: 1000;
        }

        .navbar .container,
        .navbar-collapse,
        .navbar-nav,
        .nav-item,
        .nav-link {
            position: relative;
            z-index: 1001;
        }

        .nav-link {
            cursor: pointer;
        }

        .hero {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            padding: 75px 20px;
            text-align: center;
        }

        .hero h1 {
            font-weight: bold;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 17px;
        }

        .info-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .barang-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            height: 100%;
            overflow: hidden;
        }

        .barang-card .card-body {
            padding: 20px;
        }

        .foto-barang {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background-color: #e9ecef;
        }

        .footer {
            background-color: #212529;
            color: white;
            padding: 25px;
            margin-top: 60px;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                Barang Hilang
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#daftar-barang">Informasi Barang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link position-relative"
                            href="{{ route('login') }}"
                            style="z-index: 1002; cursor: pointer;">
                            Login Admin
                        </a>
                    </li>

                    <!-- Menu tambahan khusus User yang sudah login -->
                    @auth
                        @if (Auth::user()->role === 'user')

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('user.laporan.create') }}">
                                    Lapor Kehilangan
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('user.laporan.index') }}">
                                    Riwayat Laporan
                                </a>
                            </li>

                        @endif
                    @endauth

                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <h1>Sistem Informasi Barang Hilang</h1>

            <p>
                Temukan informasi barang hilang dan barang ditemukan
                dengan mudah melalui website ini.
            </p>

            <a href="#daftar-barang" class="btn btn-light btn-lg mt-3">
                Lihat Informasi Barang
            </a>
        </div>
    </section>

    <div class="container my-5">

        <!-- Informasi Jumlah Barang -->
        <div class="row g-4 mb-5">

            <div class="col-md-4">
                <div class="card info-card text-center">
                    <div class="card-body">
                        <i class="fas fa-box fa-2x text-primary mb-3"></i>
                        <h3>{{ $total }}</h3>
                        <p class="text-muted mb-0">Total Barang</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card info-card text-center">
                    <div class="card-body">
                        <i class="fas fa-search fa-2x text-warning mb-3"></i>
                        <h3>{{ $belumDitemukan }}</h3>
                        <p class="text-muted mb-0">Belum Ditemukan</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card info-card text-center">
                    <div class="card-body">
                        <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                        <h3>{{ $ditemukan }}</h3>
                        <p class="text-muted mb-0">Sudah Ditemukan</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Daftar Barang -->
        <section id="daftar-barang">

            <div class="text-center mb-4">
                <h2>Informasi Barang</h2>
                <p class="text-muted">
                    Cari informasi barang berdasarkan nama, kategori, atau lokasi.
                </p>
            </div>

            <!-- Search -->
            <form action="{{ url('/') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text"
                        name="keyword"
                        class="form-control"
                        value="{{ $keyword ?? '' }}"
                        placeholder="Cari nama barang, kategori, atau lokasi...">

                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>

            @if ($keyword)
                <div class="alert alert-info">
                    Hasil pencarian untuk:
                    <strong>{{ $keyword }}</strong>

                    <a href="{{ url('/') }}" class="ms-2">
                        Tampilkan semua
                    </a>
                </div>
            @endif

            <div class="row g-4">

                @forelse ($barangs as $barang)

                    <div class="col-md-6 col-lg-4">

                        <div class="card barang-card">

                            <!-- Foto Barang -->
                            @if ($barang->foto)
                                <img src="{{ asset('storage/' . $barang->foto) }}"
                                    class="foto-barang"
                                    alt="Foto {{ $barang->nama_barang }}">
                            @else
                                <div class="foto-barang d-flex align-items-center justify-content-center">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <p class="mb-0">Foto belum tersedia</p>
                                    </div>
                                </div>
                            @endif

                            <div class="card-body">

                                <h5 class="card-title fw-bold">
                                    {{ $barang->nama_barang }}
                                </h5>

                                <p class="mb-2">
                                    <i class="fas fa-tag text-primary me-2"></i>
                                    {{ $barang->kategori }}
                                </p>

                                <p class="mb-2">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                    {{ $barang->lokasi }}
                                </p>

                                <p class="mb-2">
                                    <i class="fas fa-calendar text-secondary me-2"></i>
                                    {{ \Carbon\Carbon::parse($barang->tanggal)->format('d/m/Y') }}
                                </p>

                                <p class="mb-3">
                                    {{ $barang->keterangan }}
                                </p>

                                @if ($barang->status == 'Ditemukan')
                                    <span class="badge bg-success">
                                        Sudah Ditemukan
                                    </span>
                                @elseif ($barang->status == 'Belum Ditemukan')
                                    <span class="badge bg-warning text-dark">
                                        Belum Ditemukan
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Belum Diambil
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="col-12">
                        <div class="alert alert-warning text-center">
                            Belum ada informasi barang yang tersedia.
                        </div>
                    </div>

                @endforelse

            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0">
                &copy; 2026 Sistem Informasi Barang Hilang.
                All Rights Reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>