<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticleCategory extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'icon', 'status', 'sort_order',
    ];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /** Simple line-icon key used by the Explore by Topic cards. */
    public function iconKey(): string
    {
        return (string) ($this->icon ?: 'heart');
    }
}
