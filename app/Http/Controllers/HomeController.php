<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PracticeArea;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $practiceAreas = PracticeArea::where('is_active', true)
            ->whereHas('group', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')->orderBy('id')->get();

        $featuredPosts = Post::where('status', 'published')
            ->where('published_at', '<=', now())
            ->where('is_featured', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->latest('published_at')->orderByDesc('id')->take(4)->get();

        return view('pages.home', compact('practiceAreas', 'featuredPosts'));
    }
}
