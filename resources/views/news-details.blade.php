@php
    $video = (string) ($news['video'] ?? '');
    $reelId = preg_match('/^[A-Za-z0-9_-]+$/', $video) === 1 ? $video : null;
@endphp
<x-layouts.public :title="$news['title'].' - STRFM Esa Unggul'">
    @push('styles')
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/news.css')">
    @endpush

    <x-public.page-header title="News" :crumbs="[['Home', route('home')], ['News', route('news')], [$news['title'], null]]" />

    <div class="news-page news-page--detail band--sky">
        <div class="news-wrap">
            <x-public.news-categories :categories="$categoryList" :active="$news['category'] ?? null" :show-all="false" :plain="true" />

            <article class="news-detail">
                <div class="news-detail__media">
                    @if ($reelId)
                        <blockquote class="instagram-media" data-instgrm-permalink="https://www.instagram.com/reel/{{ $reelId }}/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14">
                            <a href="https://www.instagram.com/reel/{{ $reelId }}/" target="_blank" rel="noopener noreferrer">View this post on Instagram</a>
                        </blockquote>
                        <script async src="https://www.instagram.com/embed.js"></script>
                    @else
                        <img src="{{ url('assets/uploads/'.$news['image']) }}" alt="{{ $news['title'] }}">
                    @endif
                </div>
                <div class="news-detail__content">
                    <h2 class="news-detail__title">{{ $news['title'] }}</h2>
                    <p class="news-detail__date"><i class="fa-regular fa-clock" aria-hidden="true"></i> <time>{{ $news['created_at'] }}</time></p>
                    @foreach ($news['description_row'] as $description)
                        <p class="news-detail__text {{ $description === '' ? 'news-detail__text--gap' : '' }}">{{ $description }}</p>
                    @endforeach
                </div>
            </article>
        </div>
    </div>
</x-layouts.public>
