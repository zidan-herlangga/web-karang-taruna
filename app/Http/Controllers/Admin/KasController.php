<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KasTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;

class KasController extends Controller
{
    public function index()
    {
        return view('admin.kas.index', [
            'transactions' => $this->filtered()->paginate(15)->withQueryString(),
            'totalMasuk' => KasTransaction::masuk()->sum('amount'),
            'totalKeluar' => KasTransaction::keluar()->sum('amount'),
        ]);
    }

    public function exportPdf()
    {
        $transactions = $this->filtered()->get();

        $pdf = Pdf::loadView('admin.kas.pdf', [
            'transactions' => $transactions,
            'filteredMasuk' => (clone $this->filtered())->masuk()->sum('amount'),
            'filteredKeluar' => (clone $this->filtered())->keluar()->sum('amount'),
            'totalMasuk' => KasTransaction::masuk()->sum('amount'),
            'totalKeluar' => KasTransaction::keluar()->sum('amount'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-kas-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportXlsx()
    {
        $transactions = $this->filtered()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Buku Kas');

        $site = \App\Models\Setting::current();
        $sheet->setCellValue('A1', $site->site_name);
        $sheet->setCellValue('A2', 'Laporan Buku Kas — dicetak ' . now()->locale('id')->translatedFormat('d F Y H:i'));
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getFont()->setSize(10);
        $sheet->getRowDimension(3)->setRowHeight(6);

        $headers = ['No', 'Tanggal', 'Keterangan', 'Referensi', 'Pencatat', 'Masuk (Rp)', 'Keluar (Rp)'];
        $sheet->fromArray($headers, null, 'A4');
        $sheet->getStyle('A4:G4')->getFont()->setBold(true);
        $sheet->getStyle('A4:G4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E5E5E5');

        $row = 5;
        foreach ($transactions as $i => $trx) {
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", $trx->transaction_date->format('d/m/Y'));
            $sheet->setCellValue("C{$row}", $trx->description);
            $sheet->setCellValue("D{$row}", (string) $trx->reference);
            $sheet->setCellValue("E{$row}", $trx->user?->name ?? '-');
            if ($trx->type === KasTransaction::TYPE_MASUK) {
                $sheet->setCellValue("F{$row}", (float) $trx->amount);
            } else {
                $sheet->setCellValue("G{$row}", (float) $trx->amount);
            }
            $row++;
        }

        $last = max($row - 1, 4);
        $row++;

        $sheet->setCellValue("C{$row}", 'Total (data terfilter)');
        $sheet->setCellValue("F{$row}", "=SUM(F5:F{$last})");
        $sheet->setCellValue("G{$row}", "=SUM(G5:G{$last})");
        $sheet->getStyle("A{$row}:G{$row}")->getFont()->setBold(true);

        $saldo = (float) KasTransaction::masuk()->sum('amount') - (float) KasTransaction::keluar()->sum('amount');
        $row++;
        $sheet->setCellValue("C{$row}", 'Saldo keseluruhan');
        $sheet->setCellValue("F{$row}", $saldo);
        $sheet->getStyle("F{$row}")->getFont()->setBold(true);

        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getStyle("F5:G{$row}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle("A4:G{$row}")->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
            ->getColor()->setRGB('D4D4D4');

        $writer = new Xlsx($spreadsheet);
        $tmp = tempnam(sys_get_temp_dir(), 'kas_');
        $writer->save($tmp);

        return response()
            ->download($tmp, 'buku-kas-' . now()->format('Ymd-His') . '.xlsx')
            ->deleteFileAfterSend(true);
    }

    private function filtered()
    {
        return KasTransaction::query()
            ->when(request('type'), fn ($query, $type) => $query->where('type', $type))
            ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                ->where('description', 'like', "%{$term}%")
                ->orWhere('reference', 'like', "%{$term}%")))
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');
    }

    public function create()
    {
        return view('admin.kas.form', ['transaction' => new KasTransaction()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        KasTransaction::create($data);

        return redirect()->route('admin.kas.index')->with('success', 'Transaksi kas berhasil dicatat.');
    }

    public function edit(KasTransaction $transaksi)
    {
        return view('admin.kas.form', ['transaction' => $transaksi]);
    }

    public function update(Request $request, KasTransaction $transaksi): RedirectResponse
    {
        $transaksi->update($this->validated($request));

        return redirect()->route('admin.kas.index')->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    public function destroy(KasTransaction $transaksi): RedirectResponse
    {
        $transaksi->delete();

        return redirect()->route('admin.kas.index')->with('success', 'Transaksi kas berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:' . implode(',', [KasTransaction::TYPE_MASUK, KasTransaction::TYPE_KELUAR])],
            'amount' => ['required', 'numeric', 'min:1', 'max:99999999999'],
            'description' => ['required', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:100'],
            'transaction_date' => ['required', 'date'],
        ], [], [
            'type' => 'jenis',
            'amount' => 'nominal',
            'description' => 'keterangan',
            'reference' => 'referensi',
            'transaction_date' => 'tanggal',
        ]);
    }
}
