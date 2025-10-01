<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'tb_inventaris'; // pastikan ini sesuai nama tabelmu
    protected $primaryKey = 'id';       // kalau primary key bukan "id", ubah
    public $timestamps = false;         // kalau tabel gak punya created_at, updated_at
}
