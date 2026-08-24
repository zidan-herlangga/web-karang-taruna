<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Category;
use App\Models\Program;
use App\Models\Setting;

class ProgramController extends Controller
{
    public function __invoke()
    {
        $category = Category::where('slug', request('kategori'))->first();

        return view('program', [
            'setting' => Setting::current(),
            'programs' => Program::query()
                ->with('category')
                ->when($category, fn ($query) => $query->where('category_id', $category->id))
                ->orderBy('sort_order')
                ->get(),
            'agendas' => Agenda::query()
                ->whereDate('event_date', '>=', today())
                ->orderBy('event_date')
                ->limit(4)
                ->get(),
            'selectedCategory' => $category,
        ]);
    }

    public function show(Program $program)
    {
        $related = $program->category
            ? $program->category->programs()
                ->whereKeyNot($program)
                ->orderBy('sort_order')
                ->limit(3)
                ->get()
            : collect();

        return view('program-detail', [
            'setting' => Setting::current(),
            'program' => $program->load('category'),
            'related' => $related,
        ]);
    }
}
