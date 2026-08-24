<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $letter->number ?? 'Draft' }} — {{ $letter->subject }}</title>
@php
    // Font inti mPDF (onlyCoreFonts): ctimes = Times New Roman, chelvetica = Arial
    $font = ($site->letter_font ?? 'times') === 'arial' ? 'chelvetica' : 'ctimes';
    $kontakKop = collect([$site->email, $site->phone, $site->instagram ? 'IG: ' . $site->instagram : null])
        ->filter()
        ->implode(' • ');
@endphp
<style>
    body {
        font-family: {{ $font }};
        font-size: 12pt;
        line-height: 1.5;
        color: #111;
    }

    p { margin: 0; }
    table { border-collapse: collapse; width: 100%; }
    td { vertical-align: top; padding: 0; }

    .kop-nama { font-size: 16pt; font-weight: bold; line-height: 1.3; }
    .kop-info { font-size: 10.5pt; line-height: 1.45; }
    .garis-tebal { border-bottom: 3pt solid #111; font-size: 0; line-height: 0.1; }
    .garis-tipis { border-bottom: 1pt solid #111; font-size: 0; line-height: 0.1; }

    .tanggal { white-space: nowrap; text-align: right; }
    .meta-label { width: 85px; }
    .meta-sep { width: 14px; }

    .tujuan { margin-top: 18pt; }
    .salam { margin-top: 16pt; }
    .isi { margin-top: 14pt; text-align: justify; }
    .penutup { margin-top: 14pt; text-align: justify; }

    .ttd { text-align: center; }
    .ruang-ttd { height: 62pt; font-size: 12pt; }
    .ttd-nama { font-weight: bold; }

    .tembusan { margin-top: 28pt; }
</style>
</head>
<body>

{{-- ============ KOP SURAT ============
     Kop gambar digambar controller full-bleed dari titik nol kertas,
     jadi di sini hanya kop teks. --}}
@if (! $site->letterhead)
  <table>
    <tr>
      @if ($site->logo)
        <td style="width: 95px;">
          <img src="{{ public_path('storage/' . $site->logo) }}" style="width: 80px; height: 80px;" alt="Logo" />
        </td>
        <td style="text-align: center;">
          <div class="kop-nama">{{ mb_strtoupper($site->site_name) }}</div>
          <div class="kop-info">
            @if ($site->address) <div>{{ $site->address }}</div> @endif
            <div>{{ $kontakKop }}</div>
          </div>
        </td>
        <td style="width: 95px;">&nbsp;</td>
      @else
        <td style="text-align: center;">
          <div class="kop-nama">{{ mb_strtoupper($site->site_name) }}</div>
          <div class="kop-info">
            @if ($site->address) <div>{{ $site->address }}</div> @endif
            <div>{{ $kontakKop }}</div>
          </div>
        </td>
      @endif
    </tr>
  </table>

  {{-- Garis kop klasik: hanya untuk kop teks --}}
  <div style="margin-top: 6pt;">
    <table>
      <tr><td class="garis-tebal">&nbsp;</td></tr>
      <tr><td style="font-size: 2.5pt; line-height: 1;">&nbsp;</td></tr>
      <tr><td class="garis-tipis">&nbsp;</td></tr>
    </table>
  </div>
@endif

{{-- ============== NOMOR / LAMPIRAN / PERIHAL + TANGGAL ==============
     Setelah kop gambar, jarak sudah disiapkan controller (margin atas). --}}
<div style="margin-top: {{ $site->letterhead ? '0' : '16pt' }};">
  <table>
    <tr>
      <td style="width: 68%;">
        <table>
          <tr>
            <td class="meta-label">Nomor</td><td class="meta-sep">:</td>
            <td>{{ $letter->number ?? '(draft — belum bernomor)' }}</td>
          </tr>
          <tr>
            <td>Lampiran</td><td>:</td>
            <td>{{ $letter->lampiran ?: '-' }}</td>
          </tr>
          <tr>
            <td>Perihal</td><td>:</td>
            <td><b>{{ $letter->subject }}</b></td>
          </tr>
        </table>
      </td>
      <td class="tanggal">{{ $letter->place ? $letter->place . ', ' : '' }}{{ $letter->letter_date->locale('id')->translatedFormat('d F Y') }}</td>
    </tr>
  </table>
</div>

{{-- ===================== TUJUAN ===================== --}}
@php
    $penerima = collect(preg_split('/[\r\n,]+/', (string) $letter->recipient_name))
        ->map(fn ($s) => trim($s))
        ->filter()
        ->values();
@endphp
<div class="tujuan">
    <p>Kepada Yth.</p>
    @foreach ($penerima as $nama)
        <p><b>{{ $nama }}</b></p>
    @endforeach
    @if ($letter->recipient_detail)
        <p>{{ $letter->recipient_detail }}</p>
    @endif
    <p>di Tempat</p>
</div>

{{-- ===================== ISI ===================== --}}
<p class="salam">Dengan hormat,</p>
<div class="isi">{!! $letter->body !!}</div>
@if ($letter->with_closing)
  <p class="penutup">Demikian surat ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu/Saudara/i, kami ucapkan terima kasih.</p>
@endif

{{-- ===================== TANDA TANGAN ===================== --}}
@php
    $signers = $letter->signer_members;
    $duaTanda = $signers->count() === 2;
    // Ketua di kanan bila ada; sisanya di kiri.
    $kanan = $signers->firstWhere('is_leader', true) ?? $signers->first();
    $kiri = $duaTanda ? $signers->first(fn ($m) => $m->id !== $kanan->id) : null;
@endphp

<div style="margin-top: 20pt;">
  <table>
    <tr>
      @if ($kiri)
        <td style="width: 33%;" class="ttd">
            <p>{{ $kiri->role }},</p>
            <table><tr><td class="ruang-ttd">&nbsp;</td></tr></table>
            <p class="ttd-nama"><u>{{ mb_strtoupper($kiri->name) }}</u></p>
        </td>
        <td style="width: 34%;">&nbsp;</td>
        <td style="width: 33%;" class="ttd">
            <p>{{ $kanan->role }},</p>
            <table><tr><td class="ruang-ttd">&nbsp;</td></tr></table>
            <p class="ttd-nama"><u>{{ mb_strtoupper($kanan->name) }}</u></p>
        </td>
      @elseif ($kanan)
        <td style="width: 50%;">&nbsp;</td>
        <td style="width: 50%;" class="ttd">
            {{-- Satu penanda tangan: tempat & tanggal di atasnya --}}
            <p>{{ $letter->place ? $letter->place . ', ' : '' }}{{ $letter->letter_date->locale('id')->translatedFormat('d F Y') }}</p>
            <p>{{ $kanan->role }},</p>
            <table><tr><td class="ruang-ttd">&nbsp;</td></tr></table>
            <p class="ttd-nama"><u>{{ mb_strtoupper($kanan->name) }}</u></p>
        </td>
      @endif
    </tr>
  </table>
</div>

{{-- ===================== TEMBUSAN ===================== --}}
@if ($letter->cc)
  @php $ccList = collect(preg_split('/[\r\n,]+/', $letter->cc))->map(fn ($s) => trim($s))->filter(); @endphp
  @if ($ccList->isNotEmpty())
    <div class="tembusan">
        <p>Tembusan:</p>
        @foreach ($ccList as $i => $item)
            <p>{{ $i + 1 }}. {{ $item }}</p>
        @endforeach
    </div>
  @endif
@endif

</body>
</html>
