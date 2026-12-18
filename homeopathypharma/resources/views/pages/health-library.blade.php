@extends('layouts.app')

@section('title', 'Health Library — '.$settings->brandName())
@section('meta_description', 'Educational homeopathy and wellness articles from '.$settings->brandName().'. Guides with reading time — general information only, not personal medical advice.')

@section('content')
<section class="hp-page hp-hl">
    <div class="hp-container">
        <header class="hp-hl__head">
            <div class="hp-hl__titles">
                <h1 class="hp-hl__title">Health Library</h1>
                <p class="hp-hl__lead">
                    @if ($activeCategory)
                        {{ $activeCategory->description ?: ('Articles in '.$activeCategory->name.'.') }}
                    @elseif ($viewAll)
                        Featured guides from our Health Library — open any article to see its reading time.
                    @else
                        Guides and educational reading from our team.
                    @endif
                </p>
            </div>
            @if ($isLanding)
                <a class="hp-hl__view-all" href="{{ route('health-library.index', ['view' => 'all']) }}">View all posts →</a>
            @elseif ($viewAll || $categorySlug !== '' || $q !== '')
                <a class="hp-hl__view-all" href="{{ route('health-library.index') }}">← Back to overview</a>
            @endif
        </header>

        <form class="hp-hl__filters" method="get" action="{{ route('health-library.index') }}" role="search">
            @if ($viewAll)
                <input type="hidden" name="view" value="all">
            @endif
            <div class="hp-hl__search-row">
                <label class="hp-label hp-hl__search">Search
                    <input class="hp-input" type="search" name="q" value="{{ $q }}" placeholder="Search articles">
                </label>
                <button class="hp-btn hp-btn--primary hp-hl__filter-btn" type="submit">Search</button>
            </div>
            <div class="hp-hl__chips" aria-label="Category filters">
                <a class="hp-hl__chip {{ $categorySlug === '' ? 'is-active' : '' }}" href="{{ route('health-library.index', array_filter(['view' => $viewAll ? 'all' : null, 'q' => $q ?: null])) }}">All topics</a>
                @foreach ($categories as $category)
                    <a class="hp-hl__chip {{ $categorySlug === $category->slug ? 'is-active' : '' }}" href="{{ route('health-library.index', array_filter(['category' => $category->slug, 'q' => $q ?: null])) }}">{{ $category->name }}</a>
                @endforeach
            </div>
        </form>

        @if ($isLanding)
            <div class="hp-hl-featured">
                @forelse ($featured as $index => $item)
                    <article class="hp-hl-card">
                        <div class="hp-hl-card__meta">
                            <span class="hp-hl-card__num" aria-hidden="true">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="hp-hl-card__topic">{{ $item->topicBadge() }}</span>
                        </div>
                        <h2 class="hp-hl-card__title">
                            <a href="{{ route('health-library.show', $item->slug) }}">{{ $item->title }}</a>
                        </h2>
                        @if ($item->excerpt)
                            <p class="hp-hl-card__excerpt">{{ \Illuminate\Support\Str::limit($item->excerpt, 120) }}</p>
                        @endif
                        <div class="hp-hl-card__footer">
                            <span class="hp-hl-card__time">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                {{ $item->readingTimeLabel() }}
                            </span>
                            <a class="hp-hl-card__link" href="{{ route('health-library.show', $item->slug) }}">Read article →</a>
                        </div>
                    </article>
                @empty
                    <div class="hp-empty">Featured articles appear after publishing in Admin → Health Library Articles.</div>
                @endforelse
            </div>

            <section class="hp-hl-topics" aria-labelledby="hl-topics-heading">
                <h2 id="hl-topics-heading" class="hp-hl-topics__title">Explore by Topic</h2>
                <p class="hp-hl-topics__lead">Browse articles across different areas of health and wellness.</p>
                <div class="hp-hl-topics__grid">
                    @foreach ($categories as $category)
                        <a class="hp-hl-topic" href="{{ route('health-library.index', ['category' => $category->slug]) }}">
                            <span class="hp-hl-topic__icon" aria-hidden="true">
                                @include('partials.health-library-icon', ['icon' => $category->iconKey()])
                            </span>
                            <span class="hp-hl-topic__name">{{ $category->name }}</span>
                            <span class="hp-hl-topic__arrow" aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @else
            @if ($articles && $articles->isEmpty())
                <div class="hp-empty">No articles match this filter yet.</div>
            @elseif ($articles)
                <div class="hp-hl-featured hp-hl-featured--list">
                    @foreach ($articles as $index => $item)
                        <article class="hp-hl-card">
                            <div class="hp-hl-card__meta">
                                <span class="hp-hl-card__num" aria-hidden="true">{{ str_pad((string) (($articles->firstItem() ?? 1) + $index), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="hp-hl-card__topic">{{ $item->topicBadge() }}</span>
                            </div>
                            <h2 class="hp-hl-card__title">
                                <a href="{{ route('health-library.show', $item->slug) }}">{{ $item->title }}</a>
                            </h2>
                            @if ($item->excerpt)
                                <p class="hp-hl-card__excerpt">{{ \Illuminate\Support\Str::limit($item->excerpt, 140) }}</p>
                            @endif
                            <div class="hp-hl-card__footer">
                                <span class="hp-hl-card__time">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                    {{ $item->readingTimeLabel() }}
                                </span>
                                <a class="hp-hl-card__link" href="{{ route('health-library.show', $item->slug) }}">Read article →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="hp-hl__pager">{{ $articles->links() }}</div>
            @endif
        @endif
    </div>
</section>
@endsection
