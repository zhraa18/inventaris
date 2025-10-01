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
        @media (max-width: 768px) {
          .dashboard-container h2 {
            text-align: center;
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


    </style>
</head>
<body>
@section('content')
    @include('layouts.sidebar')
    
    <!-- ✅ Dashboard Container hanya sekali -->
    <div class="dashboard-container">
       <h2>Detail Hibah — {{ $unit }} ({{ $tahun }})</h2>

    <a href="{{ route('laporan.hibah') }}" class="btn-back">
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
      @php
  $mapJenis = [
    '01' => 'Peralatan Kantor',
    '02' => 'Meubeler',
    '03' => 'Fasilitas Ruangan',
    '04' => 'Komputer',
    '05' => 'Alat Rumah Tangga',
    '06' => 'Barang Lain',
  ];
@endphp

  <tr>
    <td>{{ $i + 1 }}</td>
   <td>{{ $mapJenis[$d->jenis_barang] ?? $d->jenis_barang }}</td>
    <td>{{ $d->nama_barang }}</td>
    <td>{{ $d->merk }}</td>
    <td>{{ $d->lokasi_barang }}</td>
    <td>{{ $d->no_inventaris }}</td>
  </tr>
@empty
  <tr><td colspan="6">Tidak ada data detail.</td></tr>
@endforelse

        </tbody>
    </table>
    </div>

       <div class="action-buttons">
  <a href="{{ route('laporan.hibah.detail.pdf', ['unit' => $unit, 'tahun' => $tahun]) }}"
     class="btn btn-pdf">
     <span> Unduh PDF</span>
  </a>
</div>

<style>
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

/* Responsive */
@media (max-width: 768px) {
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
}

/* Alternative Button Styles (jika ingin variasi) */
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



</div>


    </div> 
</body>
</html>
