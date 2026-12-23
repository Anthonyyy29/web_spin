@props(['item', 'lead' => false, 'excerpt' => false, 'variant' => 'card'])
@php($href = url('/news/details/'.$item['id']))
@if ($variant === 'tile')
    <a href="{{ $href }}" {{ $attributes->class(['news-tile', 'news-tile--lead' => $lead]) }}>
        <img class="news-tile__img" src="/assets/uploads/{{ $item['image'] }}" alt="" loading="lazy">
        <span class="news-tile__caption">
            <strong class="news-tile__title">{{ $item['title'] }}</strong>
            <time class="news-tile__date">{{ $item['created_at'] }}</time>
        </span>
    </a>
@elseif ($variant === 'row')
    <a href="{{ $href }}" {{ $attributes->class(['news-row']) }}>
        <img class="news-row__img" src="/assets/uploads/{{ $item['image'] }}" alt="" loading="lazy">
        <span class="news-row__body">
            <strong class="news-row__title">{{ $item['title'] }}</strong>
            <time class="news-row__date">{{ $item['created_at'] }}</time>
        </span>
    </a>
@else
    <a href="{{ $href }}" {{ $attributes->class(['news-card', 'news-card--lead' => $lead]) }}>
        <span class="news-card__frame">
            <img src="/assets/uploads/{{ $item['image'] }}" alt="" loading="lazy">
        </span>
        <span class="news-card__body">
            <strong class="news-card__title">{{ $item['title'] }}</strong>
            @if ($excerpt)
                <span class="news-card__excerpts">
                    @foreach ($item['description_row'] as $description)
                        @if ($description !== '')
                            <span class="news-card__excerpt">{{ $description }}</span>
                        @endif
                    @endforeach
                </span>
            @endif
            <span class="news-card__foot">
                @if ($excerpt)
                    <span class="news-card__more">Read More</span>
                @endif
                <time class="news-card__date">{{ $item['created_at'] }}</time>
            </span>
        </span>
    </a>
@endif
