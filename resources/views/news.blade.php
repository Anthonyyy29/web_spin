<x-layouts.public title="News - STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/pages/news.css') }}">
    @endpush

    <x-public.page-header title="News" :crumbs="[['Home', url('/home')], ['News', null]]" />

    <div class="news-page">
        <div class="container">
            <x-public.news-categories :categories="$categoryList" />

            @if (! empty($top_news) && count($top_news))
                <section class="news-section" aria-labelledby="top-news-title">
                    <x-public.sticker tag="h2" size="sm" id="top-news-title">Top News</x-public.sticker>
                    <div class="news-top">
                        @foreach ($top_news as $item)
                            <x-public.news-card :item="$item" :lead="$loop->first" />
                        @endforeach
                    </div>
                </section>
            @endif

            @foreach ($categorized_news as $category => $newsList)
                <section class="news-section" aria-labelledby="news-cat-{{ $loop->index }}">
                    <div class="news-section__head">
                        <x-public.sticker tag="h2" size="sm" tone="{{ $loop->odd ? 'yellow' : 'sky' }}" id="news-cat-{{ $loop->index }}">{{ $category }}</x-public.sticker>
                        @if (count($newsList))
                            <x-public.pill :href="url('/news/category/'.rawurlencode($category))" tone="pink">View More</x-public.pill>
                        @endif
                    </div>

                    @if (count($newsList))
                        <div class="news-grid">
                            @foreach ($newsList as $item)
                                <x-public.news-card :item="$item" />
                            @endforeach
                        </div>
                    @else
                        <p class="news-empty">No news available.</p>
                    @endif
                </section>
            @endforeach
        </div>
    </div>
</x-layouts.public>
