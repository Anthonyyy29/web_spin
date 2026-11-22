@props(['item', 'lead' => false, 'excerpt' => false])
<a href="{{ url('/news/details/'.$item['id']) }}" {{ $attributes->class(['news-card', 'news-card--lead' => $lead]) }}>
    <span class="news-card__frame">
        <img src="/assets/uploads/{{ $item['image'] }}" alt="" loading="lazy">
    </span>
    <span class="news-card__body">
        <time class="news-card__date"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $item['created_at'] }}</time>
        <strong class="news-card__title">{{ $item['title'] }}</strong>
        @if ($excerpt)
            @foreach ($item['description_row'] as $description)
                @if ($description !== '')
                    <span class="news-card__excerpt">{{ $description }}</span>
                @endif
            @endforeach
            <span class="news-card__more">Read More</span>
        @endif
    </span>
</a>
