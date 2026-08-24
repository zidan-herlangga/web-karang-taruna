<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $letter->number ?? 'Draft' }} — {{ $letter->subject }}</title>
@php
    $papers = [
        'a4' => ['w' => '210mm', 'h' => '297mm'],
        'f4' => ['w' => '215mm', 'h' => '330mm'],
        'letter' => ['w' => '216mm', 'h' => '279mm'],
    ];
    $paper = $papers[$site->paper_size] ?? $papers['a4'];
    $kopGambar = (bool) $site->letterhead;
@endphp
<style>
    /* Mode kop gambar: margin kertas lebih ramping agar kop tampil lebar penuh area cetak */
    @page {
        size: {{ $paper['w'] }} {{ $paper['h'] }};
        margin: {{ $kopGambar ? '10mm 12mm 16mm' : '16mm 20mm 22mm 25mm' }};
    }

    * { box-sizing: border-box; }

    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 12pt;
        line-height: 1.6;
        color: #111;
        background: #e5e5e5;
        margin: 0;
    }

    .sheet {
        width: {{ $paper['w'] }};
        min-height: {{ $paper['h'] }};
        margin: 0 auto;
        padding: {{ $kopGambar ? '0' : '14mm 18mm 20mm 22mm' }};
        background: #fff;
        position: relative;
    }

    .content {
        padding: {{ $kopGambar ? '3mm 9mm 9mm' : '0' }};
    }

    @media screen {
        .sheet { margin: 24px auto; box-shadow: 0 10px 40px rgb(0 0 0 / 15%); border-radius: 4px; }
    }

    @media print {
        body { background: #fff; }
        .sheet { width: auto; min-height: auto; padding: 0; margin: 0; box-shadow: none; }
        .toolbar { display: none !important; }
    }

    .kop-img {
        display: block;
        width: 100%;
        height: auto;
        margin-bottom: 5mm;
    }

    /* Kop surat */
    .kop { display: flex; align-items: center; gap: 16px; padding-bottom: 12px; border-bottom: 4px double #111; }
    .kop-logo {
        flex-shrink: 0;
        display: grid; place-items: center;
        width: 74px; height: 74px;
        border: 2.5px solid #111; border-radius: 50%;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 22pt; font-weight: 700; letter-spacing: 2px;
    }
    .kop-nama { font-family: Arial, Helvetica, sans-serif; font-size: 17pt; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; line-height: 1.25; }
    .kop-info { font-size: 10.5pt; line-height: 1.45; }
    .kop-info span { white-space: nowrap; }

    /* Baris tanggal & data surat */
    .tanggal { text-align: right; margin-top: 22px; }
    .meta { border-collapse: collapse; margin-top: 6px; }
    .meta td { vertical-align: top; padding: 1px 0; }
    .meta td:first-child { width: 90px; }
    .meta td:nth-child(2) { width: 14px; }

    .tujuan { margin-top: 20px; }
    .isi { margin-top: 18px; text-align: justify; }
    .isi p { margin: 0 0 10px; }

    /* Tanda tangan */
    .penutup { margin-top: 18px; text-align: justify; }
    .blok-ttd { display: flex; justify-content: flex-end; gap: 60px; margin-top: 26px; page-break-inside: avoid; }
    .ttd { min-width: 200px; text-align: center; }
    .ttd .jabatan { font-weight: normal; }
    .ttd .ruang { height: 68px; }
    .ttd .nama { font-weight: 700; text-decoration: underline; text-transform: uppercase; }
    .ttd .nim-lain { font-size: 11pt; }

    .tembusan { margin-top: 30px; font-size: 12pt; }
    .tembusan ol { margin: 4px 0 0; padding-left: 26px; }

    /* Watermark draft */
    .watermark {
        position: absolute; inset: 0;
        display: grid; place-items: center;
        pointer-events: none;
        transform: rotate(-28deg);
        font-family: Arial, Helvetica, sans-serif;
        font-size: 96pt; font-weight: 800; letter-spacing: 18px;
        color: rgb(0 0 0 / 7%);
        user-select: none;
    }

    /* Toolbar */
    .toolbar { position: fixed; top: 18px; right: 18px; z-index: 10; display: flex; gap: 8px; }
    .btn {
        font-family: Arial, Helvetica, sans-serif; font-size: 13px; font-weight: 600;
        padding: 9px 18px; border-radius: 999px; cursor: pointer;
        border: 1px solid #d4d4d4; background: #fff; color: #171717;
    }
    .btn-primary { background: #171717; color: #fff; border-color: #171717; }
    .btn:hover { opacity: 0.85; }
</style>
</head>
<body>

<div class="toolbar">
    <a class="btn" href="{{ route('admin.surat.edit', $letter) }}">Edit</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<div class="sheet">
    @if ($letter->status !== 'terbit')
      <div class="watermark">DRAFT</div>
    @endif

    {{-- Kop surat --}}
    @if ($site->letterhead)
      <img src="{{ asset('storage/' . $site->letterhead) }}" alt="Kop Surat" class="kop-img" />
    @else
    <header class="kop">
        @if ($site->logo)
          <img src="{{ asset('storage/' . $site->logo) }}" alt="Logo"
               style="flex-shrink:0; width:74px; height:74px; object-fit:contain;" />
        @else
          <div class="kop-logo">{{ \Illuminate\Support\Str::of($site->site_name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(3)->implode('') }}</div>
        @endif
        <div>
            <div class="kop-nama">{{ $site->site_name }}</div>
            <div class="kop-info">
                @if ($site->address) <div>{{ $site->address }}</div> @endif
                <span>{{ $site->email }}</span>@if ($site->email && $site->phone) &bull; @endif<span>{{ $site->phone }}</span>@if ($site->instagram) &bull; IG: {{ $site->instagram }} @endif
            </div>
        </div>
    </header>
    @endif

    <div class="content">
    {{-- Tanggal & identitas surat --}}
    <p class="tanggal">{{ $letter->place ? $letter->place . ', ' : '' }}{{ $letter->letter_date->locale('id')->translatedFormat('d F Y') }}</p>

    <table class="meta">
        <tr><td>Nomor</td><td>:</td><td>{{ $letter->number ?? '(draft — belum bernomor)' }}</td></tr>
        <tr><td>Lampiran</td><td>:</td><td>-</td></tr>
        <tr><td>Perihal</td><td>:</td><td><strong>{{ $letter->subject }}</strong></td></tr>
    </table>

    {{-- Tujuan --}}
    <div class="tujuan">
        Kepada Yth.<br>
        <strong>{{ $letter->recipient_name }}</strong>
        @if ($letter->recipient_detail)
            <br>{{ $letter->recipient_detail }}
        @endif
        <br>di Tempat
    </div>

    {{-- Isi --}}
    <p style="margin-top:18px;">Dengan hormat,</p>
    <div class="isi">{!! $letter->body !!}</div>
    <p class="penutup">Demikian surat ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu/Saudara/i, kami ucapkan terima kasih.</p>

    {{-- Tanda tangan --}}
    @php
        $signers = $letter->signer_members;
        $duaTanda = $signers->count() === 2;
        // Ketua di kanan bila ada; sisanya di kiri.
        $kanan = $signers->firstWhere('is_leader', true) ?? $signers->first();
        $kiri = $duaTanda ? $signers->first(fn ($m) => $m->id !== $kanan->id) : null;
    @endphp

    <div class="blok-ttd">
        @if ($kiri)
          <div class="ttd">
              <div class="jabatan">{{ $kiri->role }},</div>
              <div class="ruang"></div>
              <div class="nama">{{ $kiri->name }}</div>
          </div>
        @endif

        @if ($kanan)
          @php
              // Satu penanda tangan: ulangi tempat & tanggal di atasnya.
              // Dua penanda tangan: cukup jabatan masing-masing.
              $barisAtasKanan = $duaTanda
                  ? $kanan->role . ','
                  : ($letter->place ? $letter->place . ', ' : '') . $letter->letter_date->locale('id')->translatedFormat('d F Y');
          @endphp
          <div class="ttd">
              <div class="jabatan">{{ $barisAtasKanan }}</div>
              @if (! $duaTanda) <div class="jabatan" style="text-align:left;">{{ $kanan->role }},</div> @endif
              <div class="ruang"></div>
              <div class="nama">{{ $kanan->name }}</div>
          </div>
        @endif
    </div>

    {{-- Tembusan --}}
    @if ($letter->cc)
      @php $ccList = collect(preg_split('/[\r\n,]+/', $letter->cc))->map(fn ($s) => trim($s))->filter(); @endphp
      @if ($ccList->isNotEmpty())
        <div class="tembusan">
            Tembusan:<br>
            <ol>
                @foreach ($ccList as $item)
                  <li>{{ $item }}</li>
                @endforeach
            </ol>
        </div>
      @endif
    @endif
    </div>{{-- /.content --}}
</div>

</body>
</html>
