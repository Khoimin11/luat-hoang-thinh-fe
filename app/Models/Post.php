<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('lang', app()->getLocale())
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->where(function (Builder $query) {
                $query->whereHas('category', fn ($query) => $query->where('is_active', true))
                    ->orWhereHas('practiceArea', fn ($query) => $query->where('is_active', true)
                        ->whereHas('group', fn ($query) => $query->where('is_active', true)));
            });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'news_category_id');
    }

    public function practiceArea(): BelongsTo
    {
        return $this->belongsTo(PracticeArea::class);
    }
}
