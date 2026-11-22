<x-layouts.public title="Crew - STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/pages/crew.css') }}">
    @endpush

    @php
        $roleTones = ['yellow', 'green', 'sky', 'orange'];
    @endphp

    <x-public.page-header title="Our Crew" :crumbs="[['Home', route('home')], ['Crew', null]]" />

    <section class="crew-page" aria-label="Daftar crew">
        <div class="container">
            @if ($crew->isEmpty())
                <p class="crew-page__empty">Belum ada crew.</p>
            @else
                <div class="row g-4">
                    @foreach ($crew as $anggota)
                        <div class="col-6 col-md-4 col-lg-3">
                            <article class="crew-card" aria-label="{{ $anggota['name'] }}">
                                <img class="crew-card__photo" src="/assets/uploads/{{ $anggota['image'] }}" alt="" loading="lazy">
                                <p class="crew-card__role crew-card__role--{{ $roleTones[$loop->index % 4] }}">{{ $anggota['role'] }}</p>
                                <div class="crew-card__foot">
                                    <strong class="crew-card__name">{{ $anggota['name'] }}</strong>
                                    <span class="crew-card__social">
                                        @if (! empty($anggota['instagram_link']))
                                            <a href="{{ $anggota['instagram_link'] }}" target="_blank" rel="noopener" aria-label="Instagram {{ $anggota['name'] }}"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                                        @endif
                                        @if (! empty($anggota['linkedin_link']))
                                            <a href="{{ $anggota['linkedin_link'] }}" target="_blank" rel="noopener" aria-label="LinkedIn {{ $anggota['name'] }}"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                                        @endif
                                    </span>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
