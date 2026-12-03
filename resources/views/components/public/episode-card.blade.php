@props(['episode'])
<article {{ $attributes->class(['podcast-card']) }} aria-label="{{ $episode['title'] }}">
    <h3 class="podcast-card__title">{{ $episode['title'] }}</h3>
    <div class="podcast-card__player">
        <iframe src="{{ $episode['audio'] }}" title="{{ $episode['title'] }}" loading="lazy" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"></iframe>
    </div>
    <h4 class="podcast-card__label">Deskripsi</h4>
    <p class="podcast-card__desc">{{ $episode['description'] }}</p>
    <button type="button" class="read-more pill pill--maroon pill--m" hidden>Lihat Selengkapnya</button>
</article>
