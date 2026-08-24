<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KasTransaction extends Model
{
    public const TYPE_MASUK = 'masuk';
    public const TYPE_KELUAR = 'keluar';

    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'description',
        'reference',
        'transaction_date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeMasuk($query)
    {
        return $query->where('type', self::TYPE_MASUK);
    }

    public function scopeKeluar($query)
    {
        return $query->where('type', self::TYPE_KELUAR);
    }
}
