<x-public.layout active="listen" :title="$content['title'].' — Spin The Radio FM'">
    <x-public.page-header
        title="LISTEN"
        :breadcrumbs="[
            ['label' => 'Home', 'url' => '/home'],
            ['label' => 'Listen', 'url' => '/listen'],
            ['label' => $content['title']],
        ]" />

    {{-- Section: Sampul Segmen (Full-bleed Sky + Polaroid + Tape) --}}
    <section class="spin-band spin-band--sky">
        <div class="spin-container">
            <div class="spin-segmen-hero">
                <div class="spin-polaroid-cover">
                    <span class="spin-polaroid-cover__tape" aria-hidden="true"></span>
                    <div class="spin-polaroid-cover__img">
                        <img src="/assets/uploads/{{ $content['image'] }}" alt="{{ $content['title'] }}" />
                    </div>
                    <p class="spin-polaroid-cover__caption">{{ $content['title'] }}</p>
                </div>

                <div class="spin-segmen-intro">
                    <x-public.sticker :text="$content['title']" tone="yellow" size="xl" tag="h2" />

                    <x-public.pill tone="sky" size="m" href="#daftar-episode">
                        {{ $episodes->count() }} Episode
                    </x-public.pill>

                    <p class="spin-segmen-intro__desc">
                        {{ $content['description'] ?: 'Discover deep conversations and insightful stories in our latest podcast series.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section: Daftar Episode (Full-bleed Yellow) --}}
    <section id="daftar-episode" class="spin-band spin-band--yellow">
        <div class="spin-container">
            <div class="spin-section__header">
                <x-public.sticker text="EPISODE" tone="yellow" size="l" tag="h2" />
            </div>

            @if ($episodes->isNotEmpty())
                <div class="spin-grid-episodes">
                    @foreach ($episodes as $episode)
                        <article class="spin-episode-card">
                            <div class="spin-episode-card__embed">
                                <iframe
                                    src="{{ $episode['audio'] }}"
                                    loading="lazy"
                                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture">
                                </iframe>
                            </div>

                            <div class="spin-episode-card__body">
                                <h3 class="spin-episode-card__title">{{ $episode['title'] ?: 'Deskripsi' }}</h3>
                                <p data-read-more-text class="spin-episode-card__desc spin-clamp-3">
                                    {{ $episode['description'] }}
                                </p>
                                <x-public.pill type="button" tone="maroon" size="m" data-read-more-btn>
                                    Lihat Selengkapnya
                                </x-public.pill>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="spin-empty-card">Belum ada episode untuk segmen ini.</div>
            @endif
        </div>
    </section>
</x-public.layout>
