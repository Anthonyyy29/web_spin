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
        ->assertSee('class="read-more"', false)
        ->assertSee('Lihat Selengkapnya')
        ->assertSee('assets/js/episode-readmore.js', false);
});

test('segmen tanpa episode tetap terbuka dengan pesan kosong', function () {
    $content = Content::factory()->create();

    $this->get('/listen/content/'.$content->id)
        ->assertOk()
        ->assertSee('Belum ada episode.')
        ->assertDontSee('class="read-more"', false);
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
