<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Booking Terverifikasi - {{ $labelPeriode }}</title>
  <style>
    body {
      font-family: DejaVu Sans, Arial, sans-serif;
      font-size: 9.5px;
      color: #1e293b;
      margin: 14px;
    }
    .header {
      border-bottom: 2px solid #1e3a8a;
      padding-bottom: 8px;
      margin-bottom: 12px;
      display: flex;
      justify-content: space-between;
    }
    .title {
      font-size: 14px;
      font-weight: bold;
      color: #0f172a;
      margin: 0 0 3px 0;
    }
    .subtitle {
      font-size: 10px;
      color: #475569;
      margin: 0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th {
      background: #1e3a8a;
      color: #ffffff;
      font-weight: bold;
      padding: 6px 5px;
      border: 1px solid #1e3a8a;
      text-align: left;
      font-size: 8.5px;
    }
    td {
      padding: 5px;
      border: 1px solid #cbd5e1;
      vertical-align: top;
    }
    tr:nth-child(even) td {
      background: #f8fafc;
    }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .footer {
      margin-top: 10px;
      font-size: 8.5px;
      color: #64748b;
      text-align: right;
    }
  </style>
</head>
<body>
  <div class="header">
    <div class="title">LAPORAN DATA BOOKING TERVERIFIKASI — {{ strtoupper($portalLabel) }}</div>
    <div class="subtitle">
      Periode: <strong>{{ $labelPeriode }}</strong> &nbsp;|&nbsp; Total Konsumen: <strong>{{ $customers->count() }} Customer</strong>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th width="3%" class="text-center">No</th>
        <th width="9%">Tgl Verif</th>
        <th width="9%">Kode</th>
        <th width="14%">Nama Konsumen</th>
        <th width="10%">No. Telp</th>
        <th width="14%">Perumahan & Blok</th>
        <th width="9%">Pembelian</th>
        <th width="10%" class="text-right">Harga (Rp)</th>
        <th width="11%">Marketing & Sumber</th>
        <th width="11%">Status Progres</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($customers as $i => $row)
        @php
          $mkt = ((int) $row->id_marketing > 0 && $row->marketing)
              ? $row->marketing->nama_marketing
              : 'Non Marketing / Kantor';
          $harga = (float) ($row->total_harga ?: $row->hrg_jual ?: 0);
        @endphp
        <tr>
          <td class="text-center">{{ $i + 1 }}</td>
          <td>{{ $row->tanggal_verif ? \Carbon\Carbon::parse($row->tanggal_verif)->format('d/m/Y') : '-' }}</td>
          <td>{{ $row->kode_customer ?: '-' }}</td>
          <td>
            <strong>{{ $row->nama_lengkap ?: '-' }}</strong>
            @if ($row->nik)
              <br><span style="font-size:8px;color:#475569">NIK: {{ $row->nik }}</span>
            @endif
          </td>
          <td>{{ $row->no_telp ?: '-' }}</td>
          <td>
            <strong>{{ $row->lokasi->nama_kavling ?? '-' }}</strong>
            @if ($row->kavling && $row->kavling->kode_kavling)
              <br>Blok {{ $row->kavling->kode_kavling }}
            @endif
          </td>
          <td>{{ $row->jenis_pembelian ?: '-' }}</td>
          <td class="text-right">{{ number_format($harga, 0, ',', '.') }}</td>
          <td>
            {{ $mkt }}
            @if ($row->sumber_prospek)
              <br><span style="font-size:8px;color:#475569">{{ $row->sumber_prospek }}</span>
            @endif
          </td>
          <td>{{ $row->progres->status_progres ?? '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="10" class="text-center">Tidak ada data booking terverifikasi pada periode ini.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">
    Dicetak otomatis pada {{ $printedAt }} WIB — RK Group Property
  </div>
</body>
</html>
