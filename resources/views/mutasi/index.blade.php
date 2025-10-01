<!-- resources/views/dashboard/index.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mutasi Inventaris</title>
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
        text-align: center;
        font-size: 28px;
        color: #111827;
        font-weight: 700;
        margin-top: 15px;
        margin-left: 10px;
        margin-bottom: 20px;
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

    /* ✅ Table styling modern */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    thead tr {
        background: #1468b3;
        color: #fff;
        text-align: left;
    }

    thead th {
        padding: 12px 16px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    tbody tr {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        transition: background 0.2s ease;
    }

    tbody tr:nth-child(even) {
        background: #f9fafb;
    }

    tbody tr:hover {
        background: #f3f4f6;
    }

    tbody td {
        padding: 12px 16px;
        color: #374151;
    }

    /* ✅ Badge status lebih keren */
    .badge {
        display: inline-block;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 9999px;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-approved {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    /* ✅ Filter form styling */
.filter-form {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.filter-input, .filter-select {
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: all 0.2s ease;
    flex: 1;
}

.filter-input:focus, .filter-select:focus {
    border-color: #1468b3;
    box-shadow: 0 0 0 3px rgba(20, 104, 179, 0.2);
}

.filter-button {
    background-color: #1468b3;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: background 0.3s ease;
}

.filter-button:hover {
    background-color: #0f4e85;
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

    <h2>Daftar Mutasi Barang</h2>

    @if(session('success'))
      <div style="background:#ecfdf5;color:#065f46;padding:10px;border-radius:8px;margin-bottom:12px">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:12px">
        {{ session('error') }}
      </div>
    @endif

    <!-- ✅ Filter Form -->
    <form method="GET" action="{{ route('mutasi.index') }}" class="filter-form">
        <input 
            type="text" 
            name="nama" 
            value="{{ request('nama') }}" 
            placeholder="Cari nama barang..." 
            class="filter-input"
        >

        <select name="status" class="filter-select">
            <option value="">-- Semua Status --</option>
            <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status')=='approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Rejected</option>
        </select>

        <button type="submit" class="filter-button">
            <i class="bi bi-search"></i> Cari
        </button>
    </form>

    <div class="table-wrapper">
  <table>
    <thead>
      <tr>
        <th>Barang</th>
        <th>No Inventaris</th>
        <th>Asal</th>
        <th>Tujuan</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($mutasi as $m)
        <tr>
          <td>{{ $m->inventaris->nama ?? '—' }}</td>
          <td>{{ $m->inventaris->no_inventaris ?? '—' }}</td>
          <td>{{ $m->ruangan_asal }}</td>
          <td>{{ $m->ruangan_tujuan }}</td>
          <td>
              @if($m->status === 'pending')
                <span class="badge badge-pending">Pending</span>
              @elseif($m->status === 'approved')
                <span class="badge badge-approved">Approved</span>
              @else
                <span class="badge badge-rejected">Rejected</span>
              @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="6" style="padding:12px;color:#6b7280">Belum ada data mutasi.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>


    <div style="margin-top:12px">
      {{ $mutasi->withQueryString()->links() }}
    </div>
</div>

</body>
</html>
