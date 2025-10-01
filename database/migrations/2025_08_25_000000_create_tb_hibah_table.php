<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_hibah', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('bulan', 10);
            $table->integer('tahun');
            $table->string('lokasi');
            $table->string('unit_hibah');
            $table->string('direktorat', 5);
            $table->string('urutan_barang', 10);
            $table->integer('jenis_barang');
            $table->string('nama_barang');
            $table->string('no_inventaris')->unique();
            $table->string('volume')->nullable();
            $table->string('merk')->nullable();
            $table->string('lokasi_barang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_hibah');
    }
};
