<x-public.layout active="home" title="Spin The Radio FM — Universitas Esa Unggul">
    {{-- Hero Section (Figma Home / Desktop 1440 & Mobile 390) --}}
    <section class="spin-hero">
        {{-- Gelombang maroon menyambung dari Navbar --}}
        <div class="spin-hero__top-wave" aria-hidden="true">
            <img src="{{ asset('assets/ui/home/wave-maroon.svg') }}" alt="" />
        </div>

        {{-- Dekorasi Halftone & Starburst persis Figma --}}
        <img src="{{ asset('assets/ui/home/halftone-hero.svg') }}" alt="" aria-hidden="true" class="spin-hero__halftone" />
        <img src="{{ asset('assets/ui/home/starburst-sky.svg') }}" alt="" aria-hidden="true" class="spin-hero__starburst-sky" />
        <img src="{{ asset('assets/ui/home/starburst-orange.svg') }}" alt="" aria-hidden="true" class="spin-hero__starburst-orange spin-hero__starburst-orange--left" />
        <img src="{{ asset('assets/ui/home/starburst-orange.svg') }}" alt="" aria-hidden="true" class="spin-hero__starburst-orange spin-hero__starburst-orange--mid" />

        <div class="spin-container spin-hero__inner">
            <div class="spin-hero__grid">
                <div class="spin-hero__copy">
                    <x-public.sticker text="SPIN THE RADIO" tone="yellow" size="xl" tag="h1" />

                    <p class="spin-hero__tagline" data-text="Voice, Inspire, Action!">Voice, Inspire, Action!</p>

                    <p class="spin-hero__desc">
                        Radio kampus Universitas Esa Unggul.<br />
                        Suara anak kampus, didengar di mana saja.
                    </p>

                    <div class="spin-hero__actions">
                        <x-public.pill tone="maroon" size="l" href="/listen" class="spin-pill--full-mobile">
                            Dengarkan
                        </x-public.pill>
                        <x-public.pill tone="pink" size="l" href="/news" class="spin-pill--full-mobile">
                            News
                        </x-public.pill>
                    </div>
                </div>

                {{-- Visual Vinyl + 3 Polaroid + 2 Bintang Outline Orange --}}
                <div class="spin-hero__visual" aria-hidden="true">
                    <div class="spin-vinyl-stage">
                        <div class="spin-vinyl-disc">
                            <div class="spin-vinyl-label">
                                <img src="{{ asset('assets/ui/logo-spin.png') }}" alt="" />
                            </div>
                        </div>

                        <div class="spin-polaroid-mini spin-polaroid-mini--top">
                            <div class="spin-polaroid-mini__frame">
                                @if ($content->get(0))
                                    <img src="/assets/uploads/{{ $content->get(0)['image'] }}" alt="" />
                                @endif
                            </div>
                        </div>

                        <div class="spin-polaroid-mini spin-polaroid-mini--mid">
                            <div class="spin-polaroid-mini__frame">
                                @if ($content->get(1))
                                    <img src="/assets/uploads/{{ $content->get(1)['image'] }}" alt="" />
                                @endif
                            </div>
                        </div>

                        <div class="spin-polaroid-mini spin-polaroid-mini--bottom">
                            <div class="spin-polaroid-mini__frame">
                                @if ($content->get(2))
                                    <img src="/assets/uploads/{{ $content->get(2)['image'] }}" alt="" />
                                @endif
                            </div>
                        </div>

                        <img src="{{ asset('assets/ui/home/star-outline.svg') }}" alt="" class="spin-vinyl-star spin-vinyl-star--lg" />
                        <img src="{{ asset('assets/ui/home/star-outline.svg') }}" alt="" class="spin-vinyl-star spin-vinyl-star--sm" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Film Strip Divider (Papan 1) --}}
    <x-public.film-strip />

    {{-- Section: Our Podcast (Gradasi Sky → Peach #FFB26B) --}}
    <section class="spin-band spin-band--home-podcast">
        <img src="{{ asset('assets/ui/home/halftone-left.svg') }}" alt="" aria-hidden="true" class="spin-band-halftone spin-band-halftone--left" />
        <div class="spin-container spin-band__content">
            <div class="spin-section__header">
                <x-public.sticker text="OUR PODCAST" tone="yellow" size="l" tag="h2" />
                <div class="spin-only-desktop">
                    <x-public.pill tone="maroon" size="l" href="/listen">
                        Lihat Semua
                    </x-public.pill>
                </div>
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

            <div class="spin-only-mobile spin-section__mobile-cta">
                <x-public.pill tone="maroon" size="l" href="/listen" class="spin-pill--full-mobile">
                    Lihat Semua
                </x-public.pill>
            </div>
        </div>
    </section>

    {{-- Section: Our Crew (Gradasi Lavender → Pink) --}}
    <section class="spin-band spin-band--home-crew">
        <img src="{{ asset('assets/ui/home/halftone-right.svg') }}" alt="" aria-hidden="true" class="spin-band-halftone spin-band-halftone--right" />
        <div class="spin-container spin-band__content">
            <div class="spin-section__header">
                <x-public.sticker text="OUR CREW" tone="yellow" size="l" tag="h2" />
            </div>
        </div>

        @if ($crew->isNotEmpty())
            <div data-carousel class="spin-band__content">
                <div class="spin-carousel-bleed">
                    <div id="crew-slider" data-carousel-track class="spin-carousel__track">
                        @foreach ($crew as $anggota)
                            <div class="spin-carousel__slide">
                                <x-public.crew-card :crew="$anggota" :index="$loop->index" />
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="spin-container">
                    <div class="spin-carousel__footer">
                        <x-public.carousel-controls :dots="min(max($crew->count(), 1), 5)" />

                        <x-public.pill tone="maroon" size="l" href="/crew" class="spin-pill--full-mobile">
                            Lihat Semua
                        </x-public.pill>
                    </div>
                </div>
            </div>
        @else
            <div class="spin-container spin-band__content">
                <div class="spin-empty-card">Belum ada crew.</div>
            </div>
        @endif
    </section>
</x-public.layout>
