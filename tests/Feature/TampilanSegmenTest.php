<?php

use App\Models\Content;
use App\Models\Episode;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('segmen menampilkan judul, cover, episode, dan pemutar audio', function () {
    $content = Content::factory()->create(['title' => 'Segmen Uji Unik']);
    $episode = Episode::factory()->create([
        'id_content' => $content->id,
        'description' => 'Deskripsi episode uji',
    ]);

    $this->get('/listen/content/'.$content->id)
        ->assertOk()
        ->assertSee('Segmen Uji Unik')
        ->assertSee('/assets/uploads/'.$content->image, false)
        ->assertSee('Deskripsi episode uji')
        ->assertSee('<iframe', false)
        ->assertSee('src="'.$episode->audio.'"', false);
});

test('segmen memuat crumb ke listen dan item terakhir tanpa tautan', function () {
    $content = Content::factory()->create(['title' => 'Segmen Crumb']);

    $html = $this->get('/listen/content/'.$content->id)->assertOk()->getContent();

    expect($html)
        ->toMatch('/<a href="[^"]*\/listen">Listen<\/a>/')
        ->toMatch('/<li aria-current="page">Segmen Crumb<\/li>/');
});

test('segmen merender tombol read-more dan memuat skripnya', function () {
    $content = Content::factory()->create();
    Episode::factory()->create(['id_content' => $content->id]);

    $this->get('/listen/content/'.$content->id)
        ->assertOk()
        ->assertSee('class="read-more pill pill--maroon pill--m"', false)
        ->assertSee('Lihat Selengkapnya')
        ->assertSee('assets/js/episode-readmore.js', false);
});

test('segmen tanpa episode tetap terbuka dengan pesan kosong', function () {
    $content = Content::factory()->create();

    $this->get('/listen/content/'.$content->id)
        ->assertOk()
        ->assertSee('Belum ada episode di segmen ini.')
        ->assertSee('Episode baru akan tampil di sini setelah diunggah.')
        ->assertDontSee('class="read-more', false);
});

test('segmen hanya menampilkan episode miliknya dan meng-escape deskripsi', function () {
    $content = Content::factory()->create();
    Episode::factory()->create(['id_content' => $content->id, 'description' => '<script>alert(1)</script>']);
    Episode::factory()->create(['description' => 'Milik segmen lain']);

    $this->get('/listen/content/'.$content->id)
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('Milik segmen lain');
});

test('segmen yang tidak ada mengembalikan 404', function () {
    $this->get('/listen/content/999999')->assertNotFound();
});

test('segmen memakai hero polaroid sky, pil jumlah episode, dan band kuning untuk episode', function () {
    $content = Content::factory()->create(['title' => 'Segmen Hero', 'description' => 'Deskripsi segmen hero']);
    Episode::factory()->count(2)->create(['id_content' => $content->id]);

    $html = $this->get('/listen/content/'.$content->id)->assertOk()->getContent();

    expect($html)
        ->toContain('band band--sky segment-hero')
        ->toContain('segment-polaroid__tape')
        ->toContain('segment-polaroid__caption')
        ->toContain('2 Episode')
        ->toContain('Deskripsi segmen hero')
        ->toContain('band band--yellow segment-episodes')
        ->toContain('<h4 class="podcast-card__label">Deskripsi</h4>')
        ->toContain('assets/css/pages/episodes.css')
        ->not->toContain('pages/listen.css');
});

test('segmen tanpa deskripsi tidak merender paragraf deskripsi hero', function () {
    $content = Content::factory()->create(['description' => '']);

    $this->get('/listen/content/'.$content->id)
        ->assertOk()
        ->assertDontSee('segment-hero__desc', false);
});
