<?php

namespace App\Providers;

use App\Models\PostCategory;
use App\Models\PracticeArea;
use App\Composers\HeaderComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer(['pages.practice-areas', 'pages.practice-area-detail', 'pages.news', 'pages.article-detail'], function ($view) {
            $practiceAreas = PracticeArea::where('is_active', true)
                ->whereHas('group', fn ($query) => $query->where('is_active', true))
                ->orderBy('sort_order')->orderBy('id')->get();
            $newsCategories = PostCategory::where('is_active', true)
                ->orderBy('sort_order')->orderBy('id')->get();

            $view->with(compact('practiceAreas', 'newsCategories'));
        });

        View::composer('partials.header', HeaderComposer::class);
    }
}
