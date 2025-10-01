<!-- resources/views/dashboard/index.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Inventaris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts dan Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f3f4f6; display: flex; min-height: 100vh; }

        .profile-box {
            position: fixed; top: 20px; right: 30px;
            background: white; border-radius: 9999px;
            padding: 8px 18px; box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            display: flex; align-items: center; gap: 10px;
        }
        .profile-box img { width: 40px; height: 40px; border-radius: 9999px; }
        .profile-box span { font-weight: 600; color: #1f2937; }

        .dashboard-container { margin-left: 260px; margin-right: 20px; margin-top: 60px; width: calc(100% - 280px); }
        .dashboard-container h1 { font-size: 28px; color: #1f2937; margin-bottom: 10px; }
        .dashboard-container p { color: #6b7280; font-size: 16px; margin-bottom: 25px; }

        .card-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px; margin-bottom: 30px;
        }
        .card {
            background: white; border-radius: 16px;
            padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            text-align: center; transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 6px 14px rgba(0,0,0,0.12); }
        .card i { font-size: 32px; margin-bottom: 10px; color: #1468b3; }
        .card h3 { font-size: 20px; margin-bottom: 6px; color: #1f2937; }
        .card p { font-size: 16px; color: #6b7280; }

        .table-box {
            background: white; padding: 20px; border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            overflow-x: auto;  /* awalnya hidden */
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        table thead { background: #1468b3; color: white; }
        table th, table td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        table tr:hover { background-color: #f9fafb; }

        .footer-note { margin-top: 30px; font-size: 14px; color: #9ca3af; text-align: center; }

       /* === RESPONSIVE UNTUK MOBILE === */
@media (max-width: 768px) {
    body {
        flex-direction: column;
    }
    
    /* Konten dashboard dikasih margin kanan–kiri supaya tidak nempel layar */
    .dashboard-container {
        margin: 80px auto 20px auto; /* auto -> biar rata tengah */
        padding: 0 15px;             /* kasih jarak kanan-kiri */
        width: 95%;                  /* jangan full banget, ada space */
        max-width: 600px;            /* biar konten ga terlalu melebar */
    }

    /* Box profile ditaruh tengah */
    .profile-box {
        position: relative;
        margin: 10px auto;
        right: 0;
        top: 0;
        justify-content: center;
        font-size: 14px;
    }
    .profile-box img {
        width: 32px; height: 32px;
    }

    /* Grid kartu statistik jadi 2 kolom (atau 1 kalau layar kecil banget) */
    .card-grid {
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 12px;
    }
    .card {
        padding: 15px;
    }
    .card i {
        font-size: 26px;
    }

    /* Tabel inventaris: biar bisa scroll */
    .table-box {
        overflow-x: auto;
    }
    table {
        font-size: 12px;
        min-width: 400px;
    }

    .progress {
        width: 80px;
    }
}

  /* Judul sambutan */
        .welcome-text {
            font-size: 38px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 15px;
            background: linear-gradient(90deg, #2563eb, #7c3aed, #f43f5e, #facc15);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 5s infinite linear;
        }

        @keyframes shimmer {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .sub-text {
            text-align: center;
            color: #4b5563;
            font-size: 18px;
            margin-bottom: 40px;
        }

    </style>
</head>
<body>

@section('content')
    @include('layouts.sidebar')

    <div class="dashboard-container">
        <!-- Sambutan -->
        <h2 class="welcome-text">
            ✨ Selamat Datang, {{ Auth::user()->nama }} ✨
        </h2>
        <p class="sub-text">
            Anda login sebagai <strong>{{ Auth::user()->role }}</strong>.  
        </p>
<div class="card-grid">
  <div class="card" data-type="ruangan">
      <i class="bi bi-building"></i>
      <h3>33</h3>
      <p>Jumlah Ruangan</p>
  </div>
  <div class="card" data-type="barang">
    <i class="bi bi-box-seam"></i>
    <h3>{{ $totalBarang ?? 0 }}</h3>
    <p>Total Barang</p>
</div>
  <div class="card" data-type="baik">
    <i class="bi bi-check-circle"></i>
    <h3>{{ $barangBaik ?? 0 }}</h3>
    <p>Barang Baik</p>
</div>
<div class="card" data-type="rusak">
    <i class="bi bi-exclamation-triangle"></i>
    <h3>{{ $barangRusak ?? 0 }}</h3>
    <p>Barang Rusak</p>
</div>
      </div>


 <h2>Detail Inventaris tiap Ruangan</h2>
     <div class="accordion">
  @forelse(($dataKategori ?? []) as $kategori => $data)
    <div class="accordion-item">
      <button class="accordion-header">
        <span>{{ ucfirst($kategori) }}</span>
        <div class="progress-wrapper">
          <div class="progress">
            <div class="progress-bar" style="width: {{ $data['persentase'] }}%;"></div>
          </div>
          <span class="total">{{ $data['jumlah'] }}</span>
        </div>
        <i class="bi bi-caret-down-fill"></i>
      </button>

      <div class="accordion-body">
        <table>
          <thead><tr><th>Ruangan</th><th>Jumlah</th></tr></thead>
          <tbody>
            @foreach($data['ruangan'] as $ruangan)
              <tr>
                <td>{{ $ruangan }}</td>
                <td>{{ $countsPerRoom[$ruangan] ?? 0 }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @empty
    <p style="padding:12px;color:#6b7280">Belum ada data inventaris.</p>
  @endforelse
</div>


<style>
.accordion { margin-top: 15px; }
.accordion-item { border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 10px; overflow: hidden; background: #fff; }
.accordion-header {
    width: 100%; background: #f9fafb; padding: 12px 16px;
    display: flex; justify-content: space-between; align-items: center;
    font-weight: 600; cursor: pointer; border: none; outline: none;
}
.accordion-header:hover { background: #f3f4f6; }
.accordion-body { display: none; padding: 15px; border-top: 1px solid #e5e7eb; }
.accordion-body table { width: 100%; border-collapse: collapse; font-size: 14px; }
.accordion-body th, .accordion-body td { padding: 8px 12px; border-bottom: 1px solid #f1f1f1; }
.accordion-body tr:hover { background: #f9fafb; }

.progress-wrapper { display: flex; align-items: center; gap: 10px; }
.progress { width: 120px; height: 8px; background: #e5e7eb; border-radius: 8px; overflow: hidden; }
.progress-bar { height: 8px; background: #1468b3; }
.total { font-weight: 600; }
</style>

<script>
// Aksi klik statistik card
document.querySelectorAll(".card").forEach(card => {
    card.addEventListener("click", () => {
        const type = card.getAttribute("data-type"); // ruangan / barang / baik / rusak
        const tableBox = document.querySelector(".table-box");
        const title = tableBox.querySelector("h3");


        // Tampilkan box (kalau sebelumnya hidden)
        tableBox.style.display = "block";

        // Auto scroll biar user langsung lihat detail
        tableBox.scrollIntoView({ behavior: "smooth" });
    });
});

// Aksi accordion buka-tutup
document.querySelectorAll(".accordion-header").forEach(header => {
    header.addEventListener("click", () => {
        const body = header.nextElementSibling;
        const icon = header.querySelector("i");

        if (body.style.display === "block") {
            body.style.display = "none";
            icon.classList.remove("bi-caret-up-fill");
            icon.classList.add("bi-caret-down-fill");
        } else {
            body.style.display = "block";
            icon.classList.remove("bi-caret-down-fill");
            icon.classList.add("bi-caret-up-fill");
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Login Berhasil',
        text: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true
    })
</script>
@endif


</body>
</html>
