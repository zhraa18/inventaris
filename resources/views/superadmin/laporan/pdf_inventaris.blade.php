<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<style>
  body { font-family: "Times New Roman", Times, serif; font-size: 11px; }
  h2 { text-align:center; margin-bottom:8px; font-size: 14px; }
  p { text-align:left; margin: 2px 0; font-size: 11px; }
  table { width:100%; border-collapse: collapse; margin-top: 10px; font-size: 11px; }
  th, td { border:1px solid #000; padding:3px; }
  th { background: #d6d6d6; text-align:center; }
  .table-group-header {
      font-weight: bold;
      background: #f0f0f0;
  }
  .table-subtotal {
      background: #e6e6e6;
      font-style: italic;
      font-weight: bold;
  }
  .header {
      text-align: center;
      margin-bottom: 10px;
  }
  .header h3 { margin: 2px; font-size: 14px; }
  .ttd { margin-top: 40px; width:100%; }
  .ttd td { border:0; text-align:right; padding-right: 40px; font-size: 11px; }
</style>
</head>
<body>

  <!-- HEADER -->
  <div class="header">
      <h3>PT Kereta Api Indonesia (Persero)</h3>
      <h3>Laporan Inventaris Aset Ruangan</h3>
  </div>
  <hr>

  <!-- Judul -->
  <h2>Laporan Inventaris Ruangan</h2>

  <p><b>Lokasi/Ruang : {{ $lokasiRuang }}</b></p>
  <p><b>Tanggal : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</b></p>

  <!-- Tabel Laporan -->
  <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>KELOMPOK / JENIS BARANG</th>
                <th>KODE / NO INVENTARIS</th>
                <th>VOLUME</th>
                <th>SATUAN</th>
                <th>TAHUN PEROLEHAN</th>
                <th>KETERANGAN</th>
            </tr>
            <tr>
                <th>[1]</th>
                <th>[2]</th>
                <th>[3]</th>
                <th>[4]</th>
                <th>[5]</th>
                <th>[6]</th>
                <th>[7]</th>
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
            <td>{{ $nomor }}</td>
            <td colspan="6">{{ $namaJenis }} :</td>
        </tr>

        @php $subTotalVolume = 0; @endphp

        @foreach($grouped[$namaJenis] as $item) 
            <tr>
                <td></td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->no_inventaris }}</td>
                <td>{{ $item->volume }}</td>
                <td>{{ $item->satuan }}</td>
                <td>{{ $item->tahun_perolehan }}</td>
                <td>{{ $item->keterangan }}</td>
            </tr>
            @php $subTotalVolume += $item->volume; @endphp
        @endforeach

        <tr class="table-subtotal">
            <td></td>
            <td colspan="6">Sub Total: {{ $subTotalVolume }}</td>
        </tr>
    @endif
@endforeach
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
