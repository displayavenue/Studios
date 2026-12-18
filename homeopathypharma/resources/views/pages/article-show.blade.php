@extends('layouts.app')

@section('title', ($article->seo_title ?: $article->title).' — '.$settings->brandName())
@section('meta_description', $article->seo_description ?: ($article->excerpt ?: Str::limit(strip_tags((string) $article->body), 150)))

@section('content')
<section class="hp-page hp-hl-article">
    <div class="hp-container hp-article">
        <p class="hp-breadcrumb">
            <a href="{{ route('health-library.index') }}">Health Library</a>
            @if ($article->category)
                · <a href="{{ route('health-library.index', ['category' => $article->category->slug]) }}">{{ $article->category->name }}</a>
            @endif
        </p>
        <p class="hp-hl-article__topic">{{ $article->topicBadge() }}</p>
        <h1>{{ $article->title }}</h1>
        <p class="hp-muted hp-hl-article__meta">
            <span class="hp-hl-card__time">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                {{ $article->readingTimeLabel() }}
            </span>
            @if ($article->author_name) · {{ $article->author_name }} @endif
            @if ($article->published_at) · {{ $article->published_at->timezone('Asia/Kolkata')->format('d M Y') }}@endif
        </p>
        @if ($article->excerpt)
            <p class="hp-section__lead">{{ $article->excerpt }}</p>
        @endif
        <div class="hp-prose">
            {!! nl2br(e($article->body)) !!}
        </div>
        <p class="hp-disclaimer">This article is educational and is not a substitute for professional medical advice. For personal guidance, <a href="{{ route('doctors.index') }}">consult a doctor</a> or call <a href="tel:{{ $settings->phoneTel() }}">{{ $settings->phoneDisplay() }}</a>.</p>

        @if ($related->isNotEmpty())
            <aside class="hp-related">
                <h2 class="hp-subhead">Related</h2>
                <ul>
                    @foreach ($related as $item)
                        <li>
                            <a href="{{ route('health-library.show', $item->slug) }}">{{ $item->title }}</a>
                            <span class="hp-muted"> · {{ $item->readingTimeLabel() }}</span>
                        </li>
                    @endforeach
                </ul>
            </aside>
        @endif
    </div>
</section>
@endsection
