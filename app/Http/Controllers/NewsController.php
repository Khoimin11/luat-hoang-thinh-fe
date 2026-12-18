<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\NewsCategory;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function show(?string $slug = null): View
    {
        $newsCategories = NewsCategory::where('lang', app()->getLocale())->where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->get();
        $category = $slug
            ? NewsCategory::where('lang', app()->getLocale())->where('is_active', true)->where('slug', $slug)->firstOrFail()
            : null;

        $posts = Post::published()
            ->whereNotNull('news_category_id')
            ->when($category, fn ($query) => $query->where('news_category_id', $category->id))
            ->latest('published_at')->orderByDesc('id')->paginate(12);
        $latestPosts = Post::published()
            ->whereNotNull('news_category_id')
            ->latest('published_at')->orderByDesc('id')->take(5)->get();
        $breadcrumbs = [
            ['label' => 'Trang chủ', 'url' => localized_route('home')],
            ['label' => 'Kiến thức pháp lý', 'url' => $category ? localized_route('news') : null],
        ];
        if ($category) {
            $breadcrumbs[] = ['label' => $category->name];
        }

        return view('pages.news', compact('category', 'posts', 'latestPosts', 'breadcrumbs', 'newsCategories'));
    }
}
