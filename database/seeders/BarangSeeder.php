<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder

{

    public function run(): void
    {
        Barang::insert([
            ['nama_barang' => 'Dompet', 'kategori' => 'Aksesoris', 'lokasi' => 'Ruang Kelas', 'tanggal' => '2026-12-01', 'status' => 'Belum Ditemukan', 'keterangan' => 'Dompet warna hitam'],
            ['nama_barang' => 'Botol Minum', 'kategori' => 'Perlengkapan', 'lokasi' => 'Perpustakaan', 'tanggal' => '2026-12-02', 'status' => 'Ditemukan', 'keterangan' => 'Botol warna biru'],
            ['nama_barang' => 'Flashdisk', 'kategori' => 'Elektronik', 'lokasi' => 'Laboratorium', 'tanggal' => '2026-12-03', 'status' => 'Belum Diambil', 'keterangan' => 'Flashdisk 16 GB'],
            ['nama_barang' => 'Payung', 'kategori' => 'Perlengkapan', 'lokasi' => 'Parkiran', 'tanggal' => '2026-12-03', 'status' => 'Ditemukan', 'keterangan' => 'Payung warna hitam'],
        ]);
    }

}