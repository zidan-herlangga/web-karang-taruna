<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Setting;
use App\Models\Stat;

class PageController extends Controller
{
    public function tentang()
    {
        return view('tentang', [
            'setting' => Setting::current(),
            'members' => Member::orderBy('sort_order')->get(),
            'stats' => Stat::orderBy('sort_order')->get(),
        ]);
    }
}
