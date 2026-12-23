<x-public.layout active="news" title="News — Spin The Radio FM">
    <x-public.page-header
        title="NEWS"
        :breadcrumbs="[['label' => 'Home', 'url' => '/home'], ['label' => 'News']]" />

    {{-- Bar Pil Kategori (Papan 6) --}}
    <div class="spin-cat-bar">
        <div class="spin-container">
            <nav aria-label="Kategori berita" class="spin-cat-bar__nav">
                <x-public.category-pill href="/news" :active="true">All</x-public.category-pill>
                @foreach ($categoryList as $category)
                    <x-public.category-pill href="/news/category/{{ $category }}" :active="false">
                        {{ $category }}
                    </x-public.category-pill>
                @endforeach
            </nav>
        </div>
    </div>

    {{-- Section: Top News (Full-bleed Sky + Mosaik 1+4) --}}
    <section class="spin-band spin-band--sky">
        <div class="spin-container">
            <div class="spin-section__header">
                <x-public.sticker text="TOP NEWS" tone="yellow" size="l" tag="h2" />
            </div>

            @if (isset($top_news) && $top_news->isNotEmpty())
                @php
                    $featured = $top_news->first();
                    $secondary = $top_news->slice(1, 4);
                @endphp

                <div class="spin-news-mosaic">
                    {{-- Tile Besar --}}
                    <a href="/news/details/{{ $featured['id'] }}" class="spin-news-tile spin-news-tile--large">
                        <img src="/assets/uploads/{{ $featured['image'] }}" alt="{{ $featured['title'] }}" class="spin-news-tile__img" />
                        <div class="spin-news-tile__bar">
                            <h3 class="spin-news-tile__title">{{ $featured['title'] }}</h3>
                            <span class="spin-news-tile__date">{{ $featured['created_at'] }}</span>
                        </div>
                    </a>

                    {{-- 4 Tile Kecil (2x2) --}}
                    @if ($secondary->isNotEmpty())
                        <div class="spin-news-subgrid">
                            @foreach ($secondary as $item)
                                <a href="/news/details/{{ $item['id'] }}" class="spin-news-tile spin-news-tile--small">
                                    <img src="/assets/uploads/{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy" class="spin-news-tile__img" />
                                    <div class="spin-news-tile__bar">
                                        <h3 class="spin-news-tile__title">{{ $item['title'] }}</h3>
                                        <span class="spin-news-tile__date">{{ $item['created_at'] }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="spin-empty-card">Belum ada berita yang dipublikasikan.</div>
            @endif
        </div>
    </section>

    {{-- Section: Blok Berita Per Kategori (Cream + 2x2 Blok Berwarna) --}}
    @php
        $nonEmptyCategories = collect($categorized_news)->filter(fn ($articles) => $articles->isNotEmpty());
    @endphp

    @if ($nonEmptyCategories->isNotEmpty())
        <section class="spin-band spin-band--cream">
            <div class="spin-container">
                <div class="spin-news-blocks">
                    @foreach ($nonEmptyCategories as $category => $articles)
                        <div class="spin-news-block spin-news-block--{{ $loop->index % 4 }}">
                            <x-public.sticker :text="strtoupper($category)" tone="yellow" size="m" tag="h2" />

                            @foreach ($articles as $article)
                                <a href="/news/details/{{ $article['id'] }}" class="spin-news-row-card">
                                    <div class="spin-news-row-card__thumb spin-news-row-card__thumb--{{ ($loop->parent->index + $loop->index) % 5 }}">
                                        <img src="/assets/uploads/{{ $article['image'] }}" alt="{{ $article['title'] }}" loading="lazy" />
                                    </div>
                                    <div class="spin-news-row-card__text">
                                        <h3 class="spin-news-row-card__title">{{ $article['title'] }}</h3>
                                        <span class="spin-news-row-card__date">{{ $article['created_at'] }}</span>
                                    </div>
                                </a>
                            @endforeach

                            <a href="/news/category/{{ $category }}" class="spin-view-more-btn">
                                <span>VIEW MORE</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-public.layout>
