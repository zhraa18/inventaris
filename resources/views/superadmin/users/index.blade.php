<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts & Bootstrap Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 40px 20px;
        }

        /* Container */
        .dashboard-container {
            margin-left: 260px; /* ruang untuk sidebar */
            margin-right: 20px;
            margin-top: 60px;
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

        /* Tombol Tambah */
        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 20px;
            transition: all 0.2s ease;
        }
        .btn-add:hover {
            background: #1e40af;
            box-shadow: 0 6px 18px rgba(37,99,235,0.15);
        }

        /* Tabel */
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
        }
        thead {
            background: #2563eb;
            color: #fff;
        }
        thead th {
            padding: 14px;
            font-weight: 600;
            text-align: left;
            font-size: 14px;
        }
        tbody tr:nth-child(even) { background: #f9fafb; }
        tbody tr:hover { background: #eef2ff; }
        tbody td {
            padding: 14px;
            font-size: 14px;
            color: #374151;
            vertical-align: middle;
        }

        /* Tombol aksi */
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 16px;
        }
        .btn-edit {
            background: #10b981;
            color: #fff;
        }
        .btn-edit:hover { background: #059669; }

        .btn-delete {
            background: #ef4444;
            color: #fff;
        }
        .btn-delete:hover { background: #b91c1c; }

        @media (max-width: 768px) {
            .dashboard-container { padding: 20px; }
            thead { font-size: 12px; }
            tbody td { font-size: 12px; }
        }
        /* Style untuk tombol edit dan hapus */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 12px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    margin-right: 6px;
    min-width: 60px;
}

.btn-sm {
    padding: 6px 10px;
    font-size: 11px;
    min-width: 50px;
}

.btn-warning {
    background: #f59e0b;
    color: #fff;
    border: 1px solid #f59e0b;
}

.btn-warning:hover {
    background: #d97706;
    border-color: #d97706;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.btn-danger {
    background: #ef4444;
    color: #fff;
    border: 1px solid #ef4444;
}

.btn-danger:hover {
    background: #dc2626;
    border-color: #dc2626;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

/* Style untuk form inline */
form[style*="display:inline"] {
    display: inline !important;
    margin-left: 2px;
}

/* Responsif untuk mobile */
@media (max-width: 768px) {
    .btn-sm {
        padding: 4px 8px;
        font-size: 10px;
        min-width: 45px;
    }
    
    td .btn {
        margin-bottom: 4px;
        display: block;
        width: 100%;
    }
    
    form[style*="display:inline"] {
        display: block !important;
        margin-left: 0;
        margin-top: 4px;
    }
}
    </style>
</head>

<body>
    @section('content')
    @include('layouts.sidebar')

    <div class="dashboard-container">
        <h2>Manajemen User</h2>

        <a href="{{ route('users.create') }}" class="btn-add">
            <i class="bi bi-plus-circle"></i> Tambah User
        </a>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>NIPP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->nipp }}</td>
                <td>{{ $u->nama }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->role }}</td>
                <td>{{ $u->alamat }}</td>
                <td>
                    <form action="{{ route('users.destroy', $u->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus user ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
            </table>
        </div>
    </div>
</body>
</html>
