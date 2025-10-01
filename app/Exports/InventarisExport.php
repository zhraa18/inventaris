<?php

namespace App\Exports;

use App\Models\Inventaris;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventarisExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(public Request $request) {}

    public function query()
    {
        $q = Inventaris::query()->with(['ruangan','kategori']);
        if ($this->request->filled('ruangan_id')) $q->where('id_ruangan', $this->request->ruangan_id);
        if ($this->request->filled('kategori_id')) $q->where('id_kategori', $this->request->kategori_id);
        if ($this->request->filled('tahun'))       $q->where('tahun_perolehan', $this->request->tahun);
        return $q->orderBy('kode_inventaris');
    }

    public function headings(): array
    {
        return ['No', 'Kode', 'Nama Barang', 'Merk', 'Ruangan', 'Kategori', 'Tahun', 'Keterangan'];
    }

    public function map($row): array
    {
        static $i = 0; $i++;
        return [
            $i,
            $row->kode_inventaris,
            $row->nama_barang,
            $row->merk,
            optional($row->ruangan)->nama_ruangan,
            optional($row->kategori)->nama_kategori,
            $row->tahun_perolehan,
            $row->keterangan,
        ];
    }
}
