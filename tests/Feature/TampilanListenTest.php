<?php

use App\Models\Content;
use App\Models\Episode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;

uses(RefreshDatabase::class);

test('listen memuat search bar navbar yang mengarah ke pencarian', function () {
    $this->get('/listen')
        ->assertOk()
        ->assertSee('id="searchInput"', false)
        ->assertSee('/listen/search', false);
});

test('listen menampilkan segmen sebagai kartu bertautan dan episode terbaru', function () {
    $segments = Content::factory()->count(2)->create();
    $episode = Episode::factory()->create(['id_content' => $segments[0]->id]);

    $response = $this->get('/listen')
        ->assertOk()
        ->assertSee('id="podcast-gallery-listen"', false)
        ->assertSee('last Podcast')
        ->assertSee($episode->title)
        ->assertSee($episode->audio, false);

    foreach ($segments as $segment) {
        $response->assertSee('href="/listen/content/'.$segment->id.'"', false)
            ->assertSee($segment->title);
    }
});

test('mode pencarian menampilkan hasil tanpa blok segmen', function () {
    Content::factory()->create(['title' => 'Segmen Tersembunyi']);
    $episode = Episode::factory()->create(['title' => 'Episode Cari Unik']);

    $this->get('/listen/search?query='.urlencode('Cari Unik'))
        ->assertOk()
        ->assertSee('Result Podcast')
        ->assertSee($episode->title)
        ->assertDontSee('id="podcast-gallery-listen"', false)
        ->assertDontSee('Segmen Tersembunyi')
        ->assertDontSee('last Podcast');
});

test('listen tanpa segmen dan episode tetap terbuka dengan pesan kosong', function () {
    $this->get('/listen')
        ->assertOk()
        ->assertSee('Belum ada segmen.')
        ->assertSee('Belum ada episode.');
});

test('pencarian gagal kembali ke listen dengan flash error dari layout', function () {
    Episode::factory()->create(['title' => 'Ada Episode']);

    $this->followingRedirects()
        ->get('/listen/search?query=tidakada')
        ->assertOk()
        ->assertSee('Podcast not found');
});

test('listen menandai nav listen aktif', function () {
    $html = $this->get('/listen')->assertOk()->getContent();

    expect($html)->toMatch('/<a[^>]*href="[^"]*\/listen"[^>]*aria-current="page"/');
});

test('listen meng-escape judul dan deskripsi episode', function () {
    Episode::factory()->create(['title' => 'Judul <b>x</b>', 'description' => '<script>alert(1)</script>']);

    $this->get('/listen')
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
});

test('listen merender tombol read-more dan memuat skripnya', function () {
    Episode::factory()->create();

    $this->get('/listen')
        ->assertOk()
        ->assertSee('class="read-more pill pill--maroon pill--m"', false)
        ->assertSee('Lihat Selengkapnya')
        ->assertSee('assets/js/episode-readmore.js', false);
});

test('listen tanpa episode tetap terbuka tanpa tombol read-more', function () {
    $this->get('/listen')->assertOk()->assertDontSee('class="read-more', false);
});

test('listen memakai band sky untuk segmen dan band kuning untuk episode terbaru', function () {
    Content::factory()->count(2)->create();
    Episode::factory()->create();

    $html = $this->get('/listen')->assertOk()->getContent();

    expect($html)
        ->toContain('band band--sky listen-band')
        ->toContain('band band--yellow listen-band')
        ->toContain('class="listen-segments" id="podcast-gallery-listen"')
        ->toContain('assets/css/pages/episodes.css')
        ->toContain('class="podcast-card__player"')
        ->toContain('<h4 class="podcast-card__label">Deskripsi</h4>');
});

test('mode pencarian hanya merender band kuning dengan judul Result Podcast', function () {
    Episode::factory()->create(['title' => 'Episode Cari Band']);

    $html = $this->get('/listen/search?query=Cari+Band')->assertOk()->getContent();

    expect($html)
        ->toContain('band band--yellow listen-band')
        ->not->toContain('band--sky listen-band');
});

test('komponen kartu episode merender judul, pemutar, label, deskripsi, dan tombol', function () {
    $html = Blade::render('<x-public.episode-card :episode="$episode" />', [
        'episode' => ['title' => 'Judul <i>x</i>', 'audio' => 'https://example.test/a', 'description' => 'Isi deskripsi'],
    ]);

    expect($html)
        ->toContain('class="podcast-card"')
        ->toContain('Judul &lt;i&gt;x&lt;/i&gt;')
        ->toContain('src="https://example.test/a"')
        ->toContain('Isi deskripsi')
        ->toContain('class="read-more pill pill--maroon pill--m" hidden');
});
