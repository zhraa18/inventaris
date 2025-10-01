<?php
// app/Http/Controllers/BarangController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventaris;

class BarangController extends Controller
{
     // Admin laporkan barang rusak
    public function laporkanRusak($id)
        {
            $barang = Inventaris::findOrFail($id);
            $barang->keterangan = 'rusak';
            $barang->status_rusak = 'pending';
            $barang->save();

            return redirect()->back()->with('success', 'Barang berhasil dilaporkan rusak.');
        }


    // Pimpinan melihat barang yang dilaporkan rusak
    public function laporanRusak()
    {
        $barangRusak = Inventaris::where('keterangan', 'rusak')->get();
        return view('pimpinan.laporan-rusak', compact('barangRusak'));
    }

    // Pimpinan approve → tetap rusak
    public function approveRusak($id)
{
    $barang = Inventaris::findOrFail($id);
    $barang->keterangan = 'rusak';
    $barang->status_rusak = 'approved';
    $barang->save();

    return redirect()->back()->with('success', 'Barang disetujui sebagai rusak.');
}


    // Pimpinan tolak → kembalikan jadi baik
   public function tolakRusak($id)
{
    $barang = Inventaris::findOrFail($id);
    $barang->keterangan = 'baik';
    $barang->status_rusak = 'rejected';
    $barang->save();

    return redirect()->back()->with('success', 'Laporan barang rusak ditolak, barang dikembalikan menjadi baik.');
}

}
