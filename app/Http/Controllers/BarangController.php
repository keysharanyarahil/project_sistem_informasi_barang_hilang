<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $barangs = Barang::when($keyword, function ($query) use ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_barang', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%");
            });
        })
        ->orderBy('nama_barang')
        ->get();

        $total = Barang::count();

        $belumDitemukan = Barang::where(
            'status', 'Belum Ditemukan'
        )->count();

        $ditemukan = Barang::where(
            'status', 'Ditemukan'
        )->count();

        $belumDiambil = Barang::where(
            'status', 'Belum Diambil'
        )->count();

        return view('barang.index', compact(
            'barangs',
            'keyword',
            'total',
            'belumDitemukan',
            'ditemukan',
            'belumDiambil'
        ));
    }


    // BARU: halaman Barang Ditemukan
    public function ditemukan()
    {
        $barangs = Barang::where('status', 'Ditemukan')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('barang.ditemukan', compact('barangs'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-barang', 'public');
        }

        Barang::create($data);

        return redirect('/barang')->with(
            'success',
            'Barang berhasil ditambahkan.'
        );
    }


    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {

            // Hapus foto lama jika ada
            if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
                Storage::disk('public')->delete($barang->foto);
            }

            // Simpan foto baru
            $data['foto'] = $request->file('foto')->store('foto-barang', 'public');
        }

        $barang->update($data);

        return redirect('/barang')->with(
            'success',
            'Barang berhasil diperbarui.'
        );
    }

    public function destroy(Barang $barang)
    {
        // Hapus foto barang jika ada
        if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return redirect('/barang')->with(
            'success',
            'Barang berhasil dihapus.'
        );
    }


    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'status' => 'required|in:Belum Ditemukan,Ditemukan,Belum Diambil',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    }
}