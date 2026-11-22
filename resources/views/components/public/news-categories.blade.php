@props(['categories' => [], 'active' => null])
<nav class="news-categories" aria-label="Kategori berita">
    <ul class="news-categories__list">
        @foreach ($categories as $category)
            @php($isActive = $active === $category)
            <li>
                <x-public.pill
                    :href="url('/news/category/'.rawurlencode($category))"
                    :tone="$isActive ? 'maroon' : 'yellow'"
                    :aria-current="$isActive ? 'page' : null"
                    class="news-categories__pill"
                >{{ $category }}</x-public.pill>
            </li>
        @endforeach
    </ul>
</nav>
