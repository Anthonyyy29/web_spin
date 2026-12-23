@php
    $topNews = collect($top_news ?? []);
    $hasNews = $topNews->isNotEmpty() || collect($categorized_news)->contains(fn ($list): bool => count($list) > 0);
    $blockTones = ['pink', 'lav', 'green', 'orange'];
@endphp
<x-layouts.public title="News - STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/news.css')">
    @endpush

    <x-public.page-header title="News" :crumbs="[['Home', route('home')], ['News', null]]" />

    <div class="news-nav">
        <div class="news-wrap">
            <x-public.news-categories :categories="$categoryList" />
        </div>
    </div>

    @if (! $hasNews)
        <div class="news-page">
            <div class="news-wrap">
                <p class="news-empty">No news available.</p>
            </div>
        </div>
    @else
        @if ($topNews->isNotEmpty())
            <section class="band band--sky news-top-band" aria-labelledby="top-news-title">
                <div class="news-wrap">
                    <x-public.sticker tag="h2" size="md" id="top-news-title" class="news-top__sticker">Top News</x-public.sticker>
                    <div class="news-top">
                        <x-public.news-card variant="tile" :item="$topNews->first()" :lead="true" />
                        @if ($topNews->count() > 1)
                            <div class="news-top__small">
                                @foreach ($topNews->slice(1) as $item)
                                    <x-public.news-card variant="tile" :item="$item" />
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        <div class="news-page">
            <div class="news-wrap news-blocks">
                @foreach ($categorized_news as $category => $newsList)
                    <section class="news-block news-block--{{ $blockTones[$loop->index % 4] }}" aria-labelledby="news-cat-{{ $loop->index }}">
                        <x-public.sticker tag="h2" size="sm" id="news-cat-{{ $loop->index }}" class="news-block__sticker">{{ $category }}</x-public.sticker>
                        <div class="news-block__rows">
                            @forelse ($newsList as $item)
                                <x-public.news-card variant="row" :item="$item" />
                            @empty
                                <p class="news-block__empty">No news available.</p>
                            @endforelse
                        </div>
                        @if (count($newsList))
                            <a class="news-block__more" href="{{ url('/news/category/'.rawurlencode($category)) }}">View More <span aria-hidden="true">&rarr;</span></a>
                        @endif
                    </section>
                @endforeach
            </div>
        </div>
    @endif
</x-layouts.public>
