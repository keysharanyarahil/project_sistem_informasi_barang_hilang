<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Laporan Kehilangan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">Form Laporan Kehilangan</h4>
                </div>

                <div class="card-body p-4">

                    <p class="text-muted">
                        Silakan isi informasi barang yang hilang dengan benar.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.laporan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control"
                                value="{{ old('nama_barang') }}" placeholder="Contoh: Dompet hitam" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori Barang</label>
                            <select name="kategori" class="form-select" required>
                                <option value="">Pilih kategori</option>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Aksesoris">Aksesoris</option>
                                <option value="Dokumen">Dokumen</option>
                                <option value="Pakaian">Pakaian</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lokasi Kehilangan</label>
                            <input type="text" name="lokasi_kehilangan" class="form-control"
                                value="{{ old('lokasi_kehilangan') }}" placeholder="Contoh: Gedung A" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Kehilangan</label>
                            <input type="date" name="tanggal_kehilangan" class="form-control"
                                value="{{ old('tanggal_kehilangan') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Barang (Opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="text-muted">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan Tambahan</label>
                            <textarea name="keterangan" class="form-control" rows="3"
                                placeholder="Tuliskan ciri-ciri barang yang hilang">{{ old('keterangan') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Kirim Laporan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>