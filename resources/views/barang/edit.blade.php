
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 600px;">

    <h3 class="mb-4">Edit Barang</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/barang/{{ $barang->id }}" method="POST" enctype="multipart/form-data" class="card card-body">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $barang->nama_barang) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $barang->kategori) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $barang->lokasi) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $barang->tanggal) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach (['Belum Ditemukan', 'Ditemukan', 'Belum Diambil'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $barang->status) == $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $barang->keterangan) }}</textarea>
        </div>

        <!-- Foto Lama -->
        @if ($barang->foto)
            <div class="mb-3">
                <label class="form-label">Foto Saat Ini</label>
                <div>
                    <img src="{{ asset('storage/' . $barang->foto) }}"
                         alt="Foto {{ $barang->nama_barang }}"
                         style="width: 150px; height: 150px; object-fit: cover;"
                         class="rounded border">
                </div>
            </div>
        @endif

        <!-- Upload Foto Baru -->
        <div class="mb-3">
            <label class="form-label">Ganti Foto Barang</label>
            <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/jpg">
            <small class="text-muted">Format JPG, JPEG, PNG. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</small>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="/barang" class="btn btn-secondary">Batal</a>
        </div>
    </form>

</div>
</body>
</html>