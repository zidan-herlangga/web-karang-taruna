<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Peminjaman Barang</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #171717; }
    .kop { text-align: center; border-bottom: 3px double #171717; padding-bottom: 10px; margin-bottom: 16px; }
    .kop h1 { font-size: 16px; letter-spacing: 1px; text-transform: uppercase; }
    .kop p { font-size: 10px; color: #404040; margin-top: 3px; line-height: 1.5; }
    h2.judul { text-align: center; font-size: 13px; text-transform: uppercase; text-decoration: underline; margin-bottom: 4px; }
    p.meta { text-align: center; font-size: 9.5px; color: #525252; margin-bottom: 14px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #a3a3a3; padding: 4px 6px; vertical-align: top; }
    th { background: #e5e5e5; font-size: 9.5px; text-transform: uppercase; text-align: left; }
    td.no { white-space: nowrap; }
    td.num { text-align: center; white-space: nowrap; }
    .badge { font-weight: bold; }
    .dipinjam { color: #b45309; }
    .terlambat { color: #b91c1c; }
    .dikembalikan { color: #047857; }
    tr.total td { background: #f5f5f5; font-weight: bold; }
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

  <h2 class="judul">Laporan Peminjaman Barang</h2>
  <p class="meta">
    @if (request('status') || request('q'))
      Data terfilter (@if (request('status')) status: {{ request('status') }}; @endif @if (request('q')) pencarian: "{{ request('q') }}" @endif) —
    @endif
    {{ $loans->count() }} catatan · dipinjam: {{ $dipinjamCount }} · terlambat: {{ $terlambatCount }} · kembali: {{ $dikembalikanCount }} · dicetak {{ now()->locale('id')->translatedFormat('d F Y') }}
  </p>

  <table>
    <thead>
      <tr>
        <th style="width:24px;">No</th>
        <th>Peminjam</th>
        <th>Barang</th>
        <th style="width:34px;">Jml</th>
        <th style="width:76px;">Tgl Pinjam</th>
        <th style="width:76px;">Rencana Kembali</th>
        <th style="width:76px;">Tgl Kembali</th>
        <th style="width:76px;">Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($loans as $loan)
        @php $status = $loan->status(); @endphp
        <tr>
          <td class="no">{{ $loop->iteration }}</td>
          <td>
            {{ $loan->borrower_name }}
            @if ($loan->purpose)
              <span style="color:#737373;">[{{ $loan->purpose }}]</span>
            @endif
          </td>
          <td>{{ $loan->item_name }}</td>
          <td class="num">{{ $loan->quantity }}</td>
          <td class="no">{{ $loan->loan_date->format('d/m/Y') }}</td>
          <td class="no">{{ $loan->return_due_date?->format('d/m/Y') ?? '-' }}</td>
          <td class="no">{{ $loan->returned_at?->format('d/m/Y') ?? '-' }}</td>
          <td>
            <span class="badge
              @if ($status === \App\Models\Loan::STATUS_TERLAMBAT) terlambat
              @elseif ($status === \App\Models\Loan::STATUS_DIKEMBALIKAN) dikembalikan
              @else dipinjam @endif">
              {{ ucfirst($status) }}
            </span>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" style="text-align:center; padding:20px;">Tidak ada data peminjaman.</td></tr>
      @endforelse
      @if ($loans->isNotEmpty())
        <tr class="total">
          <td colspan="3" style="text-align:right;">Total</td>
          <td class="num">{{ $loans->sum('quantity') }}</td>
          <td colspan="4" style="text-align:right;">
            Dipinjam: {{ $dipinjamCount }} · Terlambat: {{ $terlambatCount }} · Dikembalikan: {{ $dikembalikanCount }}
          </td>
        </tr>
      @endif
    </tbody>
  </table>

  <table class="ttd">
    <tr>
      <td>
        Sekretaris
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