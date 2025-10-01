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
        box-shadow: 0 16px 32px rgba(0, 0, 0, 0.08);
        width: calc(100% - 280px);
        max-width: 100%;
        overflow-x: auto;
    }

           .dashboard-container h2 {
            font-size: 30px;
            color: #1f2937;
            margin-bottom: 15px;
            text-align: center;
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

         /* --- MOBILE RESPONSIVE SCROLL UNTUK TABEL --- */
        @media (max-width: 768px) {
            .dashboard-container {
                margin: 20px auto; /* biar tengah */
                width: 95%;        /* biar pas di layar kecil */
            }

            .dashboard-container h2 {
                margin-top: 25px;
            }
            .table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch; /* biar halus di iOS */
            }

            .table-wrapper table {
                min-width: 600px; /* biar tabel bisa digeser ke kanan-kiri */
            }
        }

        /* Styling untuk tombol Approve dan Tolak */
.btn-success {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    text-decoration: none;
    margin-right: 8px;
    position: relative;
    overflow: hidden;
}

.btn-success::before {
    content: '✓';
    font-weight: bold;
    font-size: 14px;
    margin-right: 4px;
}

.btn-success:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
}

.btn-success:active {
    transform: translateY(0);
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
}

.btn-danger {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-danger::before {
    content: '✕';
    font-weight: bold;
    font-size: 14px;
    margin-right: 4px;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(239, 68, 68, 0.35);
}

.btn-danger:active {
    transform: translateY(0);
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
}

/* Container untuk tombol agar rapi */
form[action*="approve"], 
form[action*="tolak"] {
    display: inline-block;
    margin: 2px;
}

/* Styling untuk badge status */
.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.bg-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
}

.bg-secondary {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
    box-shadow: 0 2px 8px rgba(107, 114, 128, 0.2);
}

/* Efek shimmer untuk tombol */
.btn-success::after,
.btn-danger::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-success:hover::after,
.btn-danger:hover::after {
    left: 100%;
}

/* Responsive untuk mobile */
@media (max-width: 768px) {
    .btn-success,
    .btn-danger {
        padding: 6px 12px;
        font-size: 12px;
        margin: 1px;
    }
    
    .btn-success::before,
    .btn-danger::before {
        font-size: 12px;
    }
}


    </style>
</head>
<body>
@section('content')
    @include('layouts.sidebar')
    
    <!-- ✅ Dashboard Container hanya sekali -->
    <div class="dashboard-container">
        <h2>Daftar Barang Rusak </h2>

        <div class="table-wrapper">
       <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Jenis Barang</th>
                <th>No Inventaris</th>
                <th>Ruangan </th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barangRusak as $barang)
    <tr>
        <td>{{ $barang->nama }}</td>
        <td>{{ $barang->jenis_barang}}</td>
        <td>{{ $barang->no_inventaris }}</td>
        <td>{{ $barang->ruangan   }}</td>
        <td>
            @if ($barang->status_rusak === 'pending')
                <form action="{{ route('barang.approve', $barang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-success">Approve</button>
                </form>

                <form action="{{ route('barang.tolak', $barang->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </form>
            @elseif ($barang->status_rusak === 'approved')
                <span class="badge bg-success">Disetujui</span>
            @elseif ($barang->status_rusak === 'rejected')
                <span class="badge bg-secondary">Ditolak</span>
            @endif
        </td>
    </tr>
@endforeach

        </tbody>
    </table>
</div>

    </div> 
</body>
</html>
