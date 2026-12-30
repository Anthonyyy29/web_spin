<?php

use App\Models\Content;
use App\Models\Episode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('kolom published_at episode boleh null di database', function () {
    $episode = Episode::factory()->create(['published_at' => null]);

    expect($episode->fresh()->published_at)->toBeNull();
});

test('simpan episode dari dashboard mewajibkan tanggal upload yang valid', function () {
    $this->actingAs(User::factory()->role('admin')->create());
    $content = Content::factory()->create();

    $this->post('/dashboard/podcast/episode/save', [
        'id_content' => $content->id,
        'title' => 'Tanpa Tanggal',
        'description' => 'Deskripsi',
        'audio' => 'https://open.spotify.com/episode/ABC123',
    ])->assertSessionHas('error');

    $this->travel(2)->seconds();
    $this->post('/dashboard/podcast/episode/save', [
        'id_content' => $content->id,
        'title' => 'Tanggal Tidak Valid',
        'description' => 'Deskripsi',
        'audio' => 'https://open.spotify.com/episode/ABC123',
        'published_at' => 'bukan-tanggal',
    ])->assertSessionHas('error');

    expect(Episode::count())->toBe(0);

    $this->travel(2)->seconds();
    $this->post('/dashboard/podcast/episode/save', [
        'id_content' => $content->id,
        'title' => 'Dengan Tanggal',
        'description' => 'Deskripsi',
        'audio' => 'https://open.spotify.com/episode/ABC123',
        'published_at' => '2026-12-15',
    ])->assertSessionHas('success');

    $episode = Episode::firstOrFail();
    expect($episode->published_at?->toDateString())->toBe('2026-12-15');

    $this->travel(2)->seconds();
    $this->post('/dashboard/podcast/episode/save', [
        'id' => $episode->id,
        'id_content' => $content->id,
        'title' => 'Dengan Tanggal',
        'description' => 'Deskripsi',
        'audio' => 'https://open.spotify.com/episode/ABC123',
        'published_at' => '2026-12-20',
    ])->assertSessionHas('success');

    expect($episode->fresh()->published_at?->toDateString())->toBe('2026-12-20');
});

test('api uploadpodcast tetap boleh tanpa published_at dan menyimpan bila dikirim', function () {
    config(['services.podcast_api.token' => 'rahasia-api']);
    $content = Content::factory()->create(['title' => 'Segmen Api']);

    $this->postJson('/api/uploadpodcast', [
        'content_name' => 'Segmen Api',
        'title' => 'Api Tanpa Tanggal',
        'description' => 'Deskripsi',
        'audio' => 'https://open.spotify.com/episode/API001',
    ], ['Authorization' => 'rahasia-api'])->assertOk()->assertJson(['status' => true]);

    $this->postJson('/api/uploadpodcast', [
        'content_name' => 'Segmen Api',
        'title' => 'Api Dengan Tanggal',
        'description' => 'Deskripsi',
        'audio' => 'https://open.spotify.com/episode/API002',
        'published_at' => '2026-12-18',
    ], ['Authorization' => 'rahasia-api'])->assertOk()->assertJson(['status' => true]);

    expect(Episode::where('title', 'Api Tanpa Tanggal')->firstOrFail()->published_at)->toBeNull()
        ->and(Episode::where('title', 'Api Dengan Tanggal')->firstOrFail()->published_at?->toDateString())->toBe('2026-12-18');
});

test('halaman admin episode menampilkan input tanggal wajib, status tanggal, dan urutan stabil menurut id', function () {
    $this->actingAs(User::factory()->role('admin')->create());
    $content = Content::factory()->create();

    $lama = Episode::factory()->create([
        'id_content' => $content->id,
        'title' => 'Episode ID Lama',
        'published_at' => '2026-12-28',
    ]);
    $baru = Episode::factory()->create([
        'id_content' => $content->id,
        'title' => 'Episode ID Baru',
        'published_at' => null,
    ]);

    $this->get('/dashboard/podcast/episode/open/'.$content->id)
        ->assertOk()
        ->assertSee('name="published_at"', false)
        ->assertSee('required', false)
        ->assertSee('data-published-at="2026-12-28"', false)
        ->assertSee('data-published-at=""', false)
        ->assertSee('Belum diisi')
        ->assertSee('2026-12-28')
        ->assertSeeInOrder([$baru->audio, $lama->audio]);
});

test('last podcast dan daftar segmen diurutkan menurut published_at terbaru dengan fallback id dan menyembunyikan jadwal masa depan', function () {
    $content = Content::factory()->create(['title' => 'Segmen Utama']);

    $palingBaruDiSpotify = Episode::factory()->create([
        'id_content' => $content->id,
        'title' => 'Eps Terbaru Spotify',
        'published_at' => now()->subDay()->toDateString(),
    ]);
    $belumDiisiLama = Episode::factory()->create([
        'id_content' => $content->id,
        'title' => 'Eps Belum Diisi Lama',
        'published_at' => null,
    ]);
    $lebihLamaDiSpotify = Episode::factory()->create([
        'id_content' => $content->id,
        'title' => 'Eps Lebih Lama Spotify',
        'published_at' => now()->subDays(5)->toDateString(),
    ]);
    $belumDiisiBaru = Episode::factory()->create([
        'id_content' => $content->id,
        'title' => 'Eps Belum Diisi Baru',
        'published_at' => null,
    ]);
    $terjadwalMasaDepan = Episode::factory()->create([
        'id_content' => $content->id,
        'title' => 'Eps Jadwal Besok',
        'published_at' => now()->addDay()->toDateString(),
    ]);

    $urutanDiharapkan = [
        $palingBaruDiSpotify->title,
        $lebihLamaDiSpotify->title,
        $belumDiisiBaru->title,
        $belumDiisiLama->title,
    ];

    $this->get('/listen')
        ->assertOk()
        ->assertSeeInOrder($urutanDiharapkan)
        ->assertDontSee($terjadwalMasaDepan->title)
        ->assertSee('4 episode');

    $this->get('/listen/content/'.$content->id)
        ->assertOk()
        ->assertSeeInOrder($urutanDiharapkan)
        ->assertDontSee($terjadwalMasaDepan->title)
        ->assertSee('4 Episode');

    $this->get('/listen/search?query='.urlencode($terjadwalMasaDepan->title))
        ->assertRedirect('/listen')
        ->assertSessionHas('error', 'Podcast not found');

    $this->getJson('/api/podcastlist')
        ->assertOk()
        ->assertJsonMissing(['label' => $terjadwalMasaDepan->title]);
});
