@props(['number' => null, 'title' => '', 'subtitle' => null, 'image' => null, 'href' => '#', 'tag' => 'PODCAST', 'tone' => 'pink'])
<a href="{{ $href }}" {{ $attributes->class(['program-card']) }}>
    <span class="program-card__strip" aria-hidden="true">{{ $tag }}</span>
    <span class="program-card__frame">
        @if ($image)
            <img src="{{ asset('assets/uploads/'.$image) }}" alt="{{ $title }}" loading="lazy">
        @else
            <span class="program-card__ph program-card__ph--{{ $tone }}" aria-hidden="true"></span>
        @endif
    </span>
    <span class="program-card__row">
        @if ($number !== null)
            <span class="program-card__num">{{ $number }}</span>
        @endif
        <span class="program-card__text">
            <strong class="program-card__title">{{ $title }}</strong>
            @if ($subtitle)
                <small class="program-card__sub">{{ $subtitle }}</small>
            @endif
        </span>
    </span>
</a>
