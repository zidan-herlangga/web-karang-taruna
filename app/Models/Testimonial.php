<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $guarded = [];

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->author));
        $letters = collect($words)
            ->filter(fn ($w) => $w !== '' && ! str_contains($w, '.'))
            ->map(fn ($w) => mb_substr($w, 0, 1))
            ->take(2)
            ->implode('');

        return mb_strtoupper($letters ?: mb_substr($this->author, 0, 2));
    }
}
