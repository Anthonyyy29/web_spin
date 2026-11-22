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

test('halaman kategori menandai pil aktif saja', function () {
    $response = $this->get('/news/category/Campus%20Buzz')->assertOk();

    expect(substr_count($response->getContent(), 'aria-current="page"'))->toBe(3);
    $response->assertSeeInOrder(['href="'.url('/news/category/Campus%20Buzz').'"', 'aria-current="page"'], false);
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
