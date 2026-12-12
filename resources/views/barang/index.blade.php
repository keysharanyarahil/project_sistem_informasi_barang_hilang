<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <title
    
    >Dashboard - Sistem Informasi Barang Hilang
</title>

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous">
    </script>

</head>
<body 
class="sb-nav-fixed">

    <!-- Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">

        <a class="navbar-brand ps-3" href="{{ route('barang.index') }}">
            Sistem Barang Hilang
        </a>

        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0"
            id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Search -->
        <form action="{{ route('barang.index') }}" method="GET"
            class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">

            <div class="input-group">
                <input
                    class="form-control"
                    type="text"
                    name="keyword"
                    value="{{ $keyword ?? '' }}"
                    placeholder="Cari nama, kategori, atau lokasi..."
                />

                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>

        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown"
                    href="#" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user fa-fw"></i>
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    <!-- DIUBAH: sebelumnya href="#" -->
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                    <li><a class="dropdown-item" href="#">Pengaturan</a></li>
                    <li><hr class="dropdown-divider" /></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">

        <!-- Sidebar -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">

                <div class="sb-sidenav-menu">
                    <div class="nav">

                        <div class="sb-sidenav-menu-heading">Menu Utama</div>

                        <a class="nav-link active" href="{{ route('barang.index') }}">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            Dashboard
                        </a>

                        <a class="nav-link" href="#datatablesSimple">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-box"></i>
                            </div>
                            Data Barang
                        </a>

                        <!-- Menu Barang Hilang -->
                        <a class="nav-link" href="{{ route('admin.barang-hilang.index') }}">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            Barang Hilang
                        </a>

                        <!-- Menu Barang Ditemukan -->
                        <a class="nav-link" href="{{ route('admin.barang-ditemukan.index') }}">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            Barang Ditemukan
                        </a>

                        <div class="sb-sidenav-menu-heading">Lainnya</div>

                        <!-- DIUBAH: sebelumnya href="#" -->
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            Profil Admin
                        </a>

                    </div>
                </div>

                <div class="sb-sidenav-footer">
                    <div class="small">Login sebagai:</div>
                    Administrator
                </div>

            </nav>
        </div>

        <!-- Konten Utama -->
        <div id="layoutSidenav_content">

            <main>
                <div class="container-fluid px-4">

                    <h1 class="mt-4">Dashboard</h1>

                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">
                            Sistem Informasi Barang Hilang
                        </li>
                    </ol>

                    <!-- Empat Card -->
                    <div class="row">

                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-primary text-white mb-4">
                                <div class="card-body">
                                    <h3>{{ $total }}</h3>
                                    Barang Hilang
                                </div>
                                <div class="card-footer">
                                    <span class="small text-white">
                                        Total barang hilang
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-warning text-white mb-4">
                                <div class="card-body">
                                    <h3>{{ $belumDitemukan }}</h3>
                                    Belum Ditemukan
                                </div>
                                <div class="card-footer">
                                    <span class="small text-white">
                                        Menunggu pencarian
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-success text-white mb-4">
                                <div class="card-body">
                                    <h3>{{ $ditemukan }}</h3>
                                    Sudah Ditemukan
                                </div>
                                <div class="card-footer">
                                    <span class="small text-white">
                                        Berhasil ditemukan
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-danger text-white mb-4">
                                <div class="card-body">
                                    <h3>{{ $belumDiambil }}</h3>
                                    Belum Diambil
                                </div>
                                <div class="card-footer">
                                    <span class="small text-white">
                                        Menunggu pemilik
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- DataTable -->
                    <div class="card mb-4">

                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Data Barang Hilang dan Ditemukan
                        </div>

                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if ($keyword)
                                <div class="alert alert-info">
                                    Hasil pencarian untuk:
                                    <strong>{{ $keyword }}</strong>

                                    <a href="{{ route('barang.index') }}"
                                        class="ms-2">
                                        Tampilkan semua data
                                    </a>
                                </div>
                            @endif

                            <a href="{{ route('barang.create') }}"
                                class="btn btn-primary mb-3">
                                + Tambah Barang
                            </a>

                            <div class="table-responsive">
                                <table id="datatablesSimple"
                                    class="table table-bordered table-striped table-hover align-middle">

                                    <thead class="table-dark">
                                        <tr>
                                            <th>Nama Barang</th>
                                            <th>Kategori</th>
                                            <th>Lokasi</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                            <th>Keterangan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($barangs as $b)
                                            <tr>
                                                <td>{{ $b->nama_barang }}</td>
                                                <td>{{ $b->kategori }}</td>
                                                <td>{{ $b->lokasi }}</td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($b->tanggal)->format('d/m/Y') }}
                                                </td>
                                                <td>{{ $b->status }}</td>
                                                <td>{{ $b->keterangan }}</td>

                                                <td class="text-nowrap">
                                                    <a href="{{ route('barang.edit', $b->id) }}"
                                                        class="btn btn-warning btn-sm">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('barang.destroy', $b->id) }}"
                                                        method="POST" class="d-inline">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">
                                                    @if ($keyword)
                                                        Data barang dengan kata kunci
                                                        "{{ $keyword }}" tidak ditemukan.
                                                    @else
                                                        Belum ada data barang.
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>

                        </div>
                    </div>

                </div>
            </main>

        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>

    <script src="{{ asset('js/scripts.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>

    <script src="{{ asset('js/datatables-simple-demo.js') }}">

    </script>
</body>
</html>