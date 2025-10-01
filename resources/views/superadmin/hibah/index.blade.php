<!-- resources/views/dashboard/index.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Ruangan </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            margin-left: 270px;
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

           .dashboard-container h2 {
            font-size: 30px;
            color: #1f2937;
            margin-bottom: 15px;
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
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    margin-bottom: 15px;
    transition: background-color 0.3s ease;
}

.btn-back:hover {
    background-color: #4b5563;
}

        /* tombol */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color .2s ease;
        }
        .btn-add { background: #2563eb; color: white; }
        .btn-add:hover { background: #1e40af; }
        .btn-detail { background: #10b981; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 14px;}
        .btn-detail:hover { background: #059669; }

        /* tabel */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 12px rgba(0,0,0,0.05);
        }
        thead tr { background: #2563eb; color: white; }
        th, td {
            padding: 12px 14px;
            text-align: left;
        }
        tr:nth-child(even) { background: #f9fafb; }
        tr:hover td { background: #f3f4f6; }

        /* navigasi tahun */
        .year-nav {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        .year-nav a {
            padding: 6px 10px;
            background: #e5e7eb;
            border-radius: 6px;
            text-decoration: none;
            color: #374151;
            font-weight: 600;
        }
        .year-nav span {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }

        .btn-delete {
    background: #ef4444; 
    color: white; 
    padding: 6px 12px; 
    border: none; 
    border-radius: 6px; 
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.2s ease;
}
.btn-delete:hover {
    background: #dc2626;
}

       /* --- MOBILE RESPONSIVE HIBAH --- */
@media (max-width: 768px) {
    .dashboard-container {
        margin: 70px auto 20px auto;   /* turun dikit biar lega */
        padding: 15px;
        width: 95%;
        max-width: 100%;
    }

    .dashboard-container h2 {
        font-size: 22px;
        text-align: center;
        margin-bottom: 15px;
    }

    /* Tombol tambah data di HP: kiri, full-width opsional */
    .btn-add {
        font-size: 14px;
        padding: 10px 14px;
        width: auto;             /* jangan full biar lebih rapi */
        align: left;
    }

    /* Wrapper tombol tambah */
    .btn-add-wrapper {
        display: flex;
        justify-content: flex-start; /* kiri */
        margin-bottom: 12px;
    }

    /* Navigasi tahun juga ke kiri */
    .year-nav {
        justify-content: flex-start;
        margin: 15px 0;
    }

    /* Tabel tetap tabel tapi bisa digeser */
    table {
        width: 100%;
        min-width: 600px; /* biar struktur tabel ga pecah */
        font-size: 13px;
    }

    .table-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    th, td {
        padding: 10px;
        white-space: nowrap;
    }

    /* Aksi: sejajar, tidak wrap */
    td[style*="display: flex"] {
        flex-wrap: nowrap;          /* jangan turun ke bawah */
        justify-content: flex-start; /* rata kiri */
        gap: 8px;
    }

    .btn-detail,
    .btn-delete {
        flex: 0 0 auto;            /* tetap sesuai ukuran konten */
        font-size: 14px;
        padding: 8px 12px;
        min-width: 90px;           /* biar pas, ga kepotong */
        text-align: center;
    }

    .btn-delete i,
    .btn-detail i {
        margin-right: 4px;
    }
}


/* ✅ Atur agar dashboard di tengah saat mobile */
@media (max-width: 768px) {
    .dashboard-container {
        margin: 20px auto; /* biar tengah */
        width: 95%;        /* biar pas di layar kecil */
    }

    .filter-form {
        flex-direction: column; /* filter stack ke bawah */
        align-items: stretch;
    }

    .filter-button {
        width: 100%; /* tombol full width di mobile */
        justify-content: center;
    }
}

/* ✅ Wrapper tabel untuk scroll horizontal */
.table-wrapper {
    overflow-x: auto;
    margin-top: 10px;
}

.table-wrapper table {
    min-width: 600px; /* biar ada scroll kalau kolom kebanyakan */
}


    </style>
</head>
<body>
@section('content')
    @include('layouts.sidebar')
    
    <!-- ✅ Dashboard Container hanya sekali -->
    <div class="dashboard-container">
        <h2>Daftar Hibah Barang</h2>

        <!-- Tombol tambah -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 15px;">
            <a href="{{ route('hibah.create') }}" class="btn btn-add">
                <i class="bi bi-plus-circle"></i> Tambah Data
            </a>
        </div>

        <!-- Navigasi tahun -->
        <div class="year-nav">
            <a href="{{ route('hibah.index', ['tahun' => $tahun-1]) }}">&laquo;</a>
            <span>{{ $tahun }}</span>
            <a href="{{ route('hibah.index', ['tahun' => $tahun+1]) }}">&raquo;</a>
        </div>

        <!-- Tabel rangkuman hibah -->
         <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Tahun</th>
                    <th>Unit Hibah</th>
                    <th>Ruangan</th>
                    <th>Volume</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tb_hibah->groupBy('unit_hibah') as $unit => $rows)
    @if(!empty($unit))
        <tr>
           <td>{{ \Carbon\Carbon::parse($rows->first()->tanggal)->format('Y-m-d') }}</td>
            <td>{{ $rows->first()->tahun }}</td>
            <td>{{ $unit }}</td>
            <td>{{ $rows->first()->lokasi_barang }}</td>
            <td>{{ $rows->sum('volume') }}</td>
           <td style="display: flex; gap: 6px;">
    <!-- Tombol Detail -->
    <a href="{{ route('hibah.show', [
        'unit'  => $unit,
        'tahun' => $rows->first()->tahun
    ]) }}" class="btn-detail">
        <i class="bi bi-eye"></i> Detail
    </a>

    <!-- Tombol Hapus -->
   <form action="{{ route('hibah.destroyGroup', ['unit' => $unit, 'tahun' => $rows->first()->tahun]) }}" 
      method="POST" 
      onsubmit="return confirm('Yakin ingin menghapus semua hibah dari unit ini pada tahun {{ $rows->first()->tahun }}?')" 
      style="margin:0;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-delete">
        <i class="bi bi-trash"></i>
    </button>
</form>

</td>

        </tr>
    @endif
@empty
    <tr>
        <td colspan="6">Tidak ada data hibah</td>
    </tr>
@endforelse


</tbody>
        </table>
    </div>

    </div> 
</body>
</html>
