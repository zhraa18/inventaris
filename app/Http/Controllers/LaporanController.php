<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;
use App\Models\Inventaris;
use App\Models\Ruangan;
use App\Models\KategoriBarang;
use App\Models\Hibah;
use PDF; // barryvdh/laravel-dompdf
use App\Exports\InventarisExport;
use App\Exports\HibahExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Redirect ke tab inventaris by default
        return redirect()->route('laporan.inventaris');

    }

public function inventaris(Request $request)
{
    $ruanganId = $request->get('ruangan_id');
    $kategoriId = $request->get('kategori_id');
    $tahun     = $request->get('tahun');

    $kategoriMap = [
        'Kantor' => ['mts','mtsa','mtsi','ruang-server','ruang-staff','ruang-trainer','ruang-makan','ruang-fotocopy','ruang-arsip','studio'],
        'Lab'    => ['Westrace','VPI','Telkom','SSI','Relay','Mekanik','Komputer','Elektronika'],
        'Kelas'  => ['Kelas-A','Kelas-B','Kelas-C','Kelas-D','Kelas-E'],
        'Asrama' => ['Tarahan','Tabing','Setabat','Parigi','Lingga','Gumilir','Glenmore','Basoeta'],
        'Lainnya'=> ['mushola','pantry','aula'],
    ];

    // ⬅️ query harus dibuat dulu
    $query = Inventaris::query();

    if ($ruanganId) {
        $query->where('ruangan', $ruanganId);
    }

    if ($kategoriId) {
        $ruanganKategori = $kategoriMap[$kategoriId] ?? [];
        if (!empty($ruanganKategori)) {
            $query->whereIn('ruangan', $ruanganKategori);
        }
    }

    if ($tahun) {
        $query->where('tahun_perolehan', $tahun);
    }

    // paginate setelah filter
    $data = $query->paginate(10);

     $grouped = $data->getCollection()->groupBy('jenis_barang');
    // daftar filter
    $ruanganList = Inventaris::select('ruangan as nama')->distinct()->get();
    $kategoriList = array_keys($kategoriMap);
    $tahunList = Inventaris::select('tahun_perolehan')->distinct()->pluck('tahun_perolehan');

    return view('laporan.inventaris', compact(
        'data',
        'ruanganList',
        'kategoriList',
        'tahunList',
        'ruanganId',
        'kategoriId',
        'tahun',
        'grouped'
    ));
}



   public function inventarisPdf(Request $request)
{
    $items = $this->inventarisQuery($request)->get();
    $grouped = $items->groupBy('jenis_barang');

    // Ambil nama ruangan dari filter
    $lokasiRuang = $request->ruangan_id ?? '-';

    $pdf = PDF::loadView('laporan.pdf_inventaris', [
        'items'       => $items,
        'grouped'     => $grouped,
        'judul'       => 'Laporan Inventaris Barang',
        'lokasiRuang' => $lokasiRuang,
        'filter'      => $this->filterLabel($request),
        'dicetak'     => now()->format('d/m/Y H:i'),
    ])->setPaper('a4', 'portrait');

    return $pdf->download('laporan_inventaris.pdf');
}


    public function inventarisExcel(Request $request)
    {
        return Excel::download(new InventarisExport($request), 'laporan_inventaris.xlsx');
    }

   // =================== Hibah ===================
public function hibah(Request $request)
{
    $ruanganId = $request->get('ruangan_id');
    $tahun     = $request->get('tahun');

    // query dasar
    $query = Hibah::query();

    if ($ruanganId) {
        $query->where('lokasi_barang', $ruanganId);
    }

    if ($tahun) {
        $query->where('tahun', $tahun);
    }

    // ambil data hibah dengan pagination
    $hibah = $query->orderBy('tanggal', 'desc')->paginate(25)->withQueryString();

    // daftar filter
    $ruanganList = DB::table('tb_inventaris')
        ->select('ruangan')
        ->distinct()
        ->orderBy('ruangan')
        ->pluck('ruangan');

    $tahunList = Hibah::select('tahun')
        ->distinct()
        ->orderBy('tahun', 'desc')
        ->pluck('tahun');

    return view('laporan.hibah', compact(
        'hibah',
        'ruanganList',
        'tahunList',
        'ruanganId',
        'tahun'
    ));
}

public function hibahShow($id)
{
    $mapJenis = [
        '01' => 'Peralatan Kantor',
        '02' => 'Meubeler',
        '03' => 'Fasilitas Ruangan',
        '04' => 'Komputer',
        '05' => 'Alat Rumah Tangga',
        '06' => 'Barang Lain',
];

$items = Inventaris::where('unit', $unit)
    ->where('tahun_perolehan', $tahun)
    ->get()
    ->map(function ($item) use ($mapJenis) {
        $item->jenis_barang_nama = $mapJenis[$item->jenis_barang] ?? $item->jenis_barang;
        return $item;
    });
    // ambil data hibah utama
    $hibah = Hibah::findOrFail($id);

    // ambil detail barang yang terkait hibah ini
    $details = Inventaris::where('id', $hibah->id)->get();

    return view('laporan.show', compact('hibah', 'details'));
}


public function hibahDetail($unit, $tahun)
{
    
    $details = Hibah::where('unit_hibah', $unit)
        ->where('tahun', $tahun)
        ->get();

    return view('laporan.show', compact('details', 'unit', 'tahun'));
}


    public function hibahPdf(Request $request)
{
    $mapJenis = [
        '01' => 'Peralatan Kantor',
        '02' => 'Meubeler',
        '03' => 'Fasilitas Ruangan',
        '04' => 'Komputer',
        '05' => 'Alat Rumah Tangga',
        '06' => 'Barang Lain',
    ];

    // ambil data dari hibahQuery
    $items = $this->hibahQuery($request)->get()
        ->map(function ($item) use ($mapJenis) {
            $item->jenis_barang_nama = $mapJenis[$item->jenis_barang] ?? $item->jenis_barang;
            return $item;
        });

    $pdf = PDF::loadView('laporan.pdf_hibah', [
        'items' => $items,
        'judul' => 'Laporan Hibah Barang',
        'filter' => $this->filterLabel($request),
        'dicetak' => now()->format('d/m/Y H:i'),
    ])->setPaper('a4', 'portrait');

    return $pdf->download('laporan_hibah.pdf');
}


    public function hibahDetailPdf($unit, $tahun)
{
    $mapJenis = [
        '01' => 'Peralatan Kantor',
        '02' => 'Meubeler',
        '03' => 'Fasilitas Ruangan',
        '04' => 'Komputer',
        '05' => 'Alat Rumah Tangga',
        '06' => 'Barang Lain',
    ];

    // Ambil data Hibah sesuai unit & tahun
    $items = Hibah::where('unit_hibah', $unit)
        ->where('tahun', $tahun)
        ->get()
        ->map(function ($item) use ($mapJenis) {
            $item->jenis_barang_nama = $mapJenis[$item->jenis_barang] ?? $item->jenis_barang;
            return $item;
        });

    $pdf = \PDF::loadView('laporan.pdf_hibah', [
        'judul'   => "Laporan Detail Hibah",
        'dicetak' => now()->format('d/m/Y H:i'),
        'filter'  => "Unit: $unit | Tahun: $tahun",
        'items'   => $items,
        'unit'    => $unit,
        'tahun'   => $tahun,
    ])->setPaper('a4', 'portrait');

    return $pdf->download("laporan_hibah_{$unit}_{$tahun}.pdf");
}


    public function hibahExcel(Request $request)
    {
        return Excel::download(new HibahExport($request), 'laporan_hibah.xlsx');
    }

    public function show(Request $request)
{
    $unit  = $request->unit;
    $tahun = $request->tahun;

    $hibahDetail = Hibah::where('unit_hibah', $unit)
                        ->where('tahun', $tahun)
                        ->get();

    return view('laporan.hibah.show', compact('hibahDetail','unit','tahun'));
}
    // =================== Helpers ===================
protected function inventarisQuery(Request $request)
{
    $kategoriMap = [
        'Kantor' => ['mts','mtsa','mtsi','ruang-server','ruang-staff','ruang-trainer','ruang-makan','ruang-fotocopy','ruang-arsip','studio'],
        'Lab'    => ['Westrace','VPI','Telkom','SSI','Relay','Mekanik','Komputer','Elektronika'],
        'Kelas'  => ['Kelas-A','Kelas-B','Kelas-C','Kelas-D','Kelas-E'],
        'Asrama' => ['Tarahan','Tabing','Setabat','Parigi','Lingga','Gumilir','Glenmore','Basoeta'],
        'Lainnya'=> ['mushola','pantry','aula'],
    ];

    $q = Inventaris::query();

    if ($request->filled('ruangan_id')) {
        $q->where('ruangan', $request->ruangan_id);
    }

    if ($request->filled('kategori_id')) {
        $ruanganKategori = $kategoriMap[$request->kategori_id] ?? [];
        if (!empty($ruanganKategori)) {
            $q->whereIn('ruangan', $ruanganKategori);
        }
    }

    if ($request->filled('tahun')) {
        $q->where('tahun_perolehan', $request->tahun);
    }

    return $q->orderBy('no_inventaris');
}



    protected function hibahQuery(Request $request)
    {
        $q = Hibah::with(['inventaris.ruangan']);
        if ($request->filled('ruangan_id')) $q->whereHas('inventaris', fn($qq)=>$qq->where('id_ruangan', $request->ruangan_id));
        if ($request->filled('tahun'))       $q->whereYear('tanggal', $request->tahun);
        return $q->orderBy('tanggal','desc');
    }

   protected function filterLabel(Request $request): string
{
    $parts = [];

    if ($request->filled('ruangan_id')) {
        $parts[] = 'Ruangan: ' . $request->ruangan_id; // karena lokasi_barang = teks
    }

    if ($request->filled('kategori_id')) {
        $parts[] = 'Kategori: ' . $request->kategori_id; // langsung dari request
    }

    if ($request->filled('tahun')) {
        $parts[] = 'Tahun: ' . $request->tahun;
    }

    return $parts ? implode(' | ', $parts) : 'Semua Data';
}

}
