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
        body {
            background: #f3f4f6;
            display: flex;
            min-height: 100vh;
        }

        /* Konten utama */
        .main-content {
            flex: 1;
            padding: 40px;
            margin-left: 260px; /* biar ga tabrakan sama sidebar */
        }

        h2 {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 20px;
        }

        /* Kotak pencarian */
        .search-box {
            margin-bottom: 30px;
        }

        .search-box input {
            padding: 10px 14px;
            border-radius: 10px;
            width: 100%;
            max-width: 400px;
            border: 1px solid #d1d5db;
            outline: none;
            transition: 0.2s;
        }

        .search-box input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
        }

        /* Kategori */
        .category-title {
            font-size: 20px;
            font-weight: 600;
            color: #374151;
            margin: 25px 0 15px;
        }

        /* Daftar ruangan */
        .room-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .room-card {
            background: #fff;
            border-radius: 12px;
            padding: 18px;
            text-align: center;
            color: #1f2937;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid #000; /* border hitam */
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .room-card:hover {
            background: #e0f2fe;
            border-color: #2563eb;
            transform: translateY(-4px);
        }

        /* Responsif */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0; /* sidebar hilang atau offcanvas */
                padding: 20px;
            }

            h2 {
                font-size: 22px;
            }

            .room-list {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 15px;
            }

            .room-card {
                padding: 14px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

@section('content')
    @include('layouts.sidebar')

    <div class="main-content">
        <h2>Kelola Inventaris Barang</h2>

        <div class="search-box">
            <input type="text" id="search" placeholder="Cari ruangan...">
        </div>

        @php
            $ruangan = [
                'Kantor' => ['mts', 'mtsa', 'mtsi', 'ruang-server', 'ruang-staff', 'ruang-trainer', 'ruang-makan', 'ruang-fotocopy', 'ruang-arsip', 'studio'],
                'Lab' => ['Westrace', 'VPI', 'Telkom', 'SSI', 'Relay', 'Mekanik', 'Komputer', 'Elektronika'],
                'Kelas' => ['Kelas-A', 'Kelas-B', 'Kelas-C', 'Kelas-D', 'Kelas-E'],
                'Asrama' => ['Tarahan', 'Tabing', 'Setabat', 'Parigi', 'Lingga', 'Gumilir', 'Glenmore', 'Basoeta'],
                'Lainnya' => ['mushola', 'pantry', 'aula']
            ];
        @endphp

        @foreach ($ruangan as $kategori => $daftar)
            <div class="category-section">
                <div class="category-title">{{ $kategori }}</div>
                <div class="room-list">
                    @foreach ($daftar as $slug)
                        <a href="/inventaris/{{ $slug }}" class="room-card">
                            {{ ucwords(str_replace('-', ' ', $slug)) }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <script>
        document.getElementById('search').addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.room-card').forEach(card => {
                card.style.display = card.textContent.toLowerCase().includes(keyword) ? 'block' : 'none';
            });
        });
    </script>

</body>
</html>
