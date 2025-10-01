<!-- resources/views/dashboard/index.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            position: relative;
        }

        /* Fixed sidebar space */
        .sidebar-spacer {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: -1;
        }

        /* Profile box - tetap fixed di kanan atas */
        .profile-box {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 50px;
            padding: 12px 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1000;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .profile-box img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-box span {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
        }

        /* Main dashboard container */
        .dashboard-container {
            margin-left: 260px;
            margin-right: 20px;
            margin-top: 20px;
            margin-bottom: 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
        }

        /* Header section */
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .dashboard-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }

        /* Content wrapper */
        .dashboard-content {
            padding: 30px;
        }

        /* Search form styling */
        .search-form {
            padding: 20px;
            margin-bottom: 30px;
        }

        .search-form:focus-within {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-controls {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            
        }

        .search-input {
            flex: 1;
            min-width: 250px;
            padding: 14px 18px;
            border: 2px solid #000000ff;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 500;
            background: white;
            transition: all 0.3s ease;
            color: #374151;
        }

        .search-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-input::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }

        /* Button styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-search {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
        }

        .btn-reset {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(107, 114, 128, 0.4);
        }

        .btn i {
            font-size: 16px;
        }

        /* Table container dengan scroll horizontal */
        .table-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }

        .table-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Custom scrollbar */
        .table-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .table-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .table-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 700px;
        }

        thead {
            background: linear-gradient(135deg, #1e40af 0%, #3730a3 100%);
        }

        th {
            padding: 18px 16px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        td {
            padding: 16px;
            font-size: 14px;
            color: #374151;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 500;
        }

        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:hover {
            background: #e0f2fe;
            transform: scale(1.001);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Subtotal styling */
        .subtotal-box {
            margin-top: 20px;
            padding: 20px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 16px;
            font-weight: 600;
            font-size: 16px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            color: #d1d5db;
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .empty-state p {
            font-size: 14px;
        }

        /* Hide pagination completely */
        nav[role="navigation"],
        .pagination,
        div:has(> nav[role="navigation"]) {
            display: none !important;
        }

        /* Hide all SVG elements */
        svg {
            display: none !important;
        }

        /* Mobile responsive */
        @media (max-width: 1024px) {
            .dashboard-container {
                margin-left: 20px;
                margin-right: 20px;
                border-radius: 16px;
            }

            .sidebar-spacer {
                display: none;
            }

            .dashboard-header {
                padding: 25px 20px;
                text-align: center;
            }

            .dashboard-header h1 {
                font-size: 28px;
            }

            .dashboard-content {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                margin: 10px;
                border-radius: 12px;
            }

            .profile-box {
                top: 10px;
                right: 10px;
                padding: 10px 16px;
            }

            .profile-box span {
                display: none;
            }

            .dashboard-header {
                padding: 20px 15px;
            }

            .dashboard-header h1 {
                font-size: 24px;
            }

            .dashboard-content {
                padding: 15px;
            }

            .search-form {
                padding: 15px;
                margin-bottom: 20px;
            }

            .search-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .search-input {
                min-width: 100%;
                margin-top: 32px;
                margin-bottom: 10px;
            }

            .btn {
                justify-content: center;
                padding: 12px 18px;
            }

            .table-container {
                border-radius: 12px;
                margin: 0 -5px;
            }

            .table-scroll {
                margin: 0;
            }

            table {
                min-width: 600px;
                font-size: 13px;
            }

            th {
                padding: 14px 12px;
                font-size: 12px;
            }

            td {
                padding: 12px;
                font-size: 13px;
            }

            .subtotal-box {
                margin: 15px 0;
                padding: 16px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .dashboard-container {
                margin: 5px;
            }

            .dashboard-header h1 {
                font-size: 20px;
            }

            .search-form {
                padding: 12px;
            }

            .search-input {
                padding: 12px 14px;
                font-size: 14px;
            }

            .btn {
                padding: 10px 16px;
                font-size: 13px;
            }

            table {
                min-width: 550px;
            }

            th, td {
                padding: 10px 8px;
                font-size: 12px;
            }
        }

        /* Loading animation */
        .loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Focus styles for accessibility */
        .btn:focus,
        .search-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        .search-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.filter-group {
    display: flex;
    flex: 1;
    gap: 12px;
    flex-wrap: wrap;
}

.button-group {
    display: flex;
    gap: 10px;
    flex-shrink: 0; /* jangan biarkan tombol mengecil */
}

/* Mobile */
@media (max-width: 768px) {
    .search-controls {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-group {
        flex-direction: column;
        gap: 10px;
    }

    .button-group {
        justify-content: center;
        margin-top: 10px;
    }
}

    </style>
</head>
<body>
@section('content')
    @include('layouts.sidebar')
    
    <div class="sidebar-spacer"></div>

    <!-- Dashboard Container -->
    <div class="dashboard-container">
    
        <!-- Content -->
        <div class="dashboard-content">
            <!-- Search Form -->
             
            <div class="search-form">
                <form method="GET" action="{{ route('pimpinan.barang') }}">
                    
                    <div class="search-controls">
    <div class="filter-group">
        <input type="text" name="search" value="{{ $keyword }}"
            placeholder="Cari nama barang, merk, atau nomor inventaris..."
            class="search-input">

        <select name="keterangan" class="search-input">
            <option value="">-- Semua Keterangan --</option>
            @foreach($keteranganList as $ket)
                <option value="{{ $ket }}" {{ request('keterangan') == $ket ? 'selected' : '' }}>
                    {{ $ket }}
                </option>
            @endforeach
        </select>

        <select name="ruangan" class="search-input">
            <option value="">-- Semua Ruangan --</option>
            @foreach($ruanganList as $r)
                <option value="{{ $r }}" {{ request('ruangan') == $r ? 'selected' : '' }}>
                    {{ $r }}
                </option>
            @endforeach
        </select>

        <select name="tahun" class="search-input">
            <option value="">-- Semua Tahun --</option>
            @foreach($tahunList as $t)
                <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>
                    {{ $t }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="button-group">
        <button type="submit" class="btn btn-search">
            <i class="bi bi-search"></i> Cari
        </button>
        <a href="{{ route('pimpinan.barang') }}" class="btn btn-reset">
            <i class="bi bi-arrow-clockwise"></i> Reset
        </a>
    </div>
</div>

</div>

                </form>
            </div>

            <!-- Table Container -->
            <div class="table-container">
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>No Inventaris</th>
                                <th>Volume</th>
                                <th>Satuan</th>
                                <th>Merk</th>
                                <th>Tahun Perolehan</th>
                                <th>Ruangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->no_inventaris }}</td>
                                    <td>{{ $item->volume }}</td>
                                    <td>{{ $item->satuan }}</td>
                                    <td>{{ $item->merk }}</td>
                                    <td>{{ $item->tahun_perolehan }}</td>
                                    <td>{{ $item->ruangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h3>Tidak ada data ditemukan</h3>
                                        <p>Coba gunakan kata kunci pencarian yang berbeda</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Subtotal -->
            @if($subtotal !== null)
                <div class="subtotal-box">
                    <i class="bi bi-calculator"></i> 
                    Subtotal: {{ $subtotal }} barang ditemukan
                </div>
            @endif
        </div>
    </div>
</body>
</html>