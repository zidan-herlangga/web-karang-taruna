<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LoanController extends Controller
{
    public function index()
    {
        return view('admin.loans.index', [
            'loans' => $this->filtered()->paginate(15)->withQueryString(),
            'dipinjamCount' => Loan::dipinjam()->count(),
            'terlambatCount' => Loan::terlambat()->count(),
            'dikembalikanCount' => Loan::dikembalikan()->count(),
        ]);
    }

    private function filtered()
    {
        return Loan::query()
            ->when(request('status'), function ($query, $status) {
                return match ($status) {
                    Loan::STATUS_DIKEMBALIKAN => $query->dikembalikan(),
                    Loan::STATUS_TERLAMBAT => $query->terlambat(),
                    default => $query->dipinjam(),
                };
            })
            ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                ->where('borrower_name', 'like', "%{$term}%")
                ->orWhere('item_name', 'like', "%{$term}%")
                ->orWhere('purpose', 'like', "%{$term}%")))
            ->orderByDesc('loan_date')
            ->orderByDesc('created_at');
    }

    public function exportPdf()
    {
        $loans = $this->filtered()->get();

        $pdf = Pdf::loadView('admin.loans.pdf', [
            'loans' => $loans,
            'dipinjamCount' => $loans->filter(fn ($loan) => $loan->status() === Loan::STATUS_DIPINJAM)->count(),
            'terlambatCount' => $loans->filter(fn ($loan) => $loan->status() === Loan::STATUS_TERLAMBAT)->count(),
            'dikembalikanCount' => $loans->filter(fn ($loan) => $loan->status() === Loan::STATUS_DIKEMBALIKAN)->count(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-peminjaman-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportXlsx()
    {
        $loans = $this->filtered()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Peminjaman Barang');

        $site = \App\Models\Setting::current();
        $sheet->setCellValue('A1', $site->site_name);
        $sheet->setCellValue('A2', 'Laporan Peminjaman Barang — dicetak ' . now()->locale('id')->translatedFormat('d F Y H:i'));
        $sheet->mergeCells('A1:J1');
        $sheet->mergeCells('A2:J2');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getFont()->setSize(10);
        $sheet->getRowDimension(3)->setRowHeight(6);

        $headers = ['No', 'Nama Peminjam', 'Barang', 'Jumlah', 'Keperluan', 'Tgl Pinjam', 'Rencana Kembali', 'Tgl Kembali', 'Status', 'Pencatat'];
        $sheet->fromArray($headers, null, 'A4');
        $sheet->getStyle('A4:J4')->getFont()->setBold(true);
        $sheet->getStyle('A4:J4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E5E5E5');

        $row = 5;
        foreach ($loans as $i => $loan) {
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", $loan->borrower_name);
            $sheet->setCellValue("C{$row}", $loan->item_name);
            $sheet->setCellValue("D{$row}", $loan->quantity);
            $sheet->setCellValue("E{$row}", (string) $loan->purpose);
            $sheet->setCellValue("F{$row}", $loan->loan_date->format('d/m/Y'));
            $sheet->setCellValue("G{$row}", $loan->return_due_date?->format('d/m/Y') ?? '-');
            $sheet->setCellValue("H{$row}", $loan->returned_at?->format('d/m/Y') ?? '-');
            $sheet->setCellValue("I{$row}", ucfirst($loan->status()));
            $sheet->setCellValue("J{$row}", $loan->user?->name ?? '-');
            $row++;
        }

        $last = max($row - 1, 4);
        $totalRow = $last + 2;
        $sheet->setCellValue("A{$totalRow}", 'Total catatan');
        $sheet->setCellValue("D{$totalRow}", '=SUM(D5:D' . $last . ')');
        $sheet->getStyle("A{$totalRow}:J{$totalRow}")->getFont()->setBold(true);

        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getStyle("A4:J{$last}")->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
            ->getColor()->setRGB('D4D4D4');

        $writer = new Xlsx($spreadsheet);
        $tmp = tempnam(sys_get_temp_dir(), 'pinjam_');
        $writer->save($tmp);

        return response()
            ->download($tmp, 'laporan-peminjaman-' . now()->format('Ymd-His') . '.xlsx')
            ->deleteFileAfterSend(true);
    }

    public function create()
    {
        return view('admin.loans.form', ['loan' => new Loan()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        Loan::create($data);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman barang berhasil dicatat.');
    }

    public function edit(Loan $peminjaman)
    {
        return view('admin.loans.form', ['loan' => $peminjaman]);
    }

    public function update(Request $request, Loan $peminjaman): RedirectResponse
    {
        $peminjaman->update($this->validated($request));

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman barang berhasil diperbarui.');
    }

    public function return(Request $request, Loan $peminjaman): RedirectResponse
    {
        if ($peminjaman->returned_at) {
            $peminjaman->update(['returned_at' => null]);

            return redirect()->route('admin.peminjaman.index')->with('success', 'Status pengembalian dibatalkan.');
        }

        $peminjaman->update([
            'returned_at' => $request->filled('returned_at')
                ? $request->date('returned_at')
                : now()->toDateString(),
        ]);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Barang ditandai sudah dikembalikan.');
    }

    public function destroy(Loan $peminjaman): RedirectResponse
    {
        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')->with('success', 'Catatan peminjaman berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'borrower_name' => ['required', 'string', 'max:150'],
            'item_name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99999'],
            'purpose' => ['nullable', 'string', 'max:255'],
            'loan_date' => ['required', 'date'],
            'return_due_date' => ['nullable', 'date', 'after_or_equal:loan_date'],
            'returned_at' => ['nullable', 'date', 'after_or_equal:loan_date'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'borrower_name' => 'nama peminjam',
            'item_name' => 'nama barang',
            'quantity' => 'jumlah',
            'purpose' => 'keperluan',
            'loan_date' => 'tanggal pinjam',
            'return_due_date' => 'rencana kembali',
            'returned_at' => 'tanggal kembali',
            'note' => 'keterangan',
        ]);
    }
}