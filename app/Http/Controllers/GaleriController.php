<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Setting;

class GaleriController extends Controller
{
    public function __invoke()
    {
        $selected = request('kategori');

        return view('galeri', [
            'setting' => Setting::current(),
            'galleries' => Gallery::query()
                ->with('category')
                ->when($selected, fn ($query) => $query->whereHas('category', fn ($q) => $q->where('slug', $selected)))
                ->orderBy('sort_order')
                ->paginate(12)
                ->withQueryString(),
            'categories' => Category::query()
                ->whereIn('id', Gallery::query()->select('category_id'))
                ->orderBy('sort_order')
                ->get(),
            'selectedCategory' => $selected,
        ]);
    }
}
