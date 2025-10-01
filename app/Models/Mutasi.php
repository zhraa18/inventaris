<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    protected $table = 'tb_mutasi';
    protected $primaryKey = 'id_mutasi';
    public $timestamps = false;   // ✅ tambahkan ini
    protected $fillable = [
        'inventaris_id',
        'ruangan_asal',
        'ruangan_tujuan',
        'status',
        'tanggal_mutasi',
    ];


        // app/Models/Mutasi.php
        public function inventaris()
        {
            return $this->belongsTo(Inventaris::class, 'inventaris_id', 'id');
        }

}
