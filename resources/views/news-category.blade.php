<x-layouts.public :title="$activeCategory.' - STRFM Esa Unggul'">
    @push('styles')
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/news.css')">
    @endpush

    <x-public.page-header :title="$activeCategory" :crumbs="[['Home', route('home')], ['News', route('news')], [$activeCategory, null]]" />

    <div class="news-nav">
        <div class="news-wrap">
            <x-public.news-categories :categories="$categoryList" :active="$activeCategory" />
        </div>
    </div>

    <div class="news-page">
        <div class="news-wrap">
            @if ($news->isEmpty())
                <p class="news-empty">No news available.</p>
            @else
                <div class="news-grid">
                    @foreach ($news as $article)
                        <x-public.news-card :item="$article" :excerpt="true" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.public>
