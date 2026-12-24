<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticleCategory extends Model
{
    /** A category page with fewer articles is almost empty, so search engines are asked not to index it. */
    public const INDEXABLE_FROM = 2;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'meta_title',
        'meta_description',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'meta_title' => 'array',
            'meta_description' => 'array',
            'active' => 'boolean',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(ContentPage::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function translation(string $field, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();
        $translations = $this->getAttribute($field);

        if (! is_array($translations)) {
            return $translations;
        }

        return $translations[$locale]
            ?? $translations[config('website.default_locale')]
            ?? collect($translations)->first();
    }
}
