<x-layouts.public title="Listen - STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/episodes.css')">
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/listen.css')">
    @endpush

    @php
        $programTones = ['pink', 'lav', 'green', 'orange'];
        $isSearchMode = $search_mode === 'podcast';
    @endphp

    <x-public.page-header title="Listen" :crumbs="[['Home', route('home')], ['Listen', null]]" />

    @unless ($isSearchMode)
        <section class="band band--sky listen-band" aria-labelledby="segment-title">
            <div class="episodes-wrap">
                <x-public.sticker tag="h2" size="md" class="listen-title" id="segment-title">Our Segment Podcast</x-public.sticker>

                @if ($contents->isEmpty())
                    <p class="listen-empty">Belum ada segmen.</p>
                @else
                    <div class="listen-segments" id="podcast-gallery-listen">
                        @foreach ($contents as $content)
                            <x-public.program-card
                                :href="'/listen/content/'.$content['id']"
                                :image="$content['image']"
                                :title="$content['title']"
                                :number="$loop->iteration"
                                :episode-count="$content->episodes_count ?? null"
                                :tone="$programTones[$loop->index % 4]"
                            />
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endunless

    <section class="band band--yellow listen-band" aria-labelledby="episode-title">
        <div class="episodes-wrap">
            <x-public.sticker tag="h2" size="md" class="listen-title" id="episode-title">{{ $isSearchMode ? 'Result Podcast' : 'last Podcast' }}</x-public.sticker>

            @if ($last_episodes->isEmpty())
                <p class="listen-empty">Belum ada episode.</p>
            @else
                <div class="podcast-container">
                    @foreach ($last_episodes as $episode)
                        <x-public.episode-card :episode="$episode" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
        <script src="@versionedAsset('assets/js/episode-readmore.js')"></script>
    @endpush
</x-layouts.public>
