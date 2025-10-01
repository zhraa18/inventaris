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
h2{ font-size:24px; margin-bottom:16px; }
        .btn-back{ display:inline-flex; align-items:center; gap:6px; background:#6b7280; color:#fff; padding:8px 14px; border-radius:8px; text-decoration:none; font-weight:600; margin-bottom:16px; }
        table{ width:100%; border-collapse:separate; border-spacing:0; border-radius:12px; overflow:hidden; box-shadow:0 6px 12px rgba(0,0,0,0.05); background:#fff; }
        thead tr{ background:#2563eb; }
        th{ color:#fff; font-weight:600; padding:12px 14px; text-align:left; }
        td{ padding:12px 14px; border-bottom:1px solid #f1f5f9; }
        tr:last-child td{ border-bottom:none; }

/* --- MOBILE RESPONSIVE SCROLL UNTUK TABEL --- */
/* ✅ Atur agar dashboard di tengah saat mobile */
@media (max-width: 768px) {
    .dashboard-container {
        margin: 20px auto; /* biar tengah */
        width: 95%;        /* biar pas di layar kecil */
    }

    .dashboard-container h2 {
        margin-top: 45px;
        text-align: center;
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
       <h2>Detail Hibah — {{ $unit }} ({{ $tahun }})</h2>

    <a href="{{ route('hibah.index') }}" class="btn-back">
        <i class="bi bi-arrow-left-circle"></i> Kembali
    </a>

    <div class="table-wrapper">
    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Jenis</th>
            <th>Nama Barang</th>
            <th>Merk</th>
            <th>Lokasi Barang</th>
            <th>No Inventaris</th>
        </tr>
        </thead>
        <tbody>
        @forelse($details as $i => $d)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $d['jenis'] }}</td>
                <td>{{ $d['nama_barang'] }}</td>
                <td>{{ $d['merk'] }}</td>
                <td>{{ $d['lokasi_barang'] }}</td>
                <td>{{ $d['no_inventaris'] }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Tidak ada data detail.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

    </div> 
</body>
</html>
