<x-public.layout active="home" title="Spin The Radio FM — Universitas Esa Unggul">
    {{-- Hero Section (Poster Yellow + Maroon Wave + Vinyl & Polaroids) --}}
    <section class="spin-hero">
        {{-- Gelombang maroon menyambung dari Navbar --}}
        <div class="spin-hero__top-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 115" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0 0H1440V52C1240 108 1040 108 820 70C600 32 420 110 200 72C100 54 40 72 0 90V0Z" fill="#9A134B" />
            </svg>
        </div>

        {{-- Aksen Starburst Dekoratif --}}
        <svg class="spin-hero__starburst-sky" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
            <polygon points="100,2 117,44 156,16 146,61 193,56 160,89 198,113 153,122 174,163 130,147 128,194 98,159 70,194 69,147 26,163 47,122 2,113 40,89 7,56 54,61 44,16 83,44" />
        </svg>

        <svg class="spin-hero__starburst-orange" viewBox="0 0 120 120" fill="currentColor" aria-hidden="true">
            <polygon points="60,2 72,30 101,19 88,47 118,60 88,73 101,101 72,90 60,118 48,90 19,101 32,73 2,60 32,47 19,19 48,30" />
        </svg>

        <div class="spin-container spin-hero__inner">
            <div class="spin-hero__grid">
                <div class="spin-hero__copy">
                    <x-public.sticker text="SPIN THE RADIO FM" tone="yellow" size="xl" tag="h1" />

                    <p class="spin-hero__tagline">Voice, Inspire, Action!</p>

                    <p class="spin-hero__desc">
                        Radio kampus Universitas Esa Unggul. Suara anak kampus, didengar di mana saja.
                    </p>

                    <div class="spin-hero__actions">
                        <x-public.pill tone="maroon" size="l" href="/listen">
                            Dengarkan
                        </x-public.pill>
                        <x-public.pill tone="pink" size="l" href="/news">
                            News
                        </x-public.pill>
                    </div>
                </div>

                {{-- Visual Vinyl + 3 Polaroid --}}
                <div class="spin-hero__visual" aria-hidden="true">
                    <div class="spin-vinyl-stage">
                        <div class="spin-polaroid-mini spin-polaroid-mini--1">
                            <div class="spin-polaroid-mini__frame">
                                @if ($content->get(0))
                                    <img src="/assets/uploads/{{ $content->get(0)['image'] }}" alt="" />
                                @endif
                            </div>
                        </div>

                        <div class="spin-polaroid-mini spin-polaroid-mini--2">
                            <div class="spin-polaroid-mini__frame">
                                @if ($content->get(1))
                                    <img src="/assets/uploads/{{ $content->get(1)['image'] }}" alt="" />
                                @endif
                            </div>
                        </div>

                        <div class="spin-polaroid-mini spin-polaroid-mini--3">
                            <div class="spin-polaroid-mini__frame">
                                @if ($content->get(2))
                                    <img src="/assets/uploads/{{ $content->get(2)['image'] }}" alt="" />
                                @endif
                            </div>
                        </div>

                        <div class="spin-vinyl-disc">
                            <div class="spin-vinyl-label">
                                <img src="{{ asset('assets/ui/logo-spin.png') }}" alt="" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Film Strip Divider (Papan 1) --}}
    <x-public.film-strip />

    {{-- Section: Our Podcast (Full-bleed Sky) --}}
    <section class="spin-band spin-band--sky">
        <div class="spin-halftone spin-halftone--left" aria-hidden="true"></div>
        <div class="spin-container">
            <div class="spin-section__header">
                <x-public.sticker text="OUR PODCAST" tone="yellow" size="l" tag="h2" />
                <x-public.pill tone="maroon" size="l" href="/listen">
                    Lihat Semua
                </x-public.pill>
            </div>

            @if ($content->isNotEmpty())
                <div id="podcast-gallery" class="spin-grid-programs">
                    @foreach ($content as $podcast)
                        <x-public.program-card :content="$podcast" :index="$loop->index" />
                    @endforeach
                </div>
            @else
                <div class="spin-empty-card">Belum ada segmen podcast yang tersedia.</div>
            @endif
        </div>
    </section>

    {{-- Section: Our Crew (Full-bleed Cream) --}}
    <section class="spin-band spin-band--cream">
        <div class="spin-halftone spin-halftone--right" aria-hidden="true"></div>
        <div class="spin-container">
            <div class="spin-section__header">
                <x-public.sticker text="OUR CREW" tone="yellow" size="l" tag="h2" />
            </div>

            @if ($crew->isNotEmpty())
                <div data-carousel>
                    <div id="crew-slider" data-carousel-track class="spin-carousel__track">
                        @foreach ($crew as $anggota)
                            <div class="spin-carousel__slide">
                                <x-public.crew-card :crew="$anggota" :index="$loop->index" />
                            </div>
                        @endforeach
                    </div>

                    <div class="spin-carousel__footer">
                        <x-public.carousel-controls :dots="min(max($crew->count(), 1), 5)" />

                        <x-public.pill tone="maroon" size="l" href="/crew">
                            Lihat Semua
                        </x-public.pill>
                    </div>
                </div>
            @else
                <div class="spin-empty-card">Belum ada crew.</div>
            @endif
        </div>
    </section>

    {{-- Floating Live Radio Player --}}
    <div class="spin-radio-float">
        <div id="radioHint" class="spin-radio-float__hint">Play Radio Now! &darr;</div>

        <button type="button" id="playButton" class="spin-radio-float__btn">
            <span class="spin-radio-float__circle">
                <svg id="playIcon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M8 5v14l11-7z" />
                </svg>
                <svg id="pauseIcon" class="is-hidden" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M6 5h4v14H6zm8 0h4v14h-4z" />
                </svg>
            </span>

            <span id="radioLabel">Dengarkan Live Radio</span>

            <span id="waveAnim" class="spin-radio-wave is-hidden" aria-hidden="true">
                <span></span><span></span><span></span><span></span>
            </span>
        </button>

        <audio id="radioAudio" src="https://radio.spintheradiofm.site/listen/radio-strfm/radio.mp3" preload="none"></audio>
    </div>
</x-public.layout>
