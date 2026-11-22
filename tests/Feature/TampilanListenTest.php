<?php

use App\Models\Content;
use App\Models\Episode;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
        ->assertSee('class="read-more"', false)
        ->assertSee('Lihat Selengkapnya')
        ->assertSee('assets/js/episode-readmore.js', false);
});

test('listen tanpa episode tetap terbuka tanpa tombol read-more', function () {
    $this->get('/listen')->assertOk()->assertDontSee('class="read-more"', false);
});
