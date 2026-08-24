<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $letter->number ?? 'Draft' }} — {{ $letter->subject }}</title>
@php
    $papers = collect(\App\Models\Setting::PAPER_SIZES)
        ->map(fn ($p) => ['w' => $p['w'] . 'cm', 'h' => $p['h'] . 'cm'])
        ->all();
    $paper = $papers[$site->paper_size] ?? $papers['a4'];
    $mt = (float) ($site->margin_top ?? 2.54);
    $mr = (float) ($site->margin_right ?? 2.54);
    $mb = (float) ($site->margin_bottom ?? 2.54);
    $ml = (float) ($site->margin_left ?? 2.54);
    $kopGambar = (bool) $site->letterhead;
    $font = ($site->letter_font ?? 'times') === 'arial'
        ? 'Arial, Helvetica, sans-serif'
        : 'Times New Roman, Times, serif';
@endphp
<style>
    /* Margin kertas mengikuti Pengaturan Situs di semua halaman.
       Gambar kop di dalam area margin agar tidak terpotong printer. */
    @page {
        size: {{ $paper['w'] }} {{ $paper['h'] }};
        margin: {{ $mt }}cm {{ $mr }}cm {{ $mb }}cm {{ $ml }}cm;
    }

    * { box-sizing: border-box; }

    body {
        font-family: {{ $font }};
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
        padding: {{ $mt }}cm {{ $mr }}cm {{ $mb }}cm {{ $ml }}cm;
        background: #fff;
        position: relative;
    }

    @media screen {
        .sheet { margin: 24px auto; box-shadow: 0 10px 40px rgb(0 0 0 / 15%); border-radius: 4px; }
    }

    @media print {
        body { background: #fff; }
        .sheet { width: auto; min-height: auto; padding: 0; margin: 0; box-shadow: none; }
        .toolbar, .print-hint { display: none !important; }
    }

    .kop-img {
        display: block;
        height: auto;
        /* Hampir menempel tepi kertas, disisakan jarak 3 mm */
        width: calc(100% + {{ $mr + $ml - 0.6 }}cm);
        margin: calc(-{{ $mt }}cm + 0.3cm) calc(-{{ $mr }}cm + 0.3cm) 0 calc(-{{ $ml }}cm + 0.3cm);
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

    /* Baris data surat & tanggal */
    .kepala-surat { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; }
    .tanggal { text-align: right; margin: 0; white-space: nowrap; }
    .meta { border-collapse: collapse; margin: 0; }
    .meta td { vertical-align: top; padding: 1px 0; }
    .meta td:first-child { width: 90px; }
    .meta td:nth-child(2) { width: 14px; }

    .tujuan { margin-top: 20px; }
    .salam { margin: 18px 0 0; }
    .isi { margin-top: 18px; text-align: justify; }
    .isi p { margin: 0 0 10px; }

    /* Tanda tangan */
    .penutup { margin-top: 18px; text-align: justify; }
    .blok-ttd { display: flex; justify-content: flex-end; gap: 60px; margin-top: 26px; page-break-inside: avoid; }
    .ttd { min-width: 200px; text-align: center; }
    .ttd .jabatan { font-weight: normal; }
    .ttd .ruang { height: 68px; }
    .ttd .nama { font-weight: 700; text-decoration: underline; text-transform: uppercase; }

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

    .print-hint {
        position: fixed; top: 64px; right: 18px; z-index: 10;
        max-width: 250px;
        font-family: Arial, Helvetica, sans-serif; font-size: 11px; line-height: 1.5;
        color: #525252;
        background: #fff; border: 1px solid #e5e5e5; border-radius: 12px;
        padding: 8px 12px; box-shadow: 0 6px 20px rgb(0 0 0 / 8%);
    }
</style>
</head>
<body>

<div class="toolbar">
    <a class="btn" href="{{ route('admin.surat.edit', $letter) }}">Edit</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
</div>
<p class="print-hint">Tips: di dialog cetak, matikan opsi <strong>Headers and footers</strong> agar URL/tanggal tidak tercetak di tepi kertas.</p>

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

    {{-- Data surat & tanggal sejajar dalam satu baris flex --}}
    <div class="kepala-surat">
        <table class="meta">
            <tr><td>Nomor</td><td>:</td><td>{{ $letter->number ?? '(draft — belum bernomor)' }}</td></tr>
            <tr><td>Lampiran</td><td>:</td><td>{{ $letter->lampiran ?: '-' }}</td></tr>
            <tr><td>Perihal</td><td>:</td><td><strong>{{ $letter->subject }}</strong></td></tr>
        </table>
        <p class="tanggal">{{ $letter->place ? $letter->place . ', ' : '' }}{{ $letter->letter_date->locale('id')->translatedFormat('d F Y') }}</p>
    </div>

    {{-- Tujuan --}}
    @php
        $penerima = collect(preg_split('/[\r\n,]+/', (string) $letter->recipient_name))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->values();
    @endphp
    <div class="tujuan">
        Kepada Yth.
        @foreach ($penerima as $nama)
            <br><strong>{{ $nama }}</strong>
        @endforeach
        @if ($letter->recipient_detail)
            <br>{{ $letter->recipient_detail }}
        @endif
        <br>di Tempat
    </div>

    {{-- Isi --}}
    <p class="salam">Dengan hormat,</p>
    <div class="isi">{!! $letter->body !!}</div>
    @if ($letter->with_closing)
      <p class="penutup">Demikian surat ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu/Saudara/i, kami ucapkan terima kasih.</p>
    @endif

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
</div>

</body>
</html>
