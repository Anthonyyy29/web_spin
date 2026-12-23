<x-layouts.public :title="$content['title'].' - STRFM Esa Unggul'">
    @push('styles')
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/episodes.css')">
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/segment.css')">
    @endpush

    <x-public.page-header
        title="Listen"
        :crumbs="[['Home', route('home')], ['Listen', route('listen')], [$content['title'], null]]"
    />

    <section class="band band--sky segment-hero" aria-labelledby="segment-title">
        <div class="episodes-wrap segment-hero__grid">
            <figure class="segment-polaroid">
                <span class="segment-polaroid__tape" aria-hidden="true"></span>
                <span class="segment-polaroid__photo">
                    <img src="/assets/uploads/{{ $content['image'] }}" alt="{{ $content['title'] }}">
                </span>
                <figcaption class="segment-polaroid__caption">{{ $content['title'] }}</figcaption>
            </figure>

            <div class="segment-hero__info">
                <x-public.sticker tag="h2" size="lg" id="segment-title">{{ $content['title'] }}</x-public.sticker>
                <span class="segment-hero__count">{{ $episodes->count() }} Episode</span>
                @if (filled($content['description']))
                    <p class="segment-hero__desc">{{ $content['description'] }}</p>
                @endif
            </div>
        </div>
    </section>

    <section class="band band--yellow segment-episodes" aria-labelledby="segment-episodes-title">
        <div class="episodes-wrap">
            <x-public.sticker tag="h2" size="md" class="episodes-title" id="segment-episodes-title">Episode</x-public.sticker>

            @if ($episodes->isEmpty())
                <div class="episodes-empty">
                    <span class="episodes-empty__disc" aria-hidden="true"></span>
                    <p class="episodes-empty__title">Belum ada episode di segmen ini.</p>
                    <p class="episodes-empty__text">Episode baru akan tampil di sini setelah diunggah.</p>
                </div>
            @else
                <div class="podcast-container">
                    @foreach ($episodes as $episode)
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
