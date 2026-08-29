<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    public const STATUS_DIPINJAM = 'dipinjam';
    public const STATUS_DIKEMBALIKAN = 'dikembalikan';
    public const STATUS_TERLAMBAT = 'terlambat';

    protected $fillable = [
        'user_id',
        'borrower_name',
        'item_name',
        'quantity',
        'purpose',
        'loan_date',
        'return_due_date',
        'returned_at',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'loan_date' => 'date',
            'return_due_date' => 'date',
            'returned_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function status(): string
    {
        if ($this->returned_at) {
            return self::STATUS_DIKEMBALIKAN;
        }

        if ($this->return_due_date && $this->return_due_date->isPast()) {
            return self::STATUS_TERLAMBAT;
        }

        return self::STATUS_DIPINJAM;
    }

    public function isReturned(): bool
    {
        return $this->status() === self::STATUS_DIKEMBALIKAN;
    }

    public function isOverdue(): bool
    {
        return $this->status() === self::STATUS_TERLAMBAT;
    }

    public function scopeDipinjam($query)
    {
        return $query->whereNull('returned_at')
            ->where(fn ($q) => $q->whereNull('return_due_date')->orWhere('return_due_date', '>=', now()->toDateString()));
    }

    public function scopeTerlambat($query)
    {
        return $query->whereNull('returned_at')
            ->whereNotNull('return_due_date')
            ->where('return_due_date', '<', now()->toDateString());
    }

    public function scopeDikembalikan($query)
    {
        return $query->whereNotNull('returned_at');
    }
}