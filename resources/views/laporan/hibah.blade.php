<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Ruangan </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- ✅ Tambahkan Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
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

       /* Dashboard container fix center */
       /* Dashboard container fix center - SOLUSI TERPUSAT SEMPURNA */
        .dashboard-container {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            margin-left: 125px; /* Setengah dari sidebar width (250px/2) untuk offset sidebar */
            margin-top: 15px;
            margin-bottom: 15px;
            background: #ffffff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.1);
            width: 95%;
            max-width: 1200px;
            overflow-x: auto;
        }
        .dashboard-container h1 {
            font-size: 30px;
            color: #1f2937;
            margin-top: 27px;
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

        .btn-detail { 
            background: #10b981; 
            color: white; 
            padding: 6px 12px; 
            border-radius: 6px; 
            text-decoration: none; 
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-detail:hover { 
            background: #059669; 
        }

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

        /* Navigation Styles */
        .nav-container {
            margin-bottom: 30px;
            margin-top: 15px;
        }
        
        .nav-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        
        .nav-link:hover::before {
            left: 100%;
        }
        
        .nav-link i {
            font-size: 16px;
            transition: transform 0.3s ease;
        }
        
        .nav-link:hover i {
            transform: scale(1.1);
        }
        
        .nav-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            color: #374151;
        }
        
        .nav-link-active {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white !important;
            box-shadow: 0 6px 15px rgba(59, 130, 246, 0.3);
        }
        
        .nav-link-active:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
        }
        
        .nav-link:not(.nav-link-active):hover {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white !important;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        
        .nav-separator {
            color: #d1d5db;
            font-size: 6px;
            margin: 0 5px;
            opacity: 0.6;
        }

        /* ✅ Form Styles - Layout Horizontal */
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .form-flex {
            display: flex;
            align-items: end;
            gap: 20px;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
        }
        
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-group label i {
            color: #667eea;
            font-size: 16px;
        }
        
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 14px;
            color: #374151;
            background: white;
            transition: all 0.3s ease;
            outline: none;
        }
        
        .form-group select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
        }
        
        .button-group {
            display: flex;
            gap: 12px;
            flex-shrink: 0;
        }
        
        .btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            color: #4a5568;
            border: 2px solid #e2e8f0;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #edf2f7 0%, #e2e8f0 100%);
        }
        
        .btn i {
            font-size: 16px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-container h1 {
                text-align: center;
            }
            .form-flex {
                flex-direction: column;
            }
            
            .form-group {
                min-width: 100%;
            }
            
            .button-group {
                justify-content: center;
                width: 100%;
            }
            
            .btn {
                flex: 1;
                justify-content: center;
            }
        }
        /* --- MOBILE RESPONSIVE SCROLL UNTUK TABEL --- */
        @media (max-width: 768px) {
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
    
    <div class="dashboard-container">
        <div class="no-print mb-6 flex flex-col md:flex-row items-start md:items-center justify-between border-b pb-3">
            <!-- Judul -->
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">
                Laporan Hibah
            </h1>

            <!-- Navigation dengan Active State yang Dinamis -->
            <nav class="nav-container">
                <div class="nav-content">
                    <a href="{{ route('laporan.inventaris') }}" 
                       class="nav-link {{ request()->routeIs('laporan.inventaris') ? 'nav-link-active' : '' }}">
                        <span>Inventaris</span>
                    </a>
                    <div class="nav-separator">
                        <i class="fas fa-circle"></i>
                    </div>
                    <a href="{{ route('laporan.hibah') }}" 
                       class="nav-link {{ request()->routeIs('laporan.hibah*') ? 'nav-link-active' : '' }}">
                        <span>Hibah</span>
                    </a>
                </div>
            </nav>
        </div>

        <!-- ✅ Form dengan Layout Horizontal -->
        <div class="form-container">
            <form method="GET" action="{{ route('laporan.hibah') }}">
                <div class="form-flex">
                    <!-- Select Tahun Hibah -->
                    <div class="form-group">
                        <label>
                            <i class="fas fa-calendar-alt"></i>
                            Tahun Hibah
                        </label>
                        <select name="tahun">
                            <option value="">-- Semua Tahun --</option>
                            @foreach($tahunList as $t)
                                <option value="{{ $t }}" @selected($tahun==$t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tombol -->
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                            Tampilkan
                        </button>
                        <a href="{{ route('laporan.hibah') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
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
                @forelse($hibah->groupBy('unit_hibah') as $unit => $rows)
                    @if(!empty($unit))
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($rows->first()->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $rows->first()->tahun }}</td>
                            <td>{{ $unit }}</td>
                            <td>{{ $rows->first()->lokasi_barang }}</td>
                            <td>{{ $rows->sum('volume') }}</td>
                            <td>
                                <a href="{{ route('laporan.hibah_detail', [
                                    'unit'  => $unit,
                                    'tahun' => $rows->first()->tahun
                                ]) }}" class="btn-detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500">Tidak ada data hibah</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div> 
</body>
</html>