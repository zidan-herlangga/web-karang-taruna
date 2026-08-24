<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Buku Kas</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #171717; }
    .kop { text-align: center; border-bottom: 3px double #171717; padding-bottom: 10px; margin-bottom: 16px; }
    .kop h1 { font-size: 16px; letter-spacing: 1px; text-transform: uppercase; }
    .kop p { font-size: 10px; color: #404040; margin-top: 3px; line-height: 1.5; }
    h2.judul { text-align: center; font-size: 13px; text-transform: uppercase; text-decoration: underline; margin-bottom: 4px; }
    p.meta { text-align: center; font-size: 9.5px; color: #525252; margin-bottom: 14px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #a3a3a3; padding: 5px 7px; vertical-align: top; }
    th { background: #e5e5e5; font-size: 10px; text-transform: uppercase; text-align: left; }
    td.no, td.tgl { white-space: nowrap; }
    td.num { text-align: right; white-space: nowrap; }
    td.masuk { color: #047857; }
    td.keluar { color: #b91c1c; }
    tr.total td { background: #f5f5f5; font-weight: bold; }
    tr.saldo td { background: #171717; color: #fff; font-weight: bold; }
    .ttd { width: 100%; margin-top: 28px; }
    .ttd td { border: none; text-align: center; width: 50%; font-size: 11px; }
    .ttd .nama { margin-top: 64px; font-weight: bold; text-decoration: underline; }
  </style>
</head>
<body>
  <div class="kop">
    <h1>{{ $site->site_name }}</h1>
    <p>{{ $site->address }}<br>{{ $site->phone }} — {{ $site->email }}</p>
  </div>

  <h2 class="judul">Laporan Buku Kas</h2>
  <p class="meta">
    @if (request('type') || request('q'))
      Data terfilter (@if (request('type')) jenis: {{ request('type') }}; @endif @if (request('q')) pencarian: "{{ request('q') }}" @endif) —
    @endif
    {{ $transactions->count() }} transaksi · dicetak {{ now()->locale('id')->translatedFormat('d F Y') }}
  </p>

  <table>
    <thead>
      <tr>
        <th style="width:26px;">No</th>
        <th style="width:70px;">Tanggal</th>
        <th>Keterangan</th>
        <th style="width:90px;">Referensi</th>
        <th style="width:95px;">Masuk (Rp)</th>
        <th style="width:95px;">Keluar (Rp)</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($transactions as $trx)
        <tr>
          <td class="no">{{ $loop->iteration }}</td>
          <td class="tgl">{{ $trx->transaction_date->format('d/m/Y') }}</td>
          <td>{{ $trx->description }}@if ($trx->reference) <span style="color:#737373;">[{{ $trx->reference }}]</span>@endif</td>
          <td>{{ $trx->user?->name ?? '-' }}</td>
          @if ($trx->type === 'masuk')
            <td class="num masuk">{{ number_format((float) $trx->amount, 0, ',', '.') }}</td>
            <td class="num"></td>
          @else
            <td class="num"></td>
            <td class="num keluar">{{ number_format((float) $trx->amount, 0, ',', '.') }}</td>
          @endif
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center; padding:20px;">Tidak ada transaksi.</td></tr>
      @endforelse
      @if ($transactions->isNotEmpty())
        <tr class="total">
          <td colspan="4" style="text-align:right;">Total data terfilter</td>
          <td class="num">{{ number_format((float) $filteredMasuk, 0, ',', '.') }}</td>
          <td class="num">{{ number_format((float) $filteredKeluar, 0, ',', '.') }}</td>
        </tr>
        <tr class="saldo">
          <td colspan="4" style="text-align:right;">SALDO KESELURUHAN</td>
          <td colspan="2" class="num">Rp{{ number_format((float) $totalMasuk - (float) $totalKeluar, 0, ',', '.') }}</td>
        </tr>
      @endif
    </tbody>
  </table>

  <table class="ttd">
    <tr>
      <td>
        Bendahara
        <div class="nama">( ............................................ )</div>
      </td>
      <td>
        Bekasi, {{ now()->locale('id')->translatedFormat('d F Y') }}<br>
        Ketua
        <div class="nama">( ............................................ )</div>
      </td>
    </tr>
  </table>
</body>
</html>
