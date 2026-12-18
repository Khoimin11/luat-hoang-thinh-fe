<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PracticeArea;
use Illuminate\View\View;

class PracticeAreaController extends Controller
{
    public function index(): View
    {
        $practiceAreas = PracticeArea::where('lang', app()->getLocale())->where('is_active', true)
            ->whereHas('group', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')->orderBy('id')->get();

        return view('pages.practice-areas', compact('practiceAreas'));
    }

    public function show(string $slug): View
    {
        $practiceAreas = PracticeArea::where('lang', app()->getLocale())->where('is_active', true)
            ->whereHas('group', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')->orderBy('id')->get();

        $area = PracticeArea::where('lang', app()->getLocale())->where('slug', $slug)->where('is_active', true)
            ->whereHas('group', fn ($query) => $query->where('is_active', true))
            ->firstOrFail();

        $posts = $area->posts()->published()
            ->latest('published_at')->orderByDesc('id')->paginate(12);

        $latestPosts = Post::published()
            ->whereNotNull('practice_area_id')
            ->latest('published_at')->orderByDesc('id')->take(5)->get();

        return view('pages.practice-area-detail', compact('area', 'posts', 'latestPosts', 'practiceAreas'));
    }
}
