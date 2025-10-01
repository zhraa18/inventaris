<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hibah extends Model
{
    use HasFactory;

    public $timestamps = false;   
    
    protected $table = 'tb_hibah'; 

    protected $fillable = [
        'tanggal',
        'bulan',
        'tahun',
        'lokasi',
        'unit_hibah',
        'direktorat',
        'urutan_barang',
        'jenis_barang',
        'nama_barang',
        'no_inventaris',
        'volume',
        'merk',
        'lokasi_barang',
    ];
     public function inventaris()
    {
        return $this->belongsTo(Inventaris::class, 'id', 'id');
    }
    protected $casts = [
    'tanggal' => 'date',
];

}
