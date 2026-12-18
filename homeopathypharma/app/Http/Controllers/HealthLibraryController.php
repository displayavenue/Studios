<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Services\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HealthLibraryController extends Controller
{
    public function index(Request $request, SiteSettings $settings): View
    {
        $q = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $viewAll = $request->boolean('view') || $request->query('view') === 'all';

        $categories = ArticleCategory::query()
            ->published()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $isLanding = $q === '' && $categorySlug === '' && ! $viewAll;

        $featured = Article::query()
            ->published()
            ->with(['category', 'cover'])
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->when($isLanding, fn ($query) => $query->limit(4))
            ->get();

        $articles = null;
        if (! $isLanding) {
            $articles = Article::query()
                ->published()
                ->with(['category', 'cover'])
                ->when($viewAll && $categorySlug === '' && $q === '', fn ($query) => $query->where('is_featured', true))
                ->when($q !== '', fn ($query) => $query->where(function ($inner) use ($q) {
                    $inner->where('title', 'like', "%{$q}%")
                        ->orWhere('excerpt', 'like', "%{$q}%")
                        ->orWhere('topic_label', 'like', "%{$q}%");
                }))
                ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                    $query->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)->published());
                })
                ->orderBy('sort_order')
                ->orderByDesc('published_at')
                ->paginate(24)
                ->withQueryString();
        }

        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        return view('pages.health-library', [
            'settings' => $settings,
            'articles' => $articles,
            'categories' => $categories,
            'featured' => $featured,
            'q' => $q,
            'categorySlug' => $categorySlug,
            'viewAll' => $viewAll,
            'isLanding' => $isLanding,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function show(string $slug, SiteSettings $settings): View
    {
        $article = Article::query()
            ->published()
            ->with(['category', 'cover'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Article::query()
            ->published()
            ->where('id', '!=', $article->id)
            ->when($article->article_category_id, fn ($q) => $q->where('article_category_id', $article->article_category_id))
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('pages.article-show', compact('settings', 'article', 'related'));
    }
}
