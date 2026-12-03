<?php

namespace App\Providers;

use App\Models\PostCategory;
use App\Models\PracticeArea;
use App\Models\PracticeAreaGroup;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('pages.*', function ($view) {
            $practiceAreas = PracticeArea::where('is_active', true)
                ->whereHas('group', fn ($query) => $query->where('is_active', true))
                ->orderBy('sort_order')->orderBy('id')->get();
            $newsCategories = PostCategory::where('is_active', true)
                ->orderBy('sort_order')->orderBy('id')->get();

            $view->with(compact('practiceAreas', 'newsCategories'));
        });

        View::composer('partials.header', function ($view) {
            $menuGroups = PracticeAreaGroup::where('is_active', true)
                ->whereHas('areas', fn ($query) => $query->where('is_active', true))
                ->with(['areas' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('id')])
                ->orderBy('sort_order')->orderBy('id')->get();
            $menuCategories = PostCategory::where('is_active', true)
                ->orderBy('sort_order')->orderBy('id')->get();

            $view->with(compact('menuGroups', 'menuCategories'));
        });
    }
}
