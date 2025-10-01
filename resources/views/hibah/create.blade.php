<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Hibah Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f3f4f6; font-family: 'Inter', sans-serif; margin: 0; }
        .dashboard-container {
            max-width: 800px; margin: 40px auto; background: #fff;
            padding: 24px; border-radius: 16px; box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }
        h2 { font-size: 26px; margin-bottom: 20px; color: #1f2937; }
        .btn-back {
            display: inline-flex; align-items: center; gap: 6px;
            background-color: #6b7280; color: white; padding: 8px 14px;
            border-radius: 8px; text-decoration: none; font-weight: 600;
            margin-bottom: 20px;
        }
        .btn-back:hover { background-color: #4b5563; }
        form { display: grid; gap: 16px; }
        .form-group { display: flex; flex-direction: column; }
        label { font-weight: 600; margin-bottom: 6px; color: #374151; }
        input, select, textarea {
            padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px;
            font-size: 14px;
        }
        input:focus, select:focus {
            border-color: #2563eb; outline: none; box-shadow: 0 0 0 2px rgba(37,99,235,0.2);
        }
        button[type="submit"] {
            background-color: #2563eb; color: white; font-weight: 600;
            border: none; border-radius: 8px; padding: 10px 16px;
            cursor: pointer; transition: background-color 0.3s ease;
        }
        button[type="submit"]:hover { background-color: #1e40af; }
    </style>
</head>
<body>
<div class="dashboard-container">
    <a href="{{ route('hibah.index') }}" class="btn-back">
        <i class="bi bi-arrow-left-circle"></i> Kembali
    </a>

    <h2>Tambah Data Hibah Barang</h2>

    <form action="{{ route('hibah.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" required>
        </div>

        <div class="form-group">
            <label for="tahun">Tahun</label>
            <input type="number" id="tahun" name="tahun" required>
        </div>

        <div class="form-group">
            <label for="unit_hibah">Unit Hibah</label>
            <input type="text" id="unit_hibah" name="unit_hibah" placeholder="Misal: UNY/FT/..." required>
        </div>

        <div class="form-group">
        <label for="jenis_barang" class="form-label">Jenis Barang</label>
   <select name="jenis_barang" class="form-control">
    <option value="01">01 - Peralatan Kantor</option>
    <option value="02">02 - Meubeler</option>
    <option value="03">03 - Fasilitas Ruangan</option>
    <option value="04">04 - Komputer</option>
    <option value="05">05 - Alat Rumah Tangga</option>
    <option value="06">06 - Barang Lain</option>
</select>
    </div>

        <div class="form-group">
            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" required>
        </div>

        <div class="form-group">
            <label for="volume">Volume (Jumlah Barang)</label>
            <input type="number" id="volume" name="volume" min="1" required>
        </div>

        <div class="form-group">
            <label for="satuan">Satuan</label>
            <input type="text" name="satuan" id="satuan" class="form-control" value="unit" required>
        </div>


        <div class="form-group">
            <label for="direktorat">Direktorat</label>
            <input type="text" id="direktorat" name="direktorat" required>
        </div>

        <div class="form-group">
            <label for="urutan_barang">Urutan Barang (pisahkan dengan koma)</label>
            <input type="text" id="urutan_barang" name="urutan_barang" placeholder="Misal: 1,2,3,4,5" required>
            <small style="color: #6b7280;">Isi sesuai jumlah volume, contoh volume 5 → urutan: 1,2,3,4,5</small>
        </div>

        <div class="form-group">
            <label for="merk">Merk</label>
            <input type="text" id="merk" name="merk">
        </div>

        <div class="form-group">
    <label for="lokasi_barang">Lokasi Barang (Ruangan)</label>
    <select id="lokasi_barang" name="lokasi_barang" required>
        <option value="">-- Pilih Ruangan --</option>
        <option value="mushola">Mushola</option>
        <option value="mts">MTS</option>
        <option value="mtsa">MTSA</option>
        <option value="mtsi">MTSI</option>
        <option value="ruang-server">Ruang Server</option>
        <option value="ruang-staff">Ruang Staff</option>
        <option value="ruang-trainer">Ruang Trainer</option>
        <option value="ruang-fotocopy">Ruang Fotocopy</option>
        <option value="ruang-arsip">Ruang Arsip</option>
        <option value="studio">Studio</option>
        <option value="pantry">Pantry</option>
        <option value="Westrace">Westrace</option>
        <option value="VPI">VPI</option>
        <option value="Telkom">Telkom</option>
        <option value="SSI">SSI</option>
        <option value="SIL">SIL</option>
        <option value="Mekanik">Mekanik</option>
        <option value="Komputer">Komputer</option>
        <option value="Elektronika">Elektronika</option>
        <option value="Kelas-A">Kelas A</option>
        <option value="Kelas-B">Kelas B</option>
        <option value="Kelas-C">Kelas C</option>
        <option value="Kelas-D">Kelas D</option>
        <option value="Kelas-E">Kelas E</option>
        <option value="aula">Aula</option>
        <option value="Asrama Tarahan">Asrama Tarahan</option>
        <option value="Asrama Tabing">Asrama Tabing</option>
        <option value="Asrama Setabat">Asrama Setabat</option>
        <option value="Asrama Parigi">Asrama Parigi</option>
        <option value="Asrama Lingga">Asrama Lingga</option>
        <option value="Asrama Gumilir">Asrama Gumilir</option>
        <option value="Asrama Glenmore">Asrama Glenmore</option>
        <option value="Asrama Basoeta">Asrama Basoeta</option>
    </select>
</div>


        {{-- ❌ No Inventaris tidak diinput manual, auto generate di Controller --}}
        {{-- <div class="form-group">
            <label>No Inventaris</label>
            <input type="text" name="no_inventaris" readonly>
        </div> --}}

        <button type="submit">Simpan</button>
    </form>
</div>
</body>
</html>
