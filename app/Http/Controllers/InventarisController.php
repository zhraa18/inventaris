<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarisController extends Controller
{
    
    // mapping jenis → kode
    private const JENIS_KODE = [
        'Peralatan Kantor'   => '01',
        'Meubeler'           => '02',
        'Fasilitas Ruangan'  => '03',
        'Komputer'           => '04',
        'Alat Rumah Tangga'  => '05',
        'Barang Lain'        => '06',
    ];

    // mapping ruangan → kode ruangan di nomor inventaris
    private const RUANGAN_KODE = [
        'mushola' => 'MSL',
        'mts'  => 'KTR',
        'mtsa'  => 'KTR',
        'mtsi'  => 'KTR',
        'ruang-server'  => 'KTR',
        'ruang-staff'  => 'KTR',
        'ruang-trainer'  => 'KTR',
        'ruang-fotocopy'  => 'KTR',
        'ruang-arsip'  => 'KTR',
        'studio'  => 'KTR',
        'pantry'  => 'PN',
        'Westrace'  => 'WES',
        'VPI'  => 'VPI',
        'Telkom'  => 'TEL',
        'SSI'  => 'SSI',
        'SIL'  => 'SIL',
        'Mekanik'  => 'MK',
        'Komputer'  => 'KOMP',
        'Elektronika'  => 'ELKA',
        'Kelas-A'  => 'A',
        'Kelas-B'  => 'B',
        'Kelas-C'  => 'C',
        'Kelas-D'  => 'D',
        'Kelas-E'  => 'E',
        'aula'  => 'AU',
        'Tarahan'  => 'TRH',
        'Tabing'  => 'TBG',
        'Setabat'  => 'STB',
        'Parigi'  => 'PRG',
        'Lingga'  => 'LGG',
        'Gumilir'  => 'GML',
        'Glenmore'  => 'GMR',
        'Basoeta'  => 'BST'

        // tambahkan ruangan lain di sini
    ];

    private const DIVISI_KODE = 'MTS'; // tetap

    private function kodeJenis(string $jenis): string
    {
        return self::JENIS_KODE[$jenis] ?? '00';
    }

    private function kodeRuangan(string $ruangan): string
    {
        return self::RUANGAN_KODE[$ruangan] ?? strtoupper(substr($ruangan,0,3));
    }

    // === INDEX (list data per ruangan & tahun) ===
    public function index(string $ruangan, Request $request)
{
    // ambil tahun (default: sekarang)
    $tahun = (int) $request->query('tahun', date('Y'));

    // ambil data inventaris per ruangan & tahun
    $items = Inventaris::where('ruangan', $ruangan)
        ->where('tahun_perolehan', $tahun)
        ->orderBy('jenis_barang')
        ->orderBy('no_inventaris')
        ->get();

    // group by jenis barang
    $grouped = $items->groupBy('jenis_barang');

    // summary
    $total = $items->count();
    $baik  = $items->where('keterangan', 'baik')->count();
    $rusak = $items->where('keterangan', 'rusak')->count();

    // 🔑 ambil semua nama ruangan dari constant RUANGAN_KODE
    $daftarRuangan = array_keys(self::RUANGAN_KODE);

    return view('inventaris.index', [
        'items'          => $items,
        'grouped'        => $grouped,
        'ruangan'        => $ruangan,
        'tahun'          => $tahun,
        'total'          => $total,
        'baik'           => $baik,
        'rusak'          => $rusak,
        'daftarRuangan'  => $daftarRuangan, // dikirim ke Blade
    ]);
}


    // === CREATE FORM ===
    public function create(string $ruangan)
    {
        $tahunDefault = date('Y');
        return view('inventaris.form', compact('ruangan','tahunDefault'));
    }

    // === STORE (simpan data baru) ===
    public function store(string $ruangan, Request $request)
    {
        $request->validate([
            'nama'            => 'required|string|max:255',
            'jenis_barang'    => 'required|string',
            'volume'          => 'required|integer|min:1',
            'bulan'           => 'required|string',
            'tahun_perolehan' => 'required|integer',
            'satuan'          => 'required|string|max:50',
            'merk'            => 'nullable|string|max:50',
            'keterangan'      => 'required|in:baik,rusak',
        ]);

        $kodeJenis   = $this->kodeJenis($request->jenis_barang);
        $kodeRuangan = $this->kodeRuangan($ruangan);
        $bulan       = $request->bulan;
        $tahun       = (int) $request->tahun_perolehan;

        // Ambil MAX urutan (segment ke-3)
        $maxUrut = DB::table('tb_inventaris')
            ->where('tahun_perolehan', $tahun)
            ->selectRaw("
                COALESCE(
                    MAX(
                        CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(no_inventaris, '/', 3), '/', -1) AS UNSIGNED)
                    ), 0
                ) AS max_urut
            ")
            ->value('max_urut');

        $start = (int) $maxUrut;

        // Insert sebanyak 'volume'
        for ($i = 0; $i < (int)$request->volume; $i++) {
            $urutan = str_pad($start + $i + 1, 4, '0', STR_PAD_LEFT);
            $kodeInventaris = "D6/{$kodeJenis}/{$urutan}/{$kodeRuangan}/".self::DIVISI_KODE."/{$bulan}/{$tahun}";

            Inventaris::create([
                'ruangan'         => $ruangan,
                'nama'            => $request->nama,
                'jenis_barang'    => $request->jenis_barang,
                'no_inventaris'   => $kodeInventaris,
                'volume'          => 1,
                'satuan'          => $request->satuan,
                'merk'            => $request->merk,
                'tahun_perolehan' => $tahun,
                'keterangan'      => $request->keterangan,
            ]);
        }

        return redirect()
            ->route('inventaris.index', ['ruangan' => $ruangan, 'tahun' => $tahun])
            ->with('success', 'Data berhasil ditambahkan!');
    }

    // === EDIT, UPDATE, DELETE bisa ditambahkan sesuai kebutuhan ===
public function edit($ruangan, $id)
{
    $data = Inventaris::where('ruangan', $ruangan)->findOrFail($id);

    return view('inventaris.edit', compact('data', 'ruangan'));
}


public function update(Request $request, $ruangan, $id)
{
    $data = Inventaris::where('ruangan', $ruangan)->findOrFail($id);

    $data->update($request->all());

    return redirect()->route('inventaris.index', $ruangan)
                     ->with('success', 'Data berhasil diupdate');
}


public function destroy($ruangan, $id)
{
    Inventaris::where('id', $id)->delete();

    return redirect()
        ->route('inventaris.index', $ruangan)
        ->with('success', 'Data berhasil dihapus!');
}


public function refreshNomorBarang($ruangan)
{
    $inventaris = Inventaris::where('ruangan', $ruangan)
        ->orderBy('id', 'asc')
        ->get();

    foreach ($inventaris as $index => $item) {
        $urut = str_pad($index + 1, 3, '0', STR_PAD_LEFT);
        // pecah kode lama biar tetap formatnya
        $parts = explode('/', $item->no_inventaris);

        // ganti bagian urut (index ke-2, karena format: D6/kodeJenis/URUT/kodeRuangan/...)
        if (isset($parts[2])) {
            $parts[2] = $urut;
        }

        $item->no_inventaris = implode('/', $parts);
        $item->save();
    }

    return redirect()->back()->with('success', 'Nomor inventaris berhasil di-refresh!');
}

// === PIMPINAN: LAPORAN BARANG RUSAK ===
// ===== ADMIN: laporkan rusak (set PENDING, keterangan tetap BAIK) =====
   // di InventarisController atau BarangController (sesuaikan route)
public function laporkanRusak($id)
{
    $barang = Inventaris::findOrFail($id);

    if ($barang->status === 'pending') {
        return back()->with('info', 'Barang ini sudah menunggu persetujuan pimpinan.');
    }
    if ($barang->status === 'rusak') {
        return back()->with('info', 'Barang sudah terverifikasi rusak.');
    }

    $barang->status = 'pending';    // <--- penting: set PENDING
    // optionally keep keterangan tetap 'baik' sampai approve:
    // $barang->keterangan = 'baik';
    $barang->save();

    return back()->with('success', 'Laporan kerusakan dikirim. Menunggu persetujuan pimpinan.');
}


    // ===== PIMPINAN: halaman daftar yang menunggu persetujuan =====
    public function laporanRusak()
    {
        // hanya yg pending
        $barangRusakPending = Inventaris::where('status', 'pending')
                                        ->orderBy('jenis_barang')->get();

        return view('pimpinan.laporan-rusak', [
            'barangPending' => $barangRusakPending,
        ]);
    }

    // ===== PIMPINAN: APPROVE → final rusak =====
    public function approveRusak($id)
    {
        $barang = Inventaris::findOrFail($id);

        // hanya bisa approve kalau pending
        if ($barang->status !== 'pending') {
            return back()->with('error', 'Aksi tidak valid. Barang bukan status pending.');
        }

        $barang->status = 'rusak';
        $barang->keterangan = 'rusak';
        $barang->save();

        return back()->with('success', 'Barang disetujui sebagai RUSAK (terverifikasi).');
    }

    // ===== PIMPINAN: TOLAK → kembali baik =====
    public function tolakRusak($id)
    {
        $barang = Inventaris::findOrFail($id);

        if ($barang->status !== 'pending') {
            return back()->with('error', 'Aksi tidak valid. Barang bukan status pending.');
        }

        $barang->status = 'baik';
        $barang->keterangan = 'baik';
        $barang->save();

        return back()->with('success', 'Laporan ditolak. Barang kembali BAIK.');
    }

    // (opsional) Daftar yang sudah terverifikasi rusak
    public function rusakTerverifikasi()
    {
        $items = Inventaris::where('status', 'rusak')->orderBy('jenis_barang')->get();
        return view('pimpinan.rusak-terverifikasi', ['items' => $items]);
    }

}
