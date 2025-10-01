<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use App\Models\Mutasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MutasiController extends Controller
{
    // List semua mutasi (pending/approved/rejected)
   public function index(Request $request)
{
    // mulai query dasar
    $q = Mutasi::with('inventaris')
        ->orderBy('tanggal_mutasi', 'desc'); // ganti jadi created_at jika kamu pakai created_at

    // filter nama barang melalui relasi inventaris (if provided)
    if ($request->filled('nama')) {
        $q->whereHas('inventaris', function ($sub) use ($request) {
            $sub->where('nama', 'like', '%' . $request->nama . '%');
        });
    }

    // filter status (cek dulu kalau value valid)
    $allowed = ['pending', 'approved', 'rejected'];
    if ($request->filled('status') && in_array($request->status, $allowed)) {
        $q->where('status', $request->status);
    }

    // ambil hasil dengan pagination & pertahankan query string agar filter tidak hilang saat pindah page
    $mutasi = $q->paginate(10)->appends($request->only(['nama', 'status']));

    // kirim ke view
    return view('mutasi.index', compact('mutasi'));
}


    // Form ajukan mutasi untuk 1 barang
    public function create(Inventaris $inventaris)
    {
        // daftar ruangan tujuan (boleh pakai list statis atau ambil dari tempat lain)
        $daftarRuangan = [
            'mts','mtsa','mtsi','ruang-server','ruang-staff','ruang-trainer',
            'ruang-fotocopy','ruang-arsip','studio','pantry','Westrace','VPI',
            'Telkom','SSI','SIL','Mekanik','Komputer','Elektronika','Kelas-A',
            'Kelas-B','Kelas-C','Kelas-D','Kelas-E','aula','Tarahan','Tabing',
            'Setabat','Parigi','Lingga','Gumilir','Glenmore','Basoeta','mushola'
        ];

        return view('mutasi.create', [
            'inventaris'    => $inventaris,
            'daftarRuangan' => $daftarRuangan,
        ]);
    }

    // Simpan pengajuan mutasi (ADMIN)
    public function store(Request $request, $inventarisId)
    {
        $request->validate([
        'ruangan_tujuan' => 'required|string',
    ]);

    Mutasi::create([
        'inventaris_id' => $inventarisId,
        'ruangan_asal' => Inventaris::findOrFail($inventarisId)->ruangan,
        'ruangan_tujuan' => $request->ruangan_tujuan,
        'tanggal_mutasi' => now(),
        'status' => 'pending', // ✅ default pending
    ]);

    return redirect()->route('mutasi.index')
                     ->with('success', 'Usulan mutasi berhasil diajukan!');

    }


     public function approve($id)
{
    $mutasi = Mutasi::findOrFail($id);

    if ($mutasi->status !== 'pending') {
        return redirect()->route('pimpinan.mutasi.index')->with('error', 'Mutasi sudah diproses sebelumnya.');
    }

    // Update status mutasi
    $mutasi->status = 'approved';
    $mutasi->save();

    // ✅ Update ruangan di tb_inventaris
    $inventaris = Inventaris::findOrFail($mutasi->inventaris_id);
    $inventaris->ruangan = $mutasi->ruangan_tujuan;
    $inventaris->save();

    return redirect()->route('pimpinan.mutasi.index')
        ->with('success', 'Mutasi disetujui. Ruangan inventaris dipindah ke '.$mutasi->ruangan_tujuan);
}


public function reject($id)
{
    $mutasi = Mutasi::findOrFail($id);

    if ($mutasi->status !== 'pending') {
        return redirect()->route('pimpinan.mutasi.index')->with('error', 'Mutasi sudah diproses sebelumnya.');
    }

    $mutasi->status = 'rejected';
    $mutasi->save();

    return redirect()->route('pimpinan.mutasi.index')->with('success', 'Mutasi ditolak.');
}

    
    public function indexPimpinan()
{
    $mutasi = Mutasi::with('inventaris')->orderBy('id_mutasi', 'desc')->paginate(10);


    return view('pimpinan.mutasi.index', compact('mutasi'));
}

}
