<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Barang; // pastikan model ini ada

class PimpinanController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('merk', 'like', '%' . $request->search . '%')
                  ->orWhere('no_inventaris', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('keterangan')) {
            $query->where('keterangan', $request->keterangan);
        }

        if ($request->filled('ruangan')) {
            $query->where('ruangan', $request->ruangan);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_perolehan', $request->tahun);
        }

        $data = $query->get();

        // Ambil daftar filter unik dari DB
        $keteranganList = Barang::select('keterangan')->distinct()->pluck('keterangan');
        $ruanganList    = Barang::select('ruangan')->distinct()->pluck('ruangan');
        $tahunList      = Barang::select('tahun_perolehan')->distinct()->pluck('tahun_perolehan');

        return view('dashboard.index', [
            'data' => $data,
            'keyword' => $request->search,
            'subtotal' => $data->count(),
            'keteranganList' => $keteranganList,
            'ruanganList' => $ruanganList,
            'tahunList' => $tahunList,
        ]);
    }

    public function dataBarang(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', "%{$request->search}%");
        }

        if ($request->filled('keterangan')) {
            $query->where('keterangan', $request->keterangan);
        }

        if ($request->filled('ruangan')) {
            $query->where('ruangan', $request->ruangan);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_perolehan', $request->tahun);
        }

        $data = $query->paginate(10);

        // Ambil daftar filter unik
        $keteranganList = Barang::select('keterangan')->distinct()->pluck('keterangan');
        $ruanganList    = Barang::select('ruangan')->distinct()->pluck('ruangan');
        $tahunList      = Barang::select('tahun_perolehan')->distinct()->pluck('tahun_perolehan');

        // Hitung subtotal jumlah volume barang kalau mau ditampilkan
        $subtotal = $data->count();

        return view('pimpinan.data-barang', [
            'data' => $data,
            'keyword' => $request->search,
            'subtotal' => $subtotal,
            'keteranganList' => $keteranganList,
            'ruanganList' => $ruanganList,
            'tahunList' => $tahunList,
        ]);
    }
}
