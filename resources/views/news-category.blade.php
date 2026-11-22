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
                        <a href="{{ url('/news/details/'.$article['id']) }}" class="news-card">
                            <span class="news-card__frame">
                                <img src="/assets/uploads/{{ $article['image'] }}" alt="" loading="lazy">
                            </span>
                            <span class="news-card__body">
                                <time class="news-card__date"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $article['created_at'] }}</time>
                                <strong class="news-card__title">{{ $article['title'] }}</strong>
                                @foreach ($article['description_row'] as $description)
                                    @if ($description !== '')
                                        <span class="news-card__excerpt">{{ $description }}</span>
                                    @endif
                                @endforeach
                                <span class="news-card__more">Read More</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.public>
