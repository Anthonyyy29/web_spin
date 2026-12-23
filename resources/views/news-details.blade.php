<x-public.layout active="news" :title="$news['title'].' — Spin The Radio FM'">
    <x-public.page-header
        title="NEWS"
        :breadcrumbs="[
            ['label' => 'Home', 'url' => '/home'],
            ['label' => 'News', 'url' => '/news'],
            ['label' => $news['title']],
        ]" />

    {{-- Section Detail Berita (Full-bleed Sky Blue sesuai Figma 31:1790 & 31:1872) --}}
    <article class="spin-band spin-band--sky spin-news-detail-band">
        <div class="spin-container">
            {{-- Bar Pil Kategori (Papan 6) --}}
            <nav aria-label="Kategori berita" class="spin-cat-bar__nav spin-cat-bar__nav--detail">
                <x-public.category-pill href="/news" :active="false">All</x-public.category-pill>
                @foreach ($categoryList as $category)
                    <x-public.category-pill href="/news/category/{{ $category }}" :active="($news['category'] ?? '') === $category">
                        {{ $category }}
                    </x-public.category-pill>
                @endforeach
            </nav>

            <div class="spin-news-detail">
                {{-- Kolom Kiri: Gambar Berita atau Embed Instagram Reel --}}
                <div>
                    @if (! empty($news['video']))
                        <div class="spin-news-detail__media-box spin-news-detail__media-box--reel">
                            <blockquote
                                class="instagram-media"
                                data-instgrm-permalink="https://www.instagram.com/reel/{{ $news['video'] }}/?utm_source=ig_embed&amp;utm_campaign=loading"
                                data-instgrm-version="14"
                                style="background:#FFF; border:0; border-radius:6px; margin:0 auto; max-width:400px; min-width:260px; padding:0; width:100%;">
                                <div style="padding:16px; text-align:center;">
                                    <a href="https://www.instagram.com/reel/{{ $news['video'] }}/" target="_blank" rel="noopener noreferrer" style="font-size:0.875rem; font-weight:700; color:var(--spin-maroon); text-decoration:underline;">
                                        View this post on Instagram (@spintheradiofm)
                                    </a>
                                </div>
                            </blockquote>
                            <script async src="//www.instagram.com/embed.js"></script>
                        </div>
                    @else
                        <div class="spin-news-detail__media-box">
                            <img src="{{ url('assets/uploads/'.$news['image']) }}" alt="{{ $news['title'] }}" />
                        </div>
                    @endif
                </div>

                {{-- Kolom Kanan: Judul, Tanggal & Isi Berita --}}
                <div>
                    <h2 class="spin-news-detail__title">{{ $news['title'] }}</h2>
                    <p class="spin-news-detail__date">{{ $news['created_at'] }}</p>

                    <div class="spin-article-prose">
                        @foreach ($news['description_row'] as $description)
                            @if ($description === '')
                                <div style="height: 0.5rem;"></div>
                            @else
                                <p>{{ $description }}</p>
                            @endif
                        @endforeach
                    </div>

                    <div style="margin-top: 2rem;">
                        <x-public.pill tone="yellow" size="m" href="/news">
                            &larr; Kembali ke Berita
                        </x-public.pill>
                    </div>
                </div>
            </div>
        </div>
    </article>
</x-public.layout>
