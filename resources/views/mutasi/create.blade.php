<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mutasi Inventaris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts dan Icons -->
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

        /* Container utama dashboard */
        .dashboard-container {
            margin-left: 350px; /* ruang untuk sidebar */
            margin-right: 20px;
            margin-top: 60px;
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.08);
            width: calc(100% - 280px);
            max-width: 1000px;
        }

        .dashboard-container h2 {
            font-size: 26px;
            color: #1f2937;
            margin-bottom: 25px;
            font-weight: 700;
        }

        /* Styling form */
        form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        form input,
        form select {
            width: 100%;
            padding: 10px 14px;
            margin-bottom: 18px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background-color: #f9fafb;
            font-size: 14px;
            color: #111827;
            transition: all 0.2s ease;
        }

        form input:focus,
        form select:focus {
            outline: none;
            border-color: #2563eb;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        /* Tombol */
        form button {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.25s ease;
        }

        form button:hover {
            background: #1e40af;
        }
        /* Tombol umum */
.btn {
    display: inline-block;
    padding: 12px 20px;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.25s ease;
}

/* Warna tombol */
.btn-primary {
    background: #2563eb;
    color: #fff;
}
.btn-primary:hover {
    background: #1e40af;
}

.btn-danger {
    background: #dc2626;
    color: #fff;
}
.btn-danger:hover {
    background: #b91c1c;
}

/* Supaya tombol sejajar kalau mau berdampingan */
.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

    </style>
</head>

<body>
    @section('content')
    @include('layouts.sidebar')

    <div class="dashboard-container">
        <h2>Mutasi Inventaris Barang</h2>

        <div style="margin-bottom:12px;color:#6b7280">
            <strong>Barang:</strong> {{ $inventaris->nama }}<br>
            <strong>No. Inventaris:</strong> {{ $inventaris->no_inventaris }}<br>
            <strong>Ruangan saat ini:</strong> {{ $inventaris->ruangan }}
        </div>

        <form action="{{ route('mutasi.store', $inventaris->id) }}" method="POST">
            @csrf
            <input type="hidden" name="inventaris_id" value="{{ $inventaris->id }}">

            <label style="display:block;font-weight:600;margin-bottom:6px">Ruangan Tujuan</label>
            <select name="ruangan_tujuan" required
                    style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;background:#f9fafb;margin-bottom:14px">
                <option value="">-- pilih ruangan tujuan --</option>
                @foreach($daftarRuangan as $r)
                  <option value="{{ $r }}" {{ $r===$inventaris->ruangan ? 'disabled' : '' }}>{{ $r }}</option>
                @endforeach
            </select>

            <button type="submit"
                    style="padding:12px 16px;background:#2563eb;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer">
                Ajukan Mutasi
            </button>
        </form>
    </div>
       
    </div>
</body>
</html>
