<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class PengunjungController extends Controller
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

        ->latest()
        ->get();

        $total = Barang::count();

        $ditemukan = Barang::where('status', 'Ditemukan')->count();

        $belumDitemukan = Barang::where(
            'status', 'Belum Ditemukan'
        )->count();

        return view('pengunjung.index', compact(
            'barangs',
            'keyword',
            'total',
            'ditemukan',
            'belumDitemukan'
        ));
    }
}