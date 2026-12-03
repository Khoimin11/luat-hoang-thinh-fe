<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function show(?string $slug = null): View
    {
        $newsCategories = PostCategory::where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->get();
        $category = $slug
            ? PostCategory::where('is_active', true)->where('slug', $slug)->firstOrFail()
            : null;

        $posts = Post::published()
            ->when($category, fn ($query) => $query->where('post_category_id', $category->id))
            ->latest('published_at')->orderByDesc('id')->paginate(12);
        $latestPosts = Post::published()
            ->latest('published_at')->orderByDesc('id')->take(5)->get();
        $breadcrumbs = [
            ['label' => 'Trang chủ', 'url' => route('home')],
            ['label' => 'Kiến thức pháp lý', 'url' => $category ? route('news') : null],
        ];
        if ($category) {
            $breadcrumbs[] = ['label' => $category->name];
        }

        return view('pages.news', compact('category', 'posts', 'latestPosts', 'breadcrumbs', 'newsCategories'));
    }
}
