<x-public.layout active="crew" title="Our Crew — Spin The Radio FM">
    <x-public.page-header
        title="OUR CREW"
        :breadcrumbs="[['label' => 'Home', 'url' => '/home'], ['label' => 'Crew']]" />

    <section class="spin-band spin-band--cream">
        <div class="spin-container">
            @if ($crew->isNotEmpty())
                <div class="spin-grid-crew">
                    @foreach ($crew as $anggota)
                        <x-public.crew-card :crew="$anggota" :index="$loop->index" />
                    @endforeach
                </div>
            @else
                <div class="spin-empty-card">Belum ada crew.</div>
            @endif
        </div>
    </section>
</x-public.layout>
