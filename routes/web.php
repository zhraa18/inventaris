<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\HibahController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProfileController;


Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
});

// ==================
// SUPER ADMIN ONLY
// ==================
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

});

// =======================
// ROLE: SUPERADMIN
// =======================
Route::prefix('superadmin')->name('superadmin.')->middleware(['auth', 'role:superadmin'])->group(function () {
    
   Route::get('/barang', function () { return view('barang.index'); })->name("barang");
    // Hibah
    Route::resource('hibah', HibahController::class);

    // Inventaris
    Route::resource('inventaris', InventarisController::class);

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');

});
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::resource('users', UsersController::class);
});



Route::middleware(['auth', 'isPimpinan'])->group(function () {
    Route::get('/pimpinan/barang', [App\Http\Controllers\PimpinanController::class, 'dataBarang'])
        ->name('pimpinan.barang');
});

Route::middleware(['auth', 'role:superadmin, pimpinan'])->group(function () {
    Route::get('/superadmin/barang', [App\Http\Controllers\PimpinanController::class, 'dataBarang'])
        ->name('superadmin.barang');
});
//batas


Route::get('/barang', function () { return view('barang.index'); })->name("barang");

/*
|--------------------------------------------------------------------------
| Profil User
|--------------------------------------------------------------------------
*/

Route::prefix('profile')->middleware(['auth'])->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('profile');
    Route::get('/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/{id}/update', [UserController::class, 'update'])->name('user.update');
    Route::get('/{id}/password', [UserController::class, 'editPassword'])->name('user.password');
    Route::post('/{id}/password', [UserController::class, 'updatePassword'])->name('user.password.update');
});



/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});


/*
|--------------------------------------------------------------------------
| Laporan (Admin & Pimpinan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdminOrPimpinan'])->group(function () {
    // Inventaris
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/inventaris', [LaporanController::class, 'inventaris'])->name('laporan.inventaris');
    Route::get('/laporan/inventaris/pdf', [LaporanController::class, 'inventarisPdf'])->name('laporan.inventaris.pdf');
    Route::get('/laporan/inventaris/excel', [LaporanController::class, 'inventarisExcel'])->name('laporan.inventaris.excel');

    // Hibah
    Route::get('/laporan/hibah', [LaporanController::class, 'hibah'])->name('laporan.hibah');
    Route::get('/laporan/hibah/{unit}/{tahun}', [LaporanController::class, 'hibahDetail'])->name('laporan.hibah_detail');
    Route::get('/laporan/hibah/{unit}/{tahun}/pdf', [LaporanController::class, 'hibahDetailPdf'])->name('laporan.hibah.detail.pdf');
    Route::get('/laporan/hibah/pdf', [LaporanController::class, 'hibahPdf'])->name('laporan.hibah.pdf');
    Route::get('/laporan/hibah/excel', [LaporanController::class, 'hibahExcel'])->name('laporan.hibah.excel');
});

/*
|--------------------------------------------------------------------------
| Barang Rusak
|--------------------------------------------------------------------------
*/
Route::post('/barang/{id}/laporkan-rusak', [BarangController::class, 'laporkanRusak'])->name('barang.laporkanRusak');
Route::get('/pimpinan/laporan-rusak', [BarangController::class, 'laporanRusak'])->name('pimpinan.laporanRusak');
Route::post('/barang/{id}/approve', [BarangController::class, 'approveRusak'])->name('barang.approve');
Route::post('/barang/{id}/tolak', [BarangController::class, 'tolakRusak'])->name('barang.tolak');

/*
|--------------------------------------------------------------------------
| Inventaris
|--------------------------------------------------------------------------
*/
Route::post('/inventaris/{ruangan}/refresh', [InventarisController::class, 'refreshNomorBarang'])->name('barang.refresh');

Route::prefix('inventaris/{ruangan}')
    ->where(['ruangan' => '[A-Za-z0-9_-]+'])
    ->group(function () {
        Route::get('/', [InventarisController::class, 'index'])->name('inventaris.index');
        Route::get('/tambah', [InventarisController::class, 'create'])->name('inventaris.create');
        Route::post('/', [InventarisController::class, 'store'])->name('inventaris.store');
        Route::get('/edit/{id}', [InventarisController::class, 'edit'])->name('inventaris.edit');
        Route::put('/update/{id}', [InventarisController::class, 'update'])->name('inventaris.update');
        Route::delete('/hapus/{id}', [InventarisController::class, 'destroy'])->name('inventaris.destroy');
    });

/*
|--------------------------------------------------------------------------
| Mutasi
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:superadmin,admin'])->group(function () {
    Route::get('/mutasi', [MutasiController::class, 'index'])->name('mutasi.index');
    Route::get('/mutasi/create/{inventaris}', [MutasiController::class, 'create'])->name('mutasi.create');
    Route::post('/mutasi/{inventaris}', [MutasiController::class, 'store'])->name('mutasi.store');
});

Route::middleware(['auth', 'isPimpinan'])->group(function () {
    Route::get('/pimpinan/mutasi', [MutasiController::class, 'indexPimpinan'])->name('pimpinan.mutasi.index');
    Route::post('/pimpinan/mutasi/{id}/approve', [MutasiController::class, 'approve'])->name('mutasi.approve');
    Route::post('/pimpinan/mutasi/{id}/reject', [MutasiController::class, 'reject'])->name('mutasi.reject');
});

/*
|--------------------------------------------------------------------------
| Hibah
|--------------------------------------------------------------------------
*/
Route::get('/hibah', [HibahController::class, 'index'])->name('hibah.index');
Route::get('/hibah/create', [HibahController::class, 'create'])->name('hibah.create');
Route::post('/hibah', [HibahController::class, 'store'])->name('hibah.store');
Route::delete('/hibah/{unit}/{tahun}', [HibahController::class, 'destroyGroup'])->name('hibah.destroyGroup');
Route::get('/hibah/{unit}/{tahun}', [HibahController::class, 'show'])
    ->where(['unit' => '[A-Za-z0-9_-]+', 'tahun' => '[0-9]{4}'])
    ->name('hibah.show');
