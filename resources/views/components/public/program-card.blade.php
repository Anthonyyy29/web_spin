@props(['number' => null, 'title' => '', 'subtitle' => null, 'episodeCount' => null, 'image' => null, 'href' => '#', 'tag' => 'PODCAST', 'tone' => 'pink'])
<a href="{{ $href }}" {{ $attributes->class(['program-card']) }}>
    <span class="program-card__strip" aria-hidden="true">{{ $tag }}</span>
    <span class="program-card__frame">
        @if ($image)
            <img src="{{ asset('assets/uploads/'.$image) }}" alt="" loading="lazy">
        @else
            <span class="program-card__ph program-card__ph--{{ $tone }}" aria-hidden="true"></span>
        @endif
    </span>
    <span class="program-card__row">
        <span class="program-card__text">
            <strong class="program-card__title">{{ $title }}</strong>
            @if ($subtitle)
                <small class="program-card__sub">{{ $subtitle }}</small>
            @elseif ($episodeCount !== null)
                <small class="program-card__sub">
                    <span class="program-card__sub-long">Episode terbaru &middot; {{ $episodeCount }} episode</span>
                    <span class="program-card__sub-short">{{ $episodeCount }} eps</span>
                </small>
            @endif
        </span>
        @if ($number !== null)
            <span class="program-card__num">{{ $number }}</span>
        @endif
    </span>
</a>
