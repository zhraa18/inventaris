<!-- resources/views/dashboard/index.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Ruangan </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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

td a:last-child {
    background-color: #ef4444;
    color: white;
}

td a:last-child:hover {
    background-color: #dc2626;
}

 @media (max-width: 768px) {
            .dashboard-container {
                margin: 20px auto; /* biar tengah */
                width: 95%;        /* biar pas di layar kecil */
            }

            .dashboard-container h2 {
                margin-top: 28px;
                text-align: center;
            }
            .table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch; /* biar halus di iOS */
            }

            .table-wrapper table {
                min-width: 600px; /* biar tabel bisa digeser ke kanan-kiri */
            }
        }
    </style>
</head>
<body>
@section('content')
    @include('layouts.sidebar')
    
    <!-- ✅ Dashboard Container hanya sekali -->
    <div class="dashboard-container">

        <h2>Daftar Mutasi Barang</h2>

        {{-- Tampilkan notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table>
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jenis Barang</th>
                    <th>Ruangan Asal</th>
                    <th>Ruangan Tujuan</th>
                    <th>Tanggal Usulan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mutasi as $index => $m)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $m->inventaris->nama ?? '-' }}</td>
                        <td>{{ $m->inventaris->jenis_barang ?? '-' }}</td>
                        <td>{{ $m->ruangan_asal }}</td>
                        <td>{{ $m->ruangan_tujuan }}</td>
                        <td>{{ $m->tanggal_mutasi }}</td>
                        <td>
                            @if($m->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($m->status === 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($m->status === 'rejected')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            @if($m->status === 'pending')
                                <form action="{{ route('mutasi.approve', $m->id_mutasi) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui mutasi ini?')">
                                        Approve
                                    </button>
                                </form>
                                <form action="{{ route('mutasi.reject', $m->id_mutasi) }}" method="POST" style="display:inline-block; margin-left:4px">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak mutasi ini?')">
                                        Reject
                                    </button>
                                </form>
                            @else
                                <em>Tidak ada aksi</em>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada usulan mutasi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    </div> 
</body>
</html>
