<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Barang Hilang - Sistem Informasi Barang Hilang
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('barang.index') }}">
                Sistem Informasi Barang Hilang
            </a>

            <form action="{{ route('logout') }}" method="POST">
                <button type="submit" class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Data Barang Hilang</h2>
                <p class="text-muted mb-0">
                    Daftar laporan kehilangan yang dikirim oleh User.
                </p>
            </div>

            <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                Kembali ke Dashboard
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                Daftar Laporan Kehilangan
            </div>

            <div class="card-body">

                <!-- BARU: pesan sukses setelah status diubah -->
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-3">
                    <strong>Total Laporan: {{ $total }}</strong>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Pelapor</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Lokasi Kehilangan</th>
                                <th>Tanggal Kehilangan</th>
                                <th>Foto</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <!-- BARU: kolom Aksi -->
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($laporan as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item->user->name ?? 'Tidak diketahui' }}
                                    </td>

                                    <td>{{ $item->nama_barang }}</td>

                                    <td>{{ $item->kategori }}</td>

                                    <td>{{ $item->lokasi_kehilangan }}</td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tanggal_kehilangan)->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        @if ($item->foto)
                                            <img
                                                src="{{ asset('storage/' . $item->foto) }}"
                                                width="80"
                                                alt="Foto barang">
                                        @else
                                            Tidak ada foto
                                        @endif
                                    </td>

                                    <td>{{ $item->keterangan ?? '-' }}</td>


                                    <!-- DIUBAH: warna badge mengikuti status -->
                                    <td>
                                        @php
                                            $warna = match ($item->status) {
                                                'Ditemukan' => 'bg-success',
                                                'Selesai'   => 'bg-primary',
                                                'Ditolak'   => 'bg-danger',
                                                default     => 'bg-warning text-dark',
                                            };
                                        @endphp
                                        <span class="badge {{ $warna }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    
                                    <!-- BARU: tombol ubah status -->
                                    <td class="text-nowrap">
                                        @if ($item->status === 'Menunggu')
                                            <form action="{{ route('admin.barang-hilang.status', $item->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Ditemukan">
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    Ditemukan
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.barang-hilang.status', $item->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Ditolak">
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin menolak laporan ini?')">
                                                    Tolak
                                                </button>
                                            </form>
                                        @elseif ($item->status === 'Ditemukan')
                                            <form action="{{ route('admin.barang-hilang.status', $item->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Selesai">
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    Selesai
                                                </button>
                                            </form>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">
                                        Belum ada laporan kehilangan dari User.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>

</body>
</html>