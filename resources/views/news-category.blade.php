<x-layouts.public :title="$activeCategory.' - STRFM Esa Unggul'">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/pages/news.css') }}">
    @endpush

    <x-public.page-header :title="$activeCategory" :crumbs="[['Home', url('/home')], ['News', url('/news')], [$activeCategory, null]]" />

    <div class="news-page">
        <div class="container">
            <x-public.news-categories :categories="$categoryList" :active="$activeCategory" />

            @if ($news->isEmpty())
                <p class="news-empty">No news available.</p>
            @else
                <div class="news-grid news-grid--list">
                    @foreach ($news as $article)
                        <x-public.news-card :item="$article" :excerpt="true" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.public>
