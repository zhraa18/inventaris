<?php

namespace App\Exports;

use App\Models\Hibah;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class HibahExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(public Request $request) {}

    public function query()
    {
        $q = Hibah::query()->with(['inventaris.ruangan']);
        if ($this->request->filled('ruangan_id')) $q->whereHas('inventaris', fn($qq)=>$qq->where('id_ruangan', $this->request->ruangan_id));
        if ($this->request->filled('tahun'))       $q->whereYear('tanggal_hibah', $this->request->tahun);
        return $q->orderBy('tanggal_hibah','desc');
    }

    public function headings(): array
    {
        return ['No', 'Tanggal Hibah', 'Nama Barang', 'Jumlah', 'Ruangan', 'Keterangan'];
    }

    public function map($row): array
    {
        static $i = 0; $i++;
        return [
            $i,
            optional($row->tanggal_hibah)?->format('d/m/Y'),
            optional($row->inventaris)->nama_barang,
            $row->jumlah,
            optional(optional($row->inventaris)->ruangan)->nama_ruangan,
            $row->keterangan,
        ];
    }
}
