<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Letter;
use App\Models\Member;
use App\Models\Setting;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class LetterController extends Controller
{
    public function index()
    {
        return view('admin.letters.index', [
            'letters' => Letter::query()
                ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                    ->where('subject', 'like', "%{$term}%")
                    ->orWhere('recipient_name', 'like', "%{$term}%")
                    ->orWhere('number', 'like', "%{$term}%")))
                ->when(request('jenis'), fn ($query, $type) => $query->where('type', $type))
                ->latest('letter_date')
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.letters.form', [
            'letter' => new Letter(['letter_date' => now()->toDateString()]),
            'members' => Member::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['body'] = HtmlSanitizer::clean($data['body']);

        Letter::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('admin.surat.index')->with('success', 'Draft surat berhasil disimpan. Terbitkan untuk mendapat nomor surat.');
    }

    public function edit(Letter $letter)
    {
        return view('admin.letters.form', [
            'letter' => $letter,
            'members' => Member::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Letter $letter): RedirectResponse
    {
        $data = $this->validated($request, $letter);
        $data['body'] = HtmlSanitizer::clean($data['body']);

        // Jenis & tanggal surat terbit dikunci di level server.
        if ($letter->status === 'terbit') {
            $data['type'] = $letter->type;
            $data['letter_date'] = $letter->letter_date->toDateString();
        }

        $letter->update($data);

        return redirect()->route('admin.surat.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function publish(Letter $letter): RedirectResponse
    {
        if ($letter->status === 'terbit') {
            return back()->with('error', 'Surat sudah diterbitkan sebelumnya.');
        }

        $letter->update(['status' => 'terbit']);
        $letter->issueNumber();

        return back()->with('success', "Surat diterbitkan dengan nomor {$letter->number}.");
    }

    public function print(Letter $letter)
    {
        return view('admin.letters.print', ['letter' => $letter]);
    }

    public function pdf(Letter $letter)
    {
        $site = Setting::current();

        // Bila file kop tidak ada di disk, jatuhkan ke kop teks otomatis.
        if ($site->letterhead && ! is_file(public_path('storage/'.$site->letterhead))) {
            $site->letterhead = null;
        }

        $paper = Setting::PAPER_SIZES[$site->paper_size] ?? Setting::PAPER_SIZES['a4'];
        $pageWidth = $paper['w'] * 10; // mm

        // Tinggi kop mengikuti rasio asli gambar, diberi jarak kecil 3 mm
        // dari tepi atas/kiri/kanan agar tidak mepet kertas.
        $kopInset = 3.0; // mm
        $kopHeight = 0.0;
        if ($site->letterhead) {
            [$iw, $ih] = getimagesize(public_path('storage/'.$site->letterhead));
            $kopHeight = ($pageWidth - 2 * $kopInset) * $ih / $iw;
        }

        // Font inti PDF (tanpa embed): ctimes = Times New Roman,
        // chelvetica = Arial/Helvetica. Latin-1 cukup untuk surat berbahasa Indonesia.
        $draft = $letter->status !== 'terbit';

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => [$pageWidth, $paper['h'] * 10],
            // Ruang atas disiapkan setinggi kop agar isi tidak menimpa kop.
            'margin_top' => $kopHeight > 0 ? max((float) ($site->margin_top ?? 2) * 10, $kopHeight + $kopInset + 1.5) : (float) ($site->margin_top ?? 2) * 10,
            'margin_right' => (float) ($site->margin_right ?? 2) * 10,
            'margin_bottom' => (float) ($site->margin_bottom ?? 2.2) * 10,
            'margin_left' => (float) ($site->margin_left ?? 2.5) * 10,
            'onlyCoreFonts' => true,
            'default_font' => ($site->letter_font ?? 'times') === 'arial' ? 'chelvetica' : 'ctimes',
        ]);

        if ($draft) {
            $mpdf->SetWatermarkText('DRAFT', 0.08);
            $mpdf->showWatermarkText = true;
        }

        if ($kopHeight > 0) {
            // Kop hampir menempel tepi kertas (jarak 3 mm atas/kiri/kanan).
            // constrain=false agar lebar tidak dipaksa masuk area margin.
            $mpdf->AddPage();
            $mpdf->Image(public_path('storage/'.$site->letterhead), $kopInset, $kopInset, $pageWidth - 2 * $kopInset, $kopHeight, '', '', true, false);
        }

        $mpdf->WriteHTML(view('admin.letters.pdf', ['letter' => $letter])->render());

        $filename = $letter->number
            ? 'Surat-'.str_replace(['/', '\\'], '-', $letter->number).'.pdf'
            : "Surat-Draft-{$letter->id}.pdf";

        return response($mpdf->Output($filename, Destination::STRING_RETURN), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }

    public function destroy(Letter $letter): RedirectResponse
    {
        $letter->delete();

        return back()->with('success', 'Surat berhasil dihapus.');
    }

    private function validated(Request $request, ?Letter $letter = null): array
    {
        // Surat terbit tidak boleh mengubah jenis & tanggal — field terkunci
        // di form sehingga tidak ikut terkirim, maka aturannya longgar di sini.
        $terkunci = ($letter?->status) === 'terbit';

        return $request->validate([
            'type' => [...($terkunci ? ['sometimes'] : ['required']), 'in:'.implode(',', array_keys(Letter::TYPES))],
            'subject' => ['required', 'string', 'max:150'],
            'recipient_name' => ['required', 'string', 'max:500'],
            'recipient_detail' => ['nullable', 'string', 'max:300'],
            'lampiran' => ['nullable', 'string', 'max:100'],
            'place' => ['nullable', 'string', 'max:60'],
            'letter_date' => $terkunci ? ['nullable', 'date'] : ['required', 'date'],
            'body' => ['required', 'string'],
            'with_closing' => ['nullable', 'boolean'],
            'cc' => ['nullable', 'string', 'max:300'],
            'signers' => ['nullable', 'array', 'max:2'],
            'signers.*' => ['exists:members,id'],
        ]);
    }
}
