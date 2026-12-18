<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PracticeArea;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $practiceAreas = PracticeArea::where('lang', app()->getLocale())->where('is_active', true)
            ->whereHas('group', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')->orderBy('id')->get();

        $featuredPosts = Post::published()
            ->where('is_featured', true)
            ->latest('published_at')->orderByDesc('id')->take(4)->get();

        return view('pages.home', compact('practiceAreas', 'featuredPosts'));
    }
}
