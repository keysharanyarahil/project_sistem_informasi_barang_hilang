<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan Kehilangan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark" style="background-color: #19376D;">
    <div class="container">
        <a href="{{ route('user.dashboard') }}" class="navbar-brand fw-bold">
            Sistem Informasi Barang Hilang
        </a>

        <a href="{{ route('user.dashboard') }}" class="btn btn-light btn-sm">
            Kembali ke Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="bg-white p-4 rounded shadow-sm">

        <h3 class="mb-3">Riwayat Laporan Kehilangan</h3>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($laporan->isEmpty())
            <div class="alert alert-info">
                Kamu belum memiliki laporan kehilangan.
            </div>
        @else

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi Kehilangan</th>
                            <th>Tanggal Kehilangan</th>
                            <th>Foto</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($laporan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ $item->lokasi_kehilangan }}</td>
                                <td>{{ $item->tanggal_kehilangan }}</td>
                                <td>
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}"
                                            width="70" alt="Foto barang">
                                    @else
                                        Tidak ada foto
                                    @endif
                                </td>
                                <td>{{ $item->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif

    </div>

</div>

</body>
</html>