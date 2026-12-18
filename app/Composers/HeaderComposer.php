<?php

namespace App\Composers;

use App\Models\NewsCategory;
use App\Models\PracticeAreaGroup;
use Illuminate\View\View;

class HeaderComposer
{
    public function compose(View $view): void
    {
        $menuGroups = PracticeAreaGroup::where('lang', app()->getLocale())->where('is_active', true)
            ->whereHas('areas', fn ($query) => $query->where('is_active', true))
            ->with(['areas' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')->orderBy('id')->get();

        $menuCategories = NewsCategory::where('lang', app()->getLocale())->where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->get();

        $view->with(compact('menuGroups', 'menuCategories'));
    }
}
