@props(['crew', 'tone' => 'yellow'])
<article {{ $attributes->class(['crew-card']) }} aria-label="{{ $crew['name'] }}">
    <span class="crew-card__sil" aria-hidden="true"></span>
    @if (! empty($crew['image']))
        <img class="crew-card__photo" src="/assets/uploads/{{ $crew['image'] }}" alt="" loading="lazy" onerror="this.remove()">
    @endif
    <p class="crew-card__role crew-card__role--{{ $tone }}">{{ $crew['role'] }}</p>
    <div class="crew-card__foot">
        <strong class="crew-card__name">{{ $crew['name'] }}</strong>
        <span class="crew-card__links">
            @if (! empty($crew['instagram_link']))
                <a class="crew-card__link" href="{{ $crew['instagram_link'] }}" target="_blank" rel="noopener" aria-label="Instagram {{ $crew['name'] }}"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
            @endif
            @if (! empty($crew['linkedin_link']))
                <a class="crew-card__link" href="{{ $crew['linkedin_link'] }}" target="_blank" rel="noopener" aria-label="LinkedIn {{ $crew['name'] }}"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            @endif
        </span>
    </div>
</article>
