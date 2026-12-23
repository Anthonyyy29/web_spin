<x-layouts.public title="Crew - STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/crew.css')">
    @endpush

    @php
        $roleTones = ['yellow', 'green', 'sky', 'orange'];
    @endphp

    <x-public.page-header title="Our Crew" :crumbs="[['Home', route('home')], ['Crew', null]]" />

    <section class="crew-page" aria-label="Daftar crew">
        <div class="crew-page__wrap">
            @if ($crew->isEmpty())
                <p class="crew-page__empty">Belum ada crew.</p>
            @else
                <div class="crew-page__grid">
                    @foreach ($crew as $anggota)
                        <x-public.crew-card :crew="$anggota" :tone="$roleTones[$loop->index % 4]" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
