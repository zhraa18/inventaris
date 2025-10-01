<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Inventaris extends Model
{
    protected $table = 'tb_inventaris';

    public $timestamps = false; 

    protected $fillable = [
        'nama',
        'jenis_barang',
        'no_inventaris',
        'volume',
        'satuan',
        'merk',
        'tahun_perolehan',
        'keterangan',
        'ruangan', // ini teks, bukan relasi
        'status'
    ];

    // Relasi ke mutasi (kalau memang ada)
    public function mutasi()
    {
        return $this->hasMany(\App\Models\Mutasi::class, 'id_inventaris', 'id');
        // ⚠️ cek lagi foreign key di tabel tb_mutasi
    }

    // Relasi ke hibah (kalau memang ada)
    public function hibah()
    {
        return $this->hasOne(\App\Models\Hibah::class, 'id_inventaris', 'id');
        // ⚠️ cek lagi foreign key di tabel tb_hibah
    }
}
