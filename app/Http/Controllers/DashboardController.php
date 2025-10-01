<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total semua inventaris
        $totalInventaris = Inventaris::count();

        // Hitung kondisi barang
        $barangBaik  = Inventaris::where('keterangan', 'baik')->count();
        $barangRusak = Inventaris::where('keterangan', 'rusak')->count();

        // Kelompok kategori ruangan
        $kategori = [
            'kantor' => ['mts', 'mtsa', 'mtsi', 'ruang-server', 'ruang-staff', 'ruang-trainer', 'ruang-fotocopy', 'ruang-arsip', 'studio'],
            'lab'    => ['Westrace','VPI','Telkom','SSI','SIL','Mekanik','Komputer','Elektronika'],
            'kelas'  => ['Kelas-A','Kelas-B','Kelas-C','Kelas-D','Kelas-E'],
            'asrama' => ['Tarahan','Tabing','Setabat','Parigi','Lingga','Gumilir','Glenmore','Basoeta'],
            'lainnya'=> ['mushola','pantry','aula'],
        ];

        $dataKategori = [];
        $countsPerRoom = [];

        foreach ($kategori as $nama => $ruanganList) {
            $jumlah = Inventaris::whereIn('ruangan', $ruanganList)->count();
            $persentase = $totalInventaris > 0 ? round(($jumlah / $totalInventaris) * 100, 1) : 0;

            $dataKategori[$nama] = [
                'jumlah'    => $jumlah,
                'persentase'=> $persentase,
                'ruangan'   => $ruanganList
            ];

            foreach ($ruanganList as $ruangan) {
                $countsPerRoom[$ruangan] = Inventaris::where('ruangan', $ruangan)->count();
            }
        }
// Total ruangan (dari array kategori)
$totalRuangan = collect($kategori)->flatten()->count();

// Total barang (seluruh tabel inventaris)
$totalBarang = Inventaris::count();


// Kalau setiap baris = 1 barang (tanpa kolom jumlah):
// $totalBarang = Inventaris::count();

// Barang baik & rusak
$barangBaik  = Inventaris::where('keterangan', 'baik')->count();
$barangRusak = Inventaris::where('keterangan', 'rusak')->count();

// 🚀 kirim semua variabel ke view
return view('dashboard.index', [
    'totalRuangan'    => $totalRuangan,
    'totalBarang'     => $totalBarang,
    'barangBaik'      => $barangBaik,
    'barangRusak'     => $barangRusak,
    'totalInventaris' => $totalInventaris,
    'dataKategori'    => $dataKategori,
    'countsPerRoom'   => $countsPerRoom,
]);
    }
}

