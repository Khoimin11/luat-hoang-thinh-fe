<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $about = About::where('lang', app()->getLocale())->firstOrFail();

        return view('pages.about', compact('about'));
    }
}
