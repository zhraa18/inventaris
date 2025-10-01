<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Inventaris</title>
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
            align: center;
            margin-right: 6px;
            margin-top: 60px;
            margin-bottom: 60px;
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

.btn {
    display: block;
    width: 100%;
    padding: 12px;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-align: center;
    margin-bottom: 10px;
}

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

.btn-secondary {
    background: #6b7280;
    color: #fff;
}
.btn-secondary:hover {
    background: #4b5563;
}


    </style>
</head>

<body>
    @section('content')
    @include('layouts.sidebar')

    <div class="dashboard-container">
        <h2>Edit Data Inventaris</h2>

        <form action="{{ route('inventaris.update', [$ruangan, $data->id]) }}" method="POST">
    @csrf
    @method('PUT')
            <label>Nama Barang</label>
            <input type="text" name="nama" value="{{ $data->nama }}" required>

            <label>Jenis Barang</label>
            <input type="text" name="jenis_barang" value="{{ $data->jenis_barang }}" required>

            <label>No Inventaris</label>
            <input type="text" name="no_inventaris" value="{{ $data->no_inventaris }}" readonly>

            <label>Volume</label>
            <input type="number" name="volume" value="{{ $data->volume }}" readonly>

            <label>Satuan</label>
            <input type="text" name="satuan" value="{{ $data->satuan }}" readonly>

            <label>Merk</label>
            <input type="text" name="merk" value="{{ $data->merk }}" required>

            <label>Tahun Perolehan</label>
            <input type="number" name="tahun_perolehan" value="{{ $data->tahun_perolehan }}" required>

            <label>Keterangan</label>
            <select name="keterangan" readonly>
                <option value="baik" {{ $data->keterangan == 'baik' ? 'selected' : '' }}>Baik</option>
            </select>

           {{-- Bagian akhir form update --}}
<button type="submit" class="btn btn-primary w-100 mb-2">
    <i class="bi bi-save"></i> Update
</button>
</form>

{{-- Tombol laporkan rusak (hanya muncul kalau masih baik) --}}
@if($data->keterangan === 'baik')
<form action="{{ route('barang.laporkanRusak', $data->id) }}" method="POST" class="mb-2">
    @csrf
    <button type="submit" class="btn btn-danger w-100"
        onclick="return confirm('Yakin laporkan barang ini sebagai rusak?')">
        <i class="bi bi-exclamation-triangle"></i> Laporkan Rusak
    </button>
</form>
@endif

{{-- Tombol batal selalu ada --}}
<a href="javascript:history.back()" class="btn btn-secondary w-100">
    <i class="bi bi-x-circle"></i> Batal
</a>


            </button>
        </form>
    </div>
</body>
</html>
