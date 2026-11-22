<x-layouts.public :title="$content['title'].' - STRFM Esa Unggul'">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/pages/listen.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/pages/segment.css') }}">
    @endpush

    <x-public.page-header
        :title="$content['title']"
        :crumbs="[['Home', route('home')], ['Listen', route('listen')], [$content['title'], null]]"
    />

    <div class="listen-page segment-page">
        <div class="container">
            <div class="segment-cover">
                <img class="segment-cover__image" src="/assets/uploads/{{ $content['image'] }}" alt="{{ $content['title'] }}">
            </div>

            <section class="listen-section" aria-labelledby="segment-episodes-title">
                <x-public.sticker tag="h2" size="sm" tone="sky" id="segment-episodes-title">Episodes</x-public.sticker>

                @if ($episodes->isEmpty())
                    <p class="listen-empty">Belum ada episode.</p>
                @else
                    <div class="podcast-container">
                        @foreach ($episodes as $episode)
                            <article class="podcast-card" aria-label="{{ $episode['title'] }}">
                                <h3 class="podcast-card__title">{{ $episode['title'] }}</h3>
                                <iframe class="podcast-card__player" src="{{ $episode['audio'] }}" title="{{ $episode['title'] }}" loading="lazy" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"></iframe>
                                <p class="podcast-card__desc">{{ $episode['description'] }}</p>
                                <button type="button" class="read-more" hidden>Lihat Selengkapnya</button>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('assets/js/episode-readmore.js') }}"></script>
    @endpush
</x-layouts.public>
