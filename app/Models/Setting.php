<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    /**
     * Ambil baris pengaturan tunggal (buat otomatis bila belum ada).
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate([], []);
    }
}
