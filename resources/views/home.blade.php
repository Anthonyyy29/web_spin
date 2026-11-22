<x-layouts.public title="STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/pages/home.css') }}">
    @endpush

    @php
        $programTones = ['pink', 'lav', 'green', 'orange'];
        $roleTones = ['yellow', 'green', 'sky', 'orange'];
    @endphp

    <section class="home-hero">
        <svg class="home-hero__wave" viewBox="0 0 1440 116" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <path d="M0 0H1440V30C1280 90 1120 110 960 70C800 30 640 20 480 60C320 100 160 90 0 50Z" fill="currentColor"/>
        </svg>
        <div class="home-hero__dots halftone" aria-hidden="true"></div>
        <svg class="home-hero__burst home-hero__burst--orange" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><polygon points="50.0,4.7 59.3,21.5 77.3,12.4 74.3,32.4 94.7,35.5 80.0,50.0 96.1,65.0 74.3,67.7 77.3,87.6 59.2,78.5 50.0,98.2 40.7,78.5 26.8,81.9 25.7,67.6 8.4,63.5 20.0,50.0 3.9,35.0 25.7,32.3 23.2,13.1 40.8,21.5" fill="currentColor" stroke="var(--ink)" stroke-width="2" stroke-linejoin="round"/></svg>
        <svg class="home-hero__burst home-hero__burst--orange-left" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><polygon points="50.0,4.7 59.3,21.5 77.3,12.4 74.3,32.4 94.7,35.5 80.0,50.0 96.1,65.0 74.3,67.7 77.3,87.6 59.2,78.5 50.0,98.2 40.7,78.5 26.8,81.9 25.7,67.6 8.4,63.5 20.0,50.0 3.9,35.0 25.7,32.3 23.2,13.1 40.8,21.5" fill="currentColor" stroke="var(--ink)" stroke-width="2" stroke-linejoin="round"/></svg>

        <div class="container home-hero__inner">
            <div class="home-hero__text">
                <x-public.sticker tag="h1" size="lg">SPIN THE RADIO</x-public.sticker>
                <p class="home-hero__tagline">Voice, Inspire, Action!</p>
                <p class="home-hero__lead">
                    Radio kampus Universitas Esa Unggul.<br>
                    Suara anak kampus, didengar di mana saja.
                </p>
                <div class="home-hero__cta">
                    <x-public.pill :href="route('listen')" tone="maroon">Lihat podcast</x-public.pill>
                    <x-public.pill :href="route('listen')" tone="pink">Listen</x-public.pill>
                </div>
            </div>
        </div>

        <div class="home-hero__art" aria-hidden="true">
            <svg class="home-hero__burst home-hero__burst--sky" viewBox="0 0 100 100" focusable="false"><polygon points="50.0,8.5 57.2,20.9 70.7,10.6 69.9,27.6 85.3,25.7 78.1,39.4 94.8,44.6 79.8,53.6 92.4,66.1 74.7,67.1 76.4,79.8 63.9,76.6 59.4,88.2 50.0,80.0 38.6,96.0 36.0,76.6 22.3,81.2 25.3,67.0 11.2,64.7 20.2,53.6 1.4,44.1 22.0,39.3 14.0,25.1 30.1,27.5 28.0,8.0 42.8,20.9" fill="currentColor" stroke="var(--ink)" stroke-width="1.2" stroke-linejoin="round"/></svg>
            <div class="home-vinyl">
                <span class="home-vinyl__groove home-vinyl__groove--a"></span>
                <span class="home-vinyl__groove home-vinyl__groove--b"></span>
                <span class="home-vinyl__label"><span class="home-vinyl__hole"></span></span>
            </div>
            <span class="home-polaroid home-polaroid--lav"></span>
            <span class="home-polaroid home-polaroid--sky"></span>
            <span class="home-polaroid home-polaroid--green"></span>
            <svg class="home-hero__star home-hero__star--lg" viewBox="0 0 24 24" focusable="false"><path d="M12 2l3 7 7 .6-5.3 4.7 1.6 7.2L12 17.8 5.7 21.5l1.6-7.2L2 9.6 9 9z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            <svg class="home-hero__star home-hero__star--sm" viewBox="0 0 24 24" focusable="false"><path d="M12 2l3 7 7 .6-5.3 4.7 1.6 7.2L12 17.8 5.7 21.5l1.6-7.2L2 9.6 9 9z" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/></svg>
        </div>
    </section>

    <x-public.film-strip>SPIN THE RADIO &#9733; VOICE, INSPIRE, ACTION! &#9733; STRFM ESA UNGGUL &#9733; SPIN THE RADIO &#9733; VOICE, INSPIRE, ACTION! &#9733;</x-public.film-strip>

    <section class="home-section home-podcast" aria-labelledby="podcast-title">
        <div class="home-section__dots home-section__dots--left halftone" aria-hidden="true"></div>
        <div class="container position-relative">
            <div class="home-section__head">
                <x-public.sticker tag="h2" size="md" id="podcast-title">Our Podcast</x-public.sticker>
                <x-public.pill :href="route('listen')" tone="maroon" class="home-section__more">Lihat semua</x-public.pill>
            </div>

            @if ($content->isEmpty())
                <p class="home-empty">Belum ada podcast.</p>
            @else
                <div class="row g-4 mt-2" id="podcast-gallery">
                    @foreach ($content as $podcast)
                        <div class="col-6 col-lg-3">
                            <x-public.program-card
                                :href="'/listen/content/'.$podcast['id']"
                                :image="$podcast['image']"
                                :title="$podcast['title']"
                                :number="$loop->iteration"
                                :episode-count="$podcast['episodes_count'] ?? null"
                                :tone="$programTones[$loop->index % 4]"
                            />
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="home-section__cta">
                <x-public.pill :href="route('listen')" tone="maroon">Lihat semua</x-public.pill>
            </div>
        </div>
    </section>

    <section class="home-section home-crew" aria-labelledby="crew-title">
        <div class="home-section__dots home-section__dots--right halftone" aria-hidden="true"></div>
        <div class="container position-relative">
            <x-public.sticker tag="h2" size="md" tone="sky" id="crew-title">Our Crew</x-public.sticker>

            @if ($crew->isEmpty())
                <p class="home-empty">Belum ada crew.</p>
            @else
                <div class="home-crew__viewport">
                    <div id="crew-slider" class="home-crew__row" tabindex="0" role="group" aria-roledescription="carousel" aria-label="Daftar crew">
                        @foreach ($crew as $anggota)
                            <article class="crew-card" aria-label="{{ $anggota['name'] }}">
                                <span class="crew-card__sil" aria-hidden="true"></span>
                                @if (! empty($anggota['image']))
                                    <img class="crew-card__photo" src="/assets/uploads/{{ $anggota['image'] }}" alt="" loading="lazy" onerror="this.remove()">
                                @endif
                                <p class="crew-card__role crew-card__role--{{ $roleTones[$loop->index % 4] }}">{{ $anggota['role'] }}</p>
                                <div class="crew-card__foot">
                                    <strong class="crew-card__name">{{ $anggota['name'] }}</strong>
                                    <span class="crew-card__links">
                                        @if (! empty($anggota['instagram_link']))
                                            <a class="crew-card__link" href="{{ $anggota['instagram_link'] }}" target="_blank" rel="noopener" aria-label="Instagram {{ $anggota['name'] }}"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                                        @endif
                                        @if (! empty($anggota['linkedin_link']))
                                            <a class="crew-card__link" href="{{ $anggota['linkedin_link'] }}" target="_blank" rel="noopener" aria-label="LinkedIn {{ $anggota['name'] }}"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                                        @endif
                                    </span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="home-crew__controls">
                @unless ($crew->isEmpty())
                    <div class="home-crew__nav" data-crew-controls>
                        <div class="home-crew__nav-row">
                            <button type="button" class="home-crew__arrow" data-crew-prev aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
                            <div class="home-crew__dots" data-crew-dots></div>
                            <button type="button" class="home-crew__arrow" data-crew-next aria-label="Berikutnya"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
                        </div>
                        <p class="home-crew__hint">Geser &rarr;</p>
                    </div>
                @endunless
                <x-public.pill :href="route('crew')" tone="maroon" class="home-section__more">Lihat semua</x-public.pill>
            </div>

            <div class="home-section__cta">
                <x-public.pill :href="route('crew')" tone="maroon">Lihat semua</x-public.pill>
            </div>
        </div>
    </section>

    @push('scripts')
        <script src="{{ asset('assets/js/crew-carousel.js') }}"></script>
    @endpush
</x-layouts.public>
