<x-public.layout active="listen" title="Listen — Spin The Radio FM">
    <x-public.page-header
        title="LISTEN"
        :breadcrumbs="[['label' => 'Home', 'url' => '/home'], ['label' => 'Listen']]" />

    @if ($search_mode !== 'podcast')
        {{-- Section: Our Segment Podcast (Full-bleed Sky) --}}
        <section class="spin-band spin-band--sky">
            <div class="spin-container">
                <div class="spin-section__header">
                    <x-public.sticker text="OUR SEGMENT PODCAST" tone="yellow" size="l" tag="h2" />
                </div>

                @if ($contents->isNotEmpty())
                    <div id="podcast-gallery-listen" class="spin-grid-programs">
                        @foreach ($contents as $content)
                            <x-public.program-card :content="$content" :index="$loop->index" />
                        @endforeach
                    </div>
                @else
                    <div class="spin-empty-card">Belum ada segmen podcast.</div>
                @endif
            </div>
        </section>
    @endif

    {{-- Section: Last Podcast / Hasil Pencarian (Full-bleed Yellow) --}}
    <section class="spin-band spin-band--yellow {{ $search_mode === 'podcast' ? 'spin-band--flush-top' : '' }}">
        <div class="spin-container">
            <div class="spin-section__header">
                <div>
                    <x-public.sticker
                        :text="$search_mode !== '' ? 'Result Podcast' : 'LAST PODCAST'"
                        tone="yellow"
                        size="l"
                        tag="h2" />
                    @if ($search_mode !== '')
                        <p class="spin-section__subtitle">
                            Menampilkan hasil pencarian untuk <strong style="color: var(--spin-maroon);">&ldquo;{{ request('query') }}&rdquo;</strong>.
                        </p>
                    @endif
                </div>

                @if ($search_mode !== '')
                    <x-public.pill tone="maroon" size="m" href="/listen">
                        &larr; Semua Podcast
                    </x-public.pill>
                @endif
            </div>

            @if ($last_episodes->isNotEmpty())
                <div class="spin-grid-episodes">
                    @foreach ($last_episodes as $episode)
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
                <div class="spin-empty-card">Belum ada episode podcast yang tersedia.</div>
            @endif
        </div>
    </section>
</x-public.layout>
