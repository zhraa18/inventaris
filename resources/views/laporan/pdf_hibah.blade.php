<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Hibah</title>
  <style>
    body {
      font-family: "Times New Roman", Times, serif;
      font-size: 11px;
      margin: 20px;
    }
    h2 {
      text-align: center;
      font-size: 14px;
      margin-bottom: 10px;
    }
    p {
      font-size: 11px;
      margin: 2px 0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 12px;
      font-size: 11px;
    }
    th, td {
      border: 1px solid #000;
      padding: 4px;
      text-align: left;
    }
    th {
      background: #d6d6d6;
      text-align: center;
    }
    .table-subtotal {
      background: #f0f0f0;
      font-style: italic;
      font-weight: bold;
    }
    .header {
      text-align: center;
      margin-bottom: 15px;
    }
    .header h3 {
      margin: 2px 0;
      font-size: 14px;
    }
    .ttd {
      margin-top: 40px;
      width: 100%;
    }
    .ttd td {
      border: 0;
      text-align: right;
      padding-right: 40px;
      font-size: 11px;
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <div class="header">
    <h3>PT Kereta Api Indonesia (Persero)</h3>
    <h3>Laporan Hibah Barang Inventaris</h3>
  </div>
  <hr>

  <!-- Judul -->
  <h2>Detail Hibah — {{ $unit }} ({{ $tahun }})</h2>
  <p><b>Tanggal : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</b></p>

  <!-- Tabel Laporan -->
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
      <tr>
        <th>[1]</th>
        <th>[2]</th>
        <th>[3]</th>
        <th>[4]</th>
        <th>[5]</th>
        <th>[6]</th>
      </tr>
    </thead>
    <tbody>
     @forelse($items as $i => $d)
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
          <td style="text-align:center">{{ $i + 1 }}</td>
          <td>{{ $mapJenis[$d->jenis_barang] ?? $d->jenis_barang }}</td>
          <td>{{ $d->nama_barang }}</td>
          <td>{{ $d->merk }}</td>
          <td>{{ $d->lokasi_barang }}</td>
          <td>{{ $d->no_inventaris }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="6" style="text-align:center; font-style:italic">Tidak ada data detail.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <!-- Tanda Tangan -->
  <table class="ttd">
    <tr>
      <td>
        Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }} <br><br>
        Penanggungjawab Barang Inventaris<br>
        Specialist General Affairs & Facility<br>
        STE-TC
        <br><br><br><br>____________________
      </td>
    </tr>
  </table>

</body>
</html>
