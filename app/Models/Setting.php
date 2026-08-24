<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'margin_top' => 'float',
        'margin_right' => 'float',
        'margin_bottom' => 'float',
        'margin_left' => 'float',
    ];

    /**
     * Ukuran kertas surat yang didukung (satuan cm).
     */
    public const PAPER_SIZES = [
        'a4' => ['label' => 'A4', 'w' => 21.0, 'h' => 29.7],
        'f4' => ['label' => 'F4 / Folio', 'w' => 21.0, 'h' => 33.0],
        'quarto' => ['label' => 'Quarto', 'w' => 21.5, 'h' => 27.5],
        'letter' => ['label' => 'Letter', 'w' => 21.59, 'h' => 27.94],
        'legal' => ['label' => 'Legal', 'w' => 21.59, 'h' => 35.56],
        'a3' => ['label' => 'A3', 'w' => 29.7, 'h' => 42.0],
    ];

    /**
     * Opsi dropdown "Ukuran Kertas" berformat "Label (lebar × tinggi cm)".
     */
    public static function paperSizeOptions(): array
    {
        return collect(self::PAPER_SIZES)
            ->mapWithKeys(function ($p, $key) {
                $cm = fn ($v) => rtrim(rtrim(number_format($v, 2, ',', '.'), '0'), ',');

                return [$key => "{$p['label']} ({$cm($p['w'])} × {$cm($p['h'])} cm)"];
            })
            ->all();
    }

    /**
     * Ambil baris pengaturan tunggal (buat otomatis bila belum ada).
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate([], []);
    }
}
