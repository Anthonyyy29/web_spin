<?php

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('daftar news memuat judul, tautan detail, dan pil semua kategori', function () {
    $news = News::factory()->create(['title' => 'Berita Daftar Unik', 'category' => 'Campus Buzz']);

    $response = $this->get('/news')
        ->assertOk()
        ->assertSee('Berita Daftar Unik')
        ->assertSee('href="'.url('/news/details/'.$news->id).'"', false);

    foreach (News::CATEGORIES as $category) {
        $response->assertSee('href="'.url('/news/category/'.rawurlencode($category)).'"', false);
    }
});

test('kategori dengan spasi ter-encode dan halamannya terbuka', function () {
    News::factory()->create(['title' => 'Berita Kampus', 'category' => 'Campus Buzz']);

    $this->get('/news')->assertSee('/news/category/Campus%20Buzz', false);
    $this->get('/news/category/Campus%20Buzz')->assertOk()->assertSee('Berita Kampus');
});

/**
 * Ambil markup nav kategori saja agar assertion tidak tercampur breadcrumb.
 */
function newsCategoryNav(string $html): string
{
    preg_match('~<nav[^>]*aria-label="Kategori berita".*?</nav>~s', $html, $match);

    return $match[0] ?? '';
}

test('halaman kategori menandai pil aktif saja di nav kategori', function () {
    $nav = newsCategoryNav($this->get('/news/category/Campus%20Buzz')->assertOk()->getContent());

    expect(substr_count($nav, 'aria-current="page"'))->toBe(1);
    expect($nav)->toMatch('~href="[^"]*/news/category/Campus%20Buzz"[^>]*aria-current="page"[^>]*>\s*Campus Buzz~');
});

test('pil ALL menaut ke /news dan aktif hanya di /news', function () {
    $index = newsCategoryNav($this->get('/news')->assertOk()->getContent());
    expect($index)->toMatch('~href="'.preg_quote(route('news'), '~').'"[^>]*aria-current="page"[^>]*>\s*All~');
    expect(substr_count($index, 'aria-current="page"'))->toBe(1);

    $category = newsCategoryNav($this->get('/news/category/SpinTerview')->getContent());
    expect($category)->toContain('href="'.route('news').'"')
        ->and($category)->not->toMatch('~href="'.preg_quote(route('news'), '~').'"[^>]*aria-current~');

    $news = News::factory()->create(['category' => 'SpinTerview']);
    $detail = newsCategoryNav($this->get('/news/details/'.$news->id)->getContent());
    expect($detail)->not->toContain('href="'.route('news').'"');
});

test('detail menandai pil kategori artikel sebagai aktif', function () {
    $news = News::factory()->create(['category' => 'Daily Content']);

    $nav = newsCategoryNav($this->get('/news/details/'.$news->id)->assertOk()->getContent());

    expect(substr_count($nav, 'aria-current="page"'))->toBe(1);
    expect($nav)->toMatch('~/news/category/Daily%20Content"[^>]*aria-current="page"~');
});

test('crumb news memakai route home dan news', function () {
    $news = News::factory()->create();

    foreach (['/news/category/SpinTerview', '/news/details/'.$news->id] as $path) {
        $this->get($path)
            ->assertOk()
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('href="'.route('news').'"', false);
    }
});

test('kartu news memuat lead, kutipan, dan Read More pada halaman kategori', function () {
    News::factory()->create(['title' => 'Kartu Kutipan', 'category' => 'SpinTerview', 'description' => "Kutipan satu\n\nKutipan dua"]);

    $this->get('/news/category/SpinTerview')
        ->assertOk()
        ->assertSee('news-card__excerpt', false)
        ->assertSee('Kutipan satu')
        ->assertSee('Kutipan dua')
        ->assertSee('Read More');
});

test('komponen news-card: varian tile lead, row, dan kartu tanpa kutipan', function () {
    $item = ['id' => 7, 'image' => 'x.jpg', 'title' => 'Judul Komponen', 'created_at' => '01-Nov-2026', 'description_row' => ['Isi']];

    $tile = (string) $this->blade('<x-public.news-card variant="tile" :item="$item" :lead="true" />', ['item' => $item]);
    expect($tile)->toContain('news-tile--lead')->and($tile)->toContain('Judul Komponen')->and($tile)->toContain('/news/details/7');

    $row = (string) $this->blade('<x-public.news-card variant="row" :item="$item" />', ['item' => $item]);
    expect($row)->toContain('news-row')->and($row)->not->toContain('Read More');

    $plain = (string) $this->blade('<x-public.news-card :item="$item" />', ['item' => $item]);
    expect($plain)->not->toContain('news-card__excerpt')->and($plain)->not->toContain('Read More');

    $lead = (string) $this->blade('<x-public.news-card :item="$item" :lead="true" :excerpt="true" />', ['item' => $item]);
    expect($lead)->toContain('news-card--lead')->and($lead)->toContain('Isi')->and($lead)->toContain('Read More');
});

test('index news memakai Top News dan blok kategori berwarna', function () {
    News::factory()->count(5)->create(['category' => 'Campus Buzz']);

    $this->get('/news')
        ->assertOk()
        ->assertSee('news-top-band', false)
        ->assertSee('news-tile--lead', false)
        ->assertSee('news-block--pink', false)
        ->assertSee('news-row', false)
        ->assertSee('View More');
});

test('index tanpa berita menampilkan satu pesan kosong tanpa blok', function () {
    $this->get('/news')
        ->assertOk()
        ->assertSee('No news available.')
        ->assertDontSee('news-block', false)
        ->assertDontSee('news-top-band', false);
});

test('halaman kategori kosong menampilkan pesan kosong', function () {
    $this->get('/news/category/SpinTerview')
        ->assertOk()
        ->assertSee('No news available.')
        ->assertDontSee('news-card"', false);
});

test('detail tanpa video tidak memuat embed.js', function () {
    $news = News::factory()->create(['video' => null]);

    $this->get('/news/details/'.$news->id)
        ->assertOk()
        ->assertDontSee('embed.js', false);
});

test('halaman kategori menampilkan berita kategori itu saja', function () {
    News::factory()->create(['title' => 'Milik Kategori Ini', 'category' => 'SpinTerview']);
    News::factory()->create(['title' => 'Milik Kategori Lain', 'category' => 'Daily Content']);

    $this->get('/news/category/SpinTerview')
        ->assertOk()
        ->assertSee('Milik Kategori Ini')
        ->assertDontSee('Milik Kategori Lain');
});

test('detail memuat judul, tanggal, dan baris deskripsi', function () {
    $news = News::factory()->create(['title' => 'Detail Berita Unik', 'description' => "Baris satu\nBaris <b>dua</b>"]);

    $this->get('/news/details/'.$news->id)
        ->assertOk()
        ->assertSee('Detail Berita Unik')
        ->assertSee($news->created_at->format('d-M-Y'))
        ->assertSee('Baris satu')
        ->assertSee('Baris &lt;b&gt;dua&lt;/b&gt;', false)
        ->assertDontSee('instagram-media', false);
});

test('detail menampilkan embed reel bila ada video', function () {
    $news = News::factory()->create(['video' => 'AbC_1-x']);

    $this->get('/news/details/'.$news->id)
        ->assertOk()
        ->assertSee('instagram-media', false)
        ->assertSee('https://www.instagram.com/reel/AbC_1-x/', false)
        ->assertSee('instagram.com/embed.js', false);
});

test('detail tidak menanam embed bila id reel tidak valid', function () {
    $news = News::factory()->create(['video' => 'javascript:alert(1)']);

    $this->get('/news/details/'.$news->id)
        ->assertOk()
        ->assertDontSee('instagram-media', false)
        ->assertDontSee('javascript:alert', false);
});

test('news tanpa berita tetap terbuka dengan pesan kosong', function () {
    $this->get('/news')->assertOk()->assertSee('No news available.');
});

test('detail berita yang tidak ada mengembalikan 404', function () {
    $this->get('/news/details/999999')->assertNotFound();
});

test('navigasi menandai News aktif di semua halaman news', function () {
    $news = News::factory()->create();

    foreach (['/news', '/news/category/SpinTerview', '/news/details/'.$news->id] as $path) {
        $html = $this->get($path)->assertOk()->getContent();

        expect($html)->toMatch('~spin-nav__link is-active"\s+href="[^"]*/news"\s+aria-current="page"\s*>News~');
    }
});
