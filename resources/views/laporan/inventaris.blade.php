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

        /* Navigation Styles */
        .nav-container {
            margin-bottom: 40px;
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

        /* Action Buttons Container */
        .action-buttons {
            display: flex;
            gap: 12px;
            margin: 20px 0;
            justify-content: flex-end;
        }

        /* PDF Button Styling */
        .btn-pdf {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 24px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
        }

        /* Shimmer Effect */
        .btn-pdf::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transition: left 0.6s;
        }

        .btn-pdf:hover::before {
            left: 100%;
        }

        /* Hover Effects */
        .btn-pdf:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            box-shadow: 0 10px 24px rgba(220, 38, 38, 0.4);
        }

        /* Icon Animation */
        .btn-pdf i {
            font-size: 18px;
            transition: transform 0.3s ease;
        }

        .btn-pdf:hover i {
            transform: scale(1.15) rotate(-5deg);
        }

        /* Active/Click Effect */
        .btn-pdf:active {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }

        /* Loading Effect (optional) */
        .btn-pdf.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-pdf.loading i {
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Focus untuk accessibility */
        .btn-pdf:focus {
            outline: none;
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.3), 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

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

        /* ===== BRUTAL HIDE PAGINATION ===== */
        /* Sembunyikan SELURUH pagination Laravel */
        nav[role="navigation"],
        .pagination,
        div:has(> nav[role="navigation"]) {
            display: none !important;
        }

        /* Backup: Sembunyikan berdasarkan text content */
        a:contains("Previous"),
        a:contains("Next"),
        span:contains("Previous"),
        span:contains("Next"),
        *[aria-label*="Previous"],
        *[aria-label*="Next"] {
            display: none !important;
        }

        /* Sembunyikan semua SVG */
        svg {
            display: none !important;
        }

        /* Sembunyikan div yang berisi "Showing X to Y" */
        div:contains("Showing"),
        p:contains("Showing"),
        span:contains("Showing") {
            display: none !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-container {
                width: 100%;
                margin: 20px auto;
                border-radius: 0;
            }

            .dashboard-container h1{
              margin-top: 25px;
              text-align: center;
            }

            .table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table-wrapper table {
                min-width: 600px;
            }

            .action-buttons {
                justify-content: center;
            }
            
            .btn-pdf {
                padding: 12px 20px;
                font-size: 14px;
            }
            
            .btn-pdf i {
                font-size: 16px;
            }

            /* Responsive - sembunyikan pagination juga */
            nav[role="navigation"],
            .pagination {
                display: none !important;
            }
        }

        /* Alternative Button Styles */
        .btn-pdf-outline {
            background: transparent;
            color: #dc2626;
            border: 2px solid #dc2626;
            box-shadow: none;
        }

        .btn-pdf-outline:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.3);
        }
    </style>
</head>
<body>
@section('content')
    @include('layouts.sidebar')
    
    <!-- ✅ Dashboard Container hanya sekali -->
    <div class="dashboard-container">

<div class="no-print mb-6 flex flex-col md:flex-row items-start md:items-center justify-between border-b pb-3">
  <!-- Judul -->
  <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">
    Laporan Inventaris
  </h1>

  <!-- Navigation -->
  <nav class="nav-container">
    <div class="nav-content">
      <a href="{{ route('laporan.inventaris') }}" class="nav-link nav-link-active">
        <span>Inventaris</span>
      </a>
      <div class="nav-separator">
        <i class="fas fa-circle"></i>
      </div>
      <a href="{{ route('laporan.hibah') }}" class="nav-link">
        <span>Hibah</span>
      </a>
    </div>
  </nav>


<div class="no-print mb-4">@include('laporan.partials.filter-inventaris')</div>

<div class="bg-white shadow rounded">
  <div class="table-wrapper">
  <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>No Inventaris</th>
                <th>Volume</th>
                <th>Satuan</th>
                <th>Merk</th>
                <th>Tahun Perolehan</th>
                <th>Keterangan</th>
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
            <td colspan="9">{{ $nomor }}. {{ $namaJenis }}</td>
        </tr>

        @php $subTotalVolume = 0; @endphp

        @foreach($grouped[$namaJenis] as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->no_inventaris }}</td>
                <td>{{ $item->volume }}</td>
                <td>{{ $item->satuan }}</td>
                <td>{{ $item->merk }}</td>
                <td>{{ $item->tahun_perolehan }}</td>
                <td>{{ $item->keterangan }}</td>
            </tr>
            @php $subTotalVolume += $item->volume; @endphp
        @endforeach

        <tr class="table-subtotal">
            <td colspan="8">Subtotal: {{ $subTotalVolume }}</td>
        </tr>
    @endif
@endforeach
</tbody>

    </table>
    </div>
</div>
       
    <div class="action-buttons">
  <a href="{{ route('laporan.inventaris.pdf', request()->query()) }}"
     class="btn btn-pdf">
     <i class="fas fa-file-pdf"></i>
     <span>Unduh PDF</span>
  </a>
</div>

<div class="no-print mt-3">{{ $data->links() }}</div>
    </div> 
</body>
</html>