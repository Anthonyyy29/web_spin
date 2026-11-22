@props(['categories' => [], 'active' => null, 'showAll' => true, 'plain' => false])
<nav {{ $attributes->class(['news-categories', 'news-categories--plain' => $plain]) }} aria-label="Kategori berita">
    <ul class="news-categories__list">
        @if ($showAll)
            @php($isAllActive = $active === null)
            <li>
                <x-public.pill
                    :href="route('news')"
                    :tone="$isAllActive ? 'maroon' : 'cream'"
                    :aria-current="$isAllActive ? 'page' : null"
                    class="news-categories__pill"
                >All</x-public.pill>
            </li>
        @endif
        @foreach ($categories as $category)
            @php($isActive = $active === $category)
            <li>
                <x-public.pill
                    :href="url('/news/category/'.rawurlencode($category))"
                    :tone="$isActive ? 'maroon' : 'cream'"
                    :aria-current="$isActive ? 'page' : null"
                    class="news-categories__pill"
                >{{ $category }}</x-public.pill>
            </li>
        @endforeach
    </ul>
</nav>
