<?php
// database/migrations/2025_01_01_000000_create_tb_inventaris.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tb_inventaris', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ruangan', 50);              // contoh: mushola, kantor, lab
            $table->string('nama');
            $table->string('jenis_barang');
            $table->string('no_inventaris')->unique();  // D6/..../....
            $table->unsignedInteger('volume')->default(1);
            $table->string('satuan', 50);
            $table->string('merk')->nullable();
            $table->unsignedSmallInteger('tahun_perolehan');
            $table->enum('keterangan', ['baik','rusak'])->default('baik');
            $table->index(['ruangan','tahun_perolehan']);
        });
          Schema::table('tb_ inventaris', function (Blueprint $table) {
        $table->enum('status_rusak', ['pending', 'approved', 'rejected'])->nullable()->after('keterangan');
    });
    }

    public function down(): void {
        Schema::dropIfExists('tb_inventaris');

        Schema::table('tb_inventaris', function (Blueprint $table) {
            if (Schema::hasColumn('tb_inventaris', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
