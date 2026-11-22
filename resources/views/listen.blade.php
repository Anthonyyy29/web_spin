<x-layouts.public title="Listen - STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/pages/listen.css') }}">
    @endpush

    @php
        $programTones = ['pink', 'lav', 'green', 'orange'];
        $isSearchMode = $search_mode === 'podcast';
    @endphp

    <x-public.page-header title="Listen" :crumbs="[['Home', route('home')], ['Listen', null]]" />

    <div class="listen-page">
        <div class="container">
            @unless ($isSearchMode)
                <section class="listen-section" aria-labelledby="segment-title">
                    <x-public.sticker tag="h2" size="sm" id="segment-title">Our Segment Podcast</x-public.sticker>

                    @if ($contents->isEmpty())
                        <p class="listen-empty">Belum ada segmen.</p>
                    @else
                        <div class="row g-4 mt-1" id="podcast-gallery-listen">
                            @foreach ($contents as $content)
                                <div class="col-6 col-lg-3">
                                    <x-public.program-card
                                        :href="'/listen/content/'.$content['id']"
                                        :image="$content['image']"
                                        :title="$content['title']"
                                        :number="$loop->iteration"
                                        :tone="$programTones[$loop->index % 4]"
                                    />
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endunless

            <section class="listen-section" aria-labelledby="episode-title">
                <x-public.sticker tag="h2" size="sm" tone="sky" id="episode-title">{{ $isSearchMode ? 'Result Podcast' : 'last Podcast' }}</x-public.sticker>

                @if ($last_episodes->isEmpty())
                    <p class="listen-empty">Belum ada episode.</p>
                @else
                    <div class="podcast-container">
                        @foreach ($last_episodes as $episode)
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
