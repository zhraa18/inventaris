<?php

// App\Http\Controllers\HibahController.php

namespace App\Http\Controllers;

use App\Models\Hibah;
use Illuminate\Http\Request;

class HibahController extends Controller
{
    // Kode → Label
    private const JENIS_LABEL = [
        '01' => 'Peralatan Kantor',
        '02' => 'Meubeler',
        '03' => 'Fasilitas Ruangan',
        '04' => 'Komputer',
        '05' => 'Alat Rumah Tangga',
        '06' => 'Barang Lain',
    ];

    private function jenisLabel(?string $kode): string
    {
        return self::JENIS_LABEL[$kode] ?? (string)$kode;
    }

    // INDEX: rangkuman per unit_hibah di tahun terpilih
    public function index(Request $request)
    {
        $tahun  = (int) $request->query('tahun', date('Y'));

        $tb_hibah = Hibah::where('tahun', $tahun)
            ->orderBy('tanggal')
            ->get();

        return view('hibah.index', compact('tb_hibah', 'tahun'));
    }

    public function create()
{
    return view('hibah.create');
}

// === SIMPAN DATA BARU ===
public function store(Request $request)
{
    $validated = $request->validate([
        'tanggal'       => 'required|date',
        'tahun'         => 'required|integer|min:2000',
        'unit_hibah'    => 'required|string|max:255', // hanya untuk kode, jangan simpan
        'direktorat'    => 'required|string|max:255', // hanya untuk kode, jangan simpan
        'lokasi_barang' => 'required|string|max:255',
        'nama_barang'   => 'required|string|max:255',
        'merk'          => 'nullable|string|max:255',
        'volume'        => 'required|integer|min:1',
        'satuan' => 'required|string|max:50',
        'jenis_barang'  => 'required|string|max:255',
        'urutan_barang' => 'required|string', // manual, dipisah koma
    ]);

    $tahun   = (int) $validated['tahun'];
    $bulan   = strtoupper(date('n', strtotime($validated['tanggal']))); // angka bulan
    $romawi  = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$bulan-1];

    $unit    = trim($validated['unit_hibah']);
    $direktorat = trim($validated['direktorat']); 
    $jenis   = $validated['jenis_barang'];
    $nama    = $validated['nama_barang'];
    $merk    = $validated['merk'] ?? null;
    $volume  = (int) $validated['volume'];
    $lokasi  = $validated['lokasi_barang'];

    // --- pecah urutan barang ---
    $urutans = preg_split('/\s*,\s*/', trim($validated['urutan_barang']));
    $urutans = array_values(array_filter($urutans, fn($v) => $v !== ''));

    if (count($urutans) !== $volume) {
        return back()->withInput()
                     ->withErrors(['urutan_barang' => 'Jumlah urutan harus sama dengan volume.']);
    }

    // --- loop simpan ---
foreach ($urutans as $uRaw) {
    $u = trim($uRaw);

    // pad 3 digit kalau angka (001, 002, dst)
    $urutanPadded = preg_match('/^\d+$/', $u)
        ? str_pad($u, 3, '0', STR_PAD_LEFT)
        : $u;

    // 🚀 Struktur kode inventaris yang benar:
    // DIREKTORAT / JENIS (kode 01-06) / URUTAN / UNIT / BULAN_ROMAWI / TAHUN
    $kodeInventaris = "{$direktorat}/{$jenis}/{$urutanPadded}/{$unit}/{$romawi}/{$tahun}";

    $row = new Hibah();
    $row->tanggal       = $validated['tanggal'];
    $row->tahun         = $tahun;
    $row->unit_hibah    = $unit;          
    $row->direktorat    = $direktorat;    
    $row->urutan_barang = $urutanPadded;  
    $row->nama_barang   = $nama;
    $row->merk          = $merk;
    $row->lokasi_barang = $lokasi;
    $row->jenis_barang  = $jenis;         
    $row->volume        = 1;
    $row->satuan        = $validated['satuan']; // ✅ tambahkan ini
    $row->no_inventaris = $kodeInventaris;
    $row->save();

    }

    return redirect()->route('hibah.index')
                     ->with('success', "Data hibah berhasil ditambahkan ({$volume} item).");
}

//show
    public function show(string $unit, int $tahun)
{
    $rows = Hibah::where('unit_hibah', $unit)
        ->where('tahun', $tahun)
        ->orderBy('tanggal')
        ->get();

    $details = [];
    foreach ($rows as $row) {
        $details[] = [
            'jenis'          => $this->jenisLabel($row->jenis_barang),
            'nama_barang'    => $row->nama_barang,
            'merk'           => $row->merk,
            'lokasi_barang'  => $row->lokasi_barang,
            'no_inventaris'  => $row->no_inventaris, // ✅ ambil apa adanya
        ];
    }

    return view('hibah.show', [
        'unit'    => $unit,
        'tahun'   => $tahun,
        'details' => $details,
    ]);
}

public function destroyGroup($unit, $tahun)
{
    Hibah::where('unit_hibah', $unit)
         ->where('tahun', $tahun)
         ->delete();

    return redirect()->route('hibah.index')->with('success', 'Semua data hibah unit berhasil dihapus.');
}



}
