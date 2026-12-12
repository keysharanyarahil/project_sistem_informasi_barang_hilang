<?php

namespace App\Http\Controllers;

use App\Models\LaporanKehilangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanKehilanganController extends Controller

{


    // Menampilkan formulir laporan kehilangan
    public function create()
    {
        return view('user.laporan.create');
    }


    // Menyimpan laporan kehilangan
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'lokasi_kehilangan' => 'required|string|max:255',
            'tanggal_kehilangan' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('laporan-kehilangan', 'public');
        }

        LaporanKehilangan::create([
            'user_id' => Auth::id(),
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'lokasi_kehilangan' => $request->lokasi_kehilangan,
            'tanggal_kehilangan' => $request->tanggal_kehilangan,
            'foto' => $foto,
            'keterangan' => $request->keterangan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('user.laporan.index')
            ->with('success', 'Laporan kehilangan berhasil dikirim.');
    }


    // Menampilkan riwayat laporan milik User
    public function index()
    {
        $laporan = LaporanKehilangan::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.laporan.index', compact('laporan'));
    }


    // Menampilkan semua laporan kehilangan untuk Admin
    public function adminIndex()
    {

        // Memastikan hanya Admin yang bisa mengakses
        
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $laporan = LaporanKehilangan::with('user')
            ->latest()
            ->get();


        // Menghitung jumlah seluruh laporan kehilangan
        $total = $laporan->count();

        return view('barang-hilang.index', compact('laporan', 'total'));
    }


    // BARU: Mengubah status laporan (khusus Admin)
    public function updateStatus(Request $request, LaporanKehilangan $laporan)
    {
        // Memastikan hanya Admin yang bisa mengubah status

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $request->validate([
            'status' => 'required|in:Menunggu,Ditemukan,Selesai,Ditolak',
        ]);

        $laporan->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }


}