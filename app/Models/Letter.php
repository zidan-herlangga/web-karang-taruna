<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Letter extends Model
{
    protected $guarded = [];

    protected $casts = [
        'letter_date' => 'date',
        'signers' => 'array',
        'with_closing' => 'boolean',
    ];

    public const TYPES = [
        'undangan' => ['label' => 'Surat Undangan', 'code' => 'UND'],
        'permohonan' => ['label' => 'Surat Permohonan', 'code' => 'MOH'],
        'tugas' => ['label' => 'Surat Tugas', 'code' => 'TUG'],
        'keterangan' => ['label' => 'Surat Keterangan', 'code' => 'KET'],
        'keputusan' => ['label' => 'Surat Keputusan', 'code' => 'SK'],
        'umum' => ['label' => 'Surat Umum', 'code' => 'UMU'],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getLabelAttribute(): string
    {
        return self::TYPES[$this->type]['label'] ?? ucfirst($this->type);
    }

    public function getSignerMembersAttribute()
    {
        return Member::query()
            ->whereIn('id', $this->signers ?? [])
            ->orderByDesc('is_leader')
            ->orderBy('sort_order')
            ->get();
    }

    public static function romanMonth(int $month): string
    {
        return ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$month - 1];
    }

    public function issueNumber(): void
    {
        if ($this->number) {
            return;
        }

        $year = $this->letter_date->year;

        $sequence = (int) static::query()
            ->where('type', $this->type)
            ->where('number_year', $year)
            ->max('sequence') + 1;

        $this->forceFill([
            'sequence' => $sequence,
            'number_year' => $year,
            'number' => sprintf(
                '%03d/KT-TM/%s/%s/%d',
                $sequence,
                self::TYPES[$this->type]['code'] ?? 'UMU',
                self::romanMonth($this->letter_date->month),
                $year
            ),
        ])->save();
    }
}
