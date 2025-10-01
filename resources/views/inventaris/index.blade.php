
<!-- resources/views/dashboard/index.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Ruangan </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts dan Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f3f4f6;
            display: flex;
            min-height: 100vh;
        }

    

        /* Profil Mengambang */
        .profile-box {
            position: fixed;
            top: 30px;
            right: 30px;
            background: white;
            border-radius: 9999px;
            padding: 10px 20px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-box img {
            width: 40px;
            height: 40px;
            border-radius: 9999px;
        }

        .profile-box span {
            font-weight: 600;
            color: #1f2937;
        }

                /* Container utama dashboard */
        .dashboard-container {
            margin-left: 260px; /* ruang untuk sidebar */
            margin-right: 50px;
            margin-top: 60px;
            margin-bottom: 60px;
            background: #ffffff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.1);
            width: calc(100% - 280px); /* penuh tapi sisakan sidebar */
            max-width: 100%;
            overflow-x: auto; /* supaya tabel tidak meledak keluar */
        }

           .dashboard-container h1 {
            font-size: 30px;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .dashboard-container p {
            color: #6b7280;
            font-size: 16px;
            margin-bottom: 40px;
        }

        .btn-back {
    display: inline-block;
    background-color: #6b7280;
    color: white;
    padding: 8px 14px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 90;
    margin-bottom: 15px;
    transition: background-color 0.3s ease;
}

.btn-back:hover {
    background-color: #006affff;
}


/* Bungkus tabel */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

/* Tabel */
table {
    width: 100%;
    min-width: 900px; 
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 12px rgba(0,0,0,0.05);
    background-color: #fff;
}

/* Baris Jenis Barang */
.table-group-header {
    background-color: #f3f4f6;
    font-weight: 700;
    text-transform: uppercase;
    color: #374151;
    text-align: left;
    padding: 12px 16px;
}

/* Baris Subtotal */
.table-subtotal {
    background-color: #e0f7fa;
    font-weight: 600;
    color: #03697e;
    text-align: right;
    padding: 12px 16px;
    font-style: italic;
}

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
        }

        .card {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .card i {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .card-title {
            font-weight: 600;
            font-size: 16px;
            color: #374151;
            margin-bottom: 8px;
        }

        .card-data {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.4;
        }

        .action-card {
            background: #f1f5f9;
            border-radius: 16px;
            padding: 30px 20px;
            width: 200px;
            height: 150px;
            transition: all 0.3s ease-in-out;
            text-decoration: none;
            color: #1f2937;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .action-card:hover {
            background: #e0f2fe;
            transform: translateY(-5px);
        }

        .action-card i {
            font-size: 32px;
            margin-bottom: 12px;
        }

        /* Tombol Tambah */
.btn-add {
    display: inline-block;
    background-color: #2563eb;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    margin-bottom: 20px;
    transition: background-color 0.3s ease;
}

.btn-add:hover {
    background-color: #1d4ed8;
}

.btn-year {
    display: inline-block;
    background-color: #e5e7eb;
    color: #374151;
    padding: 8px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s ease;
}

.btn-year:hover {
    background-color: #d1d5db;
}


/* Tabel Modern */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 12px rgba(0,0,0,0.05);
    background-color: #fff;
}

th {
    background-color: #2563eb;
    color: white;
    font-weight: 600;
    padding: 12px 16px;
    text-align: left;
}

td {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    color: #374151;
}

tr:hover {
    background-color: #f9fafb;
}

td a {
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 14px;
    text-decoration: none;
    margin-right: 6px;
    display: inline-block;
}

td a:first-child {
    background-color: #22c55e;
    color: white;
}

td a:first-child:hover {
    background-color: #16a34a;
}

/* Hilangkan aturan otomatis last-child */
td a:last-child {
    background-color: inherit;
    color: inherit;
}

/* Tombol Mutasi biru */
a.btn-primary {
    background-color: #2563eb; /* biru */
    color: white;
    text-decoration: none;
}
a.btn-primary:hover {
    background-color: #1d4ed8;
}


/* form tambah data style */


    #formTambah {
        flex: 1;
        background: #f9fafb;
        border: 1px solid #000000ff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0px 2px 6px rgba(0,0,0,0.05);
        min-width: 300px;
        display: none;
        margin-top: 1500px;

            margin-top: 60px;
            margin-bottom: 60px;
            padding: 20px;
            border-radius: 16px;
            width: calc(100% - 280px); /* penuh tapi sisakan sidebar */
            max-width: 100%;
            overflow-x: auto; /* supaya tabel tidak meledak keluar */
    }

    #formTambah label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
        color: #374151;
    }

    #formTambah input,
    #formTambah select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 15px;
    }

    #formTambah button {
        background: #2563eb;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
    }

    #formTambah button:hover {
        background: #1e40af;
    }

        .footer-note {
            margin-top: 40px;
            font-size: 14px;
            color: #9ca3af;
        }

         /*btn-refresh*/
         .btn-refresh {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    font-weight: 600;
    font-size: 14px;
    padding: 10px 18px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 191, 255, 0.25);
}

.btn-refresh:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 191, 255, 0.4);
    background: linear-gradient(135deg, #43e97b, #38f9d7);
}

.btn-refresh:active {
    transform: scale(0.95);
}

.btn-refresh::before {
    content: "🔄";
    display: inline-block;
    font-size: 16px;
    animation: spinIcon 1s linear infinite paused;
}

/* aktifkan animasi saat hover */
.btn-refresh:hover::before {
    animation-play-state: running;
}

/* Container biar tombol Edit & Hapus sejajar */
td form, 
td a {
    display: inline-block;
    margin: 2px;
}

/* Tombol umum */
.btn {
    padding: 6px 14px;
    font-size: 14px;
    border-radius: 8px;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
}

/* Edit button */
a.btn-edit {
    background-color: #3498db;
    color: white;
    text-decoration: none;
}

a.btn-edit:hover {
    background-color: #2980b9;
}

/* Hapus button */
button.btn-danger {
    background-color: #e74c3c;
    color: white;
}

button.btn-danger:hover {
    background-color: #c0392b;
}


@keyframes spinIcon {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.btn {
  padding: 6px 12px;
  border-radius: 6px;
  text-decoration: none;
  display: inline-block;
  font-size: 14px;
}

.btn-edit {
  background: #10b981; /* hijau */
  color: #fff;
}

.btn-danger {
  background: #ef4444; /* merah */
  color: #fff;
  border: none;
  cursor: pointer;
}

.btn-primary {
  background: #2563eb; /* biru */
  color: #fff;
}


    /* --- MOBILE RESPONSIVE INVENTARIS --- */
@media (max-width: 768px) {
    .dashboard-container {
        margin: 70px auto 20px auto;   /* turun dikit biar lega */
        padding: 15px;
        width: 95%;
        max-width: 100%;
    }

    .dashboard-container h1 {
        font-size: 22px;
        text-align: center;
    }

    /* Summary cards stack */
    .summary-cards {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    /* Tombol aksi atas */
    .btn-add,
    .btn-year,
    .btn-refresh {
        font-size: 13px;
        padding: 8px 12px;
    }

    /* Tombol tambah, tahun, refresh jadi wrap kalau kecil */
    .dashboard-container > div[style*="justify-content: space-between"] {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    /* ✅ TABEL tetap tabel, tapi bisa digeser */
    .table-wrapper {
        width: 100%;
        overflow-x: auto;   /* bikin scroll horizontal */
        -webkit-overflow-scrolling: touch; /* biar smooth di iPhone */
    }

    table {
        width: 100%;
        min-width: 600px; /* biar struktur tabel tetap terjaga */
        border-collapse: collapse;
    }

    th, td {
        font-size: 13px;
        padding: 8px;
        white-space: nowrap; /* biar kolom ga turun ke bawah */
    }

    /* Tombol aksi di dalam tabel */
    td .btn {
        font-size: 12px;
        padding: 6px 10px;
        border-radius: 6px;
    }

    td div[style*="display:flex"] {
        flex-wrap: wrap;
        gap: 6px;
        justify-content: flex-start;
    }
}

    /* Form tambah data full width */
    #formTambah {
        width: 100%;
        padding: 15px;
        margin-top: 50px;
    }

    #formTambah input,
    #formTambah select,
    #formTambah button {
        font-size: 14px;
    }

    /* Tombol Mutasi - warna biru */
a.btn-primary {
    background-color: #2563eb !important; /* biru */
    color: #fff !important;
}

a.btn-primary:hover {
    background-color: #1d4ed8 !important; /* biru gelap saat hover */
}

.header-bar {
    display: flex;
    align-items: center; /* biar sejajar tengah vertikal */
    gap: 10px; /* jarak antara tombol dan teks */
    margin-bottom: 20px;
}


.btn-back:hover {
    color: #1e40af;
}

.header-bar h1 {
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
}

/* Modal overlay */
.modal {
  position: fixed;
  inset: 0;
  display: none; /* ditampilkan saat open */
  align-items: center;
  justify-content: center;
  z-index: 9999;
  padding: 24px;
}

/* Backdrop */
.modal .modal-backdrop {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.45);
}

/* Dialog */
.modal .modal-dialog {
  position: relative;
  width: 560px;
  max-width: calc(100% - 32px);
  background: #fff;
  border-radius: 12px;
  padding: 20px 20px 18px;
  box-shadow: 0 18px 40px rgba(2,6,23,0.2);
  z-index: 2;
}

/* Header */
.modal-header {
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  margin-bottom:8px;
}
.modal-header h3 {
  margin:0;
  font-size:18px;
  color:#111827;
}
.modal-close {
  background:transparent;
  border:none;
  font-size:22px;
  line-height:1;
  cursor:pointer;
  color:#6b7280;
}

/* Body */
.modal-body { color:#374151; font-size:14px; }

/* Show modal */
.modal.open { display:flex; }


.alert {
    padding: 12px 18px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background-color: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}


    </style>
</head>
<body>
@section('content')
    @include('layouts.sidebar')
    
    <!-- Dashboard -->

<div class="dashboard-container">
      @if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
    </div>
@endif
<div class="header-bar">
    <a href="/barang" class="btn-back">
        <i class="bi bi-arrow-left-circle"></i>
    </a>
    <h1>Inventaris Ruangan {{ ucfirst($ruangan) }}</h1>
</div>

    <!-- Summary Cards -->
<div class="summary-cards" style="margin-bottom: 30px;">
    <div class="card" style="background: #e0f2fe;">
        <i class="bi bi-box-seam" style="color: #0284c7;"></i>
        <div class="card-title">Total Inventaris</div>
        <div class="card-data">{{ $total ?? 0 }}</div>

    </div>
    <div class="card" style="background: #dcfce7;">
        <i class="bi bi-check-circle" style="color: #16a34a;"></i>
        <div class="card-title">Barang Baik</div>
        <div class="card-data">{{ $baik ?? 0 }}</div>
    </div>
    <div class="card" style="background: #fee2e2;">
        <i class="bi bi-exclamation-triangle" style="color: #dc2626;"></i>
        <div class="card-title">Barang Rusak</div>
        <div class="card-data">{{ $rusak ?? 0}}</div>
    </div>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
<!-- Tombol Tambah -->
<button id="btnTambah" class="btn-add" type="button">
    <i class="bi bi-plus-circle"></i> Tambah Data
</button>

<!-- JavaScript untuk Toggle Form -->
<script>
    document.getElementById('btnTambah').addEventListener('click', function() {
        var form = document.getElementById('formTambah');
        form.style.display = (form.style.display === 'none') ? 'block' : 'none';
    });
</script>


<!-- Navigasi Tahun (Dummy) -->
  <div style="display: flex; align-items: center; gap: 10px;">
    <a href="?tahun={{ $tahun - 1 }}" class="btn-year"><i class="bi bi-chevron-left"></i></a>
    <span style="font-weight: bold; font-size: 16px;">{{ $tahun }}</span>
    <a href="?tahun={{ $tahun + 1 }}" class="btn-year"><i class="bi bi-chevron-right"></i></a>
</div>

<form action="{{ route('barang.refresh', $ruangan) }}" method="POST">
    @csrf
    <button type="submit" class="btn-refresh">
        Refresh
    </button>
</form>


    </div>

    <!-- Filter Pencarian -->
<div style="margin-bottom: 15px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
    <input type="text" id="searchInput" placeholder="Cari barang..." 
           style="flex:1; padding:10px; border:1px solid #000000ff; border-radius:8px; font-size:14px;">
    <button onclick="resetFilter()" 
            style="background:#6b7280; color:white; padding:10px 18px; border:none; border-radius:8px; font-weight:600; cursor:pointer;">
        Reset
    </button>
</div>


<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Jenis Barang</th>
                <th>No Inventaris</th>
                <th>Volume</th>
                <th>Satuan</th>
                <th>Merk</th>
                <th>Tahun Perolehan</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @php
    $jenisOrder = [
        'Peralatan Kantor' => 1,
        'Meubeler' => 2,
        'Fasilitas Ruangan' => 3,
        'Komputer' => 4,
        'Alat Rumah Tangga' => 5,
        'Barang Lain' => 6,
    ];
@endphp
@foreach ($jenisOrder as $namaJenis => $nomor)
    @if(isset($grouped[$namaJenis]))
        <tr class="table-group-header">
            <td colspan="9 " >{{ $nomor }}. {{ $namaJenis }}</td>
        </tr>

        @php $subTotalVolume = 0; @endphp

        @foreach ($grouped[$namaJenis] as $item)
        <tr>
            <td >{{ $item->nama }}</td>
            <td>{{ $item->jenis_barang }}</td>
            <td>{{ $item->no_inventaris }}</td>
            <td>{{ $item->volume }}</td>
            <td>{{ $item->satuan }}</td>
            <td>{{ $item->merk }}</td>
            <td>{{ $item->tahun_perolehan }}</td>
            <td>{{ $item->keterangan }}</td>
            <td>
    <div style="display:flex; gap:8px; align-items:center;">
        @if($item->status_rusak === 'approved')
            <!-- Kalau barang sudah disetujui rusak -->
            <span style="color: #dc2626; font-weight:600;">
                Barang ini telah disetujui rusak
            </span>

            <!-- Tombol Hapus -->
            <form action="{{ route('inventaris.destroy', ['ruangan' => $ruangan, 'id' => $item->id]) }}" 
                  method="POST" 
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        @else
            <!-- Kalau barang belum disetujui rusak -->
            <!-- Tombol Edit -->
            <a href="{{ route('inventaris.edit', ['ruangan' => $ruangan, 'id' => $item->id]) }}" 
               class="btn btn-edit">Edit</a>

            <!-- Tombol Hapus -->
            <form action="{{ route('inventaris.destroy', ['ruangan' => $ruangan, 'id' => $item->id]) }}" 
                  method="POST" 
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>

            <!-- Tombol Mutasi -->
            <button type="button"
                    class="btn btn-primary btn-open-mutasi"
                    data-id="{{ $item->id }}"
                    data-nama="{{ $item->nama }}"
                    data-no="{{ $item->no_inventaris }}"
                    data-ruangan="{{ $item->ruangan ?? '' }}">
                Mutasi
            </button>
        @endif
    </div>
</td>

</a>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".link-hapus").forEach(link => {
        link.addEventListener("click", async (e) => {
            e.preventDefault(); // cegah reload

            if (!confirm("Yakin hapus data ini?")) return;

            const url = link.getAttribute("href");
            const row = link.closest("tr");

            try {
                let res = await fetch(url, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json",
                    }
                });

                if (!res.ok) throw new Error("Gagal hapus");

                row.remove(); // baris langsung hilang
                alert("Data berhasil dihapus");
            } catch (err) {
                console.error(err);
                alert("Terjadi kesalahan saat menghapus data.");
            }
        });
    });
});
</script>

            </td>
        </tr>
        @php $subTotalVolume += $item->volume; @endphp
        @endforeach

        <tr class="table-subtotal">
            <td colspan="9">Subtotal: {{ $subTotalVolume }}</td>
        </tr>
    @endif
@endforeach

</tbody>

    </table>
    </div>

<!-- Form Tambah Data -->
<div id="formTambah" style="display:none;">
    <form action="{{ route('inventaris.store', ['ruangan' => $ruangan]) }}" method="POST">
        @csrf
        <label>Nama Barang</label>
        <input type="text" name="nama" required>

    <div class="mb-3">
        <label for="jenis_barang" class="form-label">Jenis Barang</label>
    <select name="jenis_barang" id="jenis_barang" class="form-control" required>
        <option value="" disabled selected>Pilih jenis barang</option>
        <option value="Peralatan Kantor" data-kode="01">Peralatan Kantor</option>
        <option value="Meubeler" data-kode="02">Meubeler</option>
        <option value="Fasilitas Ruangan" data-kode="03">Fasilitas Ruangan</option>
        <option value="Komputer" data-kode="04">Komputer</option>
        <option value="Alat Rumah Tangga" data-kode="05">Alat Rumah Tangga</option>
        <option value="Barang Lain" data-kode="06">Barang Lain</option>
    </select>
    </div>

        <div class="mb-3">
    <label for="volume" class="form-label">Volume</label>
    <input type="number" name="volume" id="volume" class="form-control" required>
</div>

<div class="mb-3">
    <label for="bulan" class="form-label">Bulan Perolehan</label>
    <select name="bulan" id="bulan" class="form-control" required>
        <option value="I">Januari</option>
        <option value="II">Februari</option>
        <option value="III">Maret</option>
        <option value="IV">April</option>
        <option value="V">Mei</option>
        <option value="VI">Juni</option>
        <option value="VII">Juli</option>
        <option value="VIII">Agustus</option>
        <option value="IX">September</option>
        <option value="X">Oktober</option>
        <option value="XI">November</option>
        <option value="XII">Desember</option>
    </select>
</div>

        <div class="form-group">
    <label for="satuan">Satuan</label>
    <input type="text" name="satuan" class="form-control" required>
</div>


        <label>Merk</label>
        <input type="text" name="merk" required>

        <div class="mb-3">
    <label for="tahun_perolehan" class="form-label">Tahun Perolehan</label>
    <input type="number" name="tahun_perolehan" id="tahun_perolehan" class="form-control" required>
</div>

<div class="mb-3">
    <label for="no_inventaris" class="form-label">Kode Inventaris</label>
    <input type="text" name="no_inventaris" id="no_inventaris" class="form-control" readonly>
</div>


        <label>Keterangan</label>
        <select name="keterangan" required>
            <option value="">-- Pilih Kondisi --</option>
            <option value="baik">Baik</option>
        </select>

        <button type="submit">Simpan</button>
    </form>
</div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisBarang = document.getElementById('jenis_barang');
    const volume = document.getElementById('volume');
    const bulan = document.getElementById('bulan');
    const tahun = document.getElementById('tahun_perolehan');
    const kodeInventaris = document.getElementById('no_inventaris');

    function generateKode() {
        if (!jenisBarang.value || !bulan.value || !tahun.value) return;

        let kodeJenis = jenisBarang.options[jenisBarang.selectedIndex].dataset.kode;
        let kodeRuangan = ""; // bisa dinamis kalau ada dropdown ruangan
        let kodeDivisi = "MTS";
        let urutan = document.getElementById('urutan_barang')?.value || "0001";
        let bulanKode = bulan.value;
        let tahunKode = tahun.value;

        kodeInventaris.value = `D6/${kodeJenis}/${urutan}/${kodeRuangan}/${kodeDivisi}/${bulanKode}/${tahunKode}`;
    }

    jenisBarang.addEventListener('change', generateKode);
    bulan.addEventListener('change', generateKode);
    tahun.addEventListener('input', generateKode);
});
</script>

    <script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("tbody tr");

    rows.forEach(row => {
        // skip row yang jadi header jenis atau subtotal
        if (row.classList.contains("table-group-header") || row.classList.contains("table-subtotal")) return;

        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

function resetFilter() {
    document.getElementById("searchInput").value = "";
    let rows = document.querySelectorAll("tbody tr");
    rows.forEach(row => {
        row.style.display = "";
    });
}
</script>


<!-- ===== Modal Mutasi (satu instance, dipakai ulang) ===== -->
<div id="mutasiModal" class="modal" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="modal-backdrop" data-close></div>

  <div class="modal-dialog" role="document" aria-labelledby="mutasiTitle">
    <header class="modal-header">
      <h3 id="mutasiTitle">Mutasi Inventaris</h3>
      <button type="button" class="modal-close" aria-label="Tutup" data-close>&times;</button>
    </header>

    <div class="modal-body">
      <p style="color:#6b7280;margin-bottom:12px">
        <strong>Barang:</strong> <span id="mutasiTitleName">—</span>
      </p>

      <form id="mutasiForm" method="POST" data-action-template="{{ url('mutasi/___ID___') }}">
        @csrf
        <input type="hidden" name="inventaris_id" id="mutasi_inventaris_id" value="">

        <label for="mutasi_ruangan_tujuan" style="display:block;font-weight:600;margin-bottom:6px">Ruangan Tujuan</label>
        <select name="ruangan_tujuan" id="mutasi_ruangan_tujuan" required
                style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;background:#f9fafb;margin-bottom:14px">
            <option value="">-- pilih ruangan tujuan --</option>
            @foreach($daftarRuangan as $r)
              <option value="{{ $r }}">{{ $r }}</option>
            @endforeach
        </select>

        <div style="display:flex;flex-direction:column;gap:10px;margin-top:8px">
          <button type="submit" class="btn btn-primary" style="width:100%;padding:12px 16px;">
            Ajukan Mutasi
          </button>

          <button type="button" class="btn btn-secondary" data-close style="width:100%;padding:12px 16px;">
            Batal
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- NOTE:
 - data-action-template berisi URL template: url('mutasi/___ID___') -> JS akan ganti ___ID___ dengan id nyata.
 - pastikan url('mutasi/___ID___') sesuai dengan route mutasi.store kamu; jika route berbeda ubah template tersebut.
-->

<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('mutasiModal');
  const modalDialog = modal.querySelector('.modal-dialog');
  const form = document.getElementById('mutasiForm');
  const actionTemplate = form.getAttribute('data-action-template'); // e.g. /mutasi/___ID___
  const titleName = document.getElementById('mutasiTitleName');
  const inputInventarisId = document.getElementById('mutasi_inventaris_id');
  const ruanganSelect = document.getElementById('mutasi_ruangan_tujuan');

  // open buttons
  document.querySelectorAll('.btn-open-mutasi').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      const nama = btn.dataset.nama || '—';
      const no = btn.dataset.no || '';
      const ruangan = btn.dataset.ruangan || '';

      // isi teks header
      titleName.textContent = nama + (no ? (' — ' + no) : '');

      // isi inventaris id hidden
      inputInventarisId.value = id;

      // set action URL dengan mengganti placeholder
      if (actionTemplate && actionTemplate.includes('___ID___')) {
        form.action = actionTemplate.replace('___ID___', id);
      } else {
        // fallback: let form.action tetap
      }

      // disable option ruangan yang sama dengan ruangan sekarang
      Array.from(ruanganSelect.options).forEach(opt => {
        opt.disabled = (opt.value === ruangan);
      });
      // reset selection
      ruanganSelect.value = '';

      // buka modal
      modal.classList.add('open');

      // fokus ke select
      setTimeout(() => ruanganSelect.focus(), 80);
    });
  });

  // close handlers (any element with [data-close] or backdrop)
  modal.querySelectorAll('[data-close]').forEach(el => {
    el.addEventListener('click', closeModal);
  });

  // click outside to close (klik di backdrop)
  modal.querySelector('.modal-backdrop').addEventListener('click', closeModal);

  // ESC to close
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
  });

  function closeModal() {
    modal.classList.remove('open');
    // optional: clear fields
    inputInventarisId.value = '';
    titleName.textContent = '—';
  }
});
</script>


</body>
</html>