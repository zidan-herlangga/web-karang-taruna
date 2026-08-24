<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Program;
use App\Models\Setting;
use App\Models\Stat;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'setting' => Setting::current(),
            'stats' => Stat::orderBy('sort_order')->get(),
            'categories' => Category::orderBy('sort_order')->get(),
            'programs' => Program::with('category')->orderBy('sort_order')->limit(6)->get(),
            'galleryPreview' => Gallery::with('category')->orderBy('sort_order')->limit(4)->get(),
            'testimonial' => Testimonial::query()->first(),
        ]);
    }
}
