<?php

use App\Models\Content;
use App\Models\Crew;
use App\Models\Episode;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('kartu podcast menampilkan jumlah episode terbaru', function () {
    $content = Content::factory()->create();
    Episode::factory()->count(3)->create(['id_content' => $content->id]);

    $this->get('/home')
        ->assertOk()
        ->assertSee('Episode terbaru', false)
        ->assertSee('3 episode', false);
});

test('kartu podcast tanpa episode tetap menampilkan sub judul nol', function () {
    Content::factory()->count(4)->create();

    $this->get('/home')
        ->assertOk()
        ->assertSee('0 episode', false);
});

test('listen menampilkan jumlah episode pada kartu segmen', function () {
    $content = Content::factory()->create();
    Episode::factory()->count(2)->create(['id_content' => $content->id]);

    $this->get('/listen')
        ->assertOk()
        ->assertSee('2 episode', false);
});

test('home menampilkan crew terurut jabatan dalam carousel', function () {
    $roles = array_keys(Crew::ROLES);
    $names = [];
    foreach (array_reverse(array_slice($roles, 0, 6)) as $index => $role) {
        Crew::factory()->create(['name' => 'Anggota Nomor '.$index, 'role' => $role]);
    }
    $names = Crew::sortedByRole(10)->pluck('name')->all();

    $this->get('/home')
        ->assertOk()
        ->assertSeeInOrder($names)
        ->assertSee('id="crew-slider"', false)
        ->assertSee('aria-label="Sebelumnya"', false)
        ->assertSee('aria-label="Berikutnya"', false)
        ->assertSee('crew-carousel.js', false);
});

test('home menampilkan 4 podcast dengan tautan segmen', function () {
    $contents = Content::factory()->count(4)->create();

    $response = $this->get('/home')->assertOk();

    foreach ($contents as $content) {
        $response->assertSee('/listen/content/'.$content->id, false);
    }
});

test('home tidak memuat pemutar radio', function () {
    $this->get('/home')
        ->assertOk()
        ->assertDontSee('id="playButton"', false)
        ->assertDontSee('radio-player.js', false);
});

test('home tanpa data tetap terbuka', function () {
    $this->get('/home')
        ->assertOk()
        ->assertSee('Belum ada podcast.')
        ->assertSee('Belum ada crew.');
});

test('home merender ikon instagram dan linkedin hanya bila tautan ada', function () {
    Crew::factory()->create([
        'name' => 'Punya Dua Tautan',
        'instagram_link' => 'https://instagram.com/dua',
        'linkedin_link' => 'https://linkedin.com/in/dua',
    ]);
    Crew::factory()->create([
        'name' => 'Tanpa Tautan',
        'instagram_link' => null,
        'linkedin_link' => null,
    ]);

    $this->get('/home')
        ->assertOk()
        ->assertSee('aria-label="Instagram Punya Dua Tautan"', false)
        ->assertSee('aria-label="LinkedIn Punya Dua Tautan"', false)
        ->assertDontSee('aria-label="Instagram Tanpa Tautan"', false)
        ->assertDontSee('aria-label="LinkedIn Tanpa Tautan"', false)
        ->assertSee('data-crew-controls', false)
        ->assertSee('crew-card__foot', false);
});

test('kartu crew tanpa foto memakai siluet dan tidak merender gambar', function () {
    Crew::factory()->create(['name' => 'Tanpa Foto', 'image' => '']);

    $this->get('/home')
        ->assertOk()
        ->assertSee('crew-card__sil', false)
        ->assertDontSee('class="crew-card__photo"', false);
});

test('kartu crew dengan foto merender gambar asli dengan siluet sebagai cadangan', function () {
    Crew::factory()->create(['name' => 'Dengan Foto', 'image' => 'foto-uji.jpg']);

    $this->get('/home')
        ->assertOk()
        ->assertSee('/assets/uploads/foto-uji.jpg', false)
        ->assertSee('crew-card__sil', false);
});

test('home menaruh tombol lihat semua di kepala seksi podcast dan crew', function () {
    Content::factory()->create();
    Crew::factory()->create();

    $this->get('/home')
        ->assertOk()
        ->assertSee('home-section__head', false)
        ->assertSee('home-section__more', false)
        ->assertSee(route('listen'), false)
        ->assertSee(route('crew'), false);
});

test('kartu program memuat jumlah episode bila tersedia dan nomor di dalam kartu', function () {
    $html = view('components.public.program-card', [
        'title' => 'Judul Uji',
        'number' => 3,
        'episodeCount' => 12,
        'href' => '/listen/content/1',
    ])->render();

    expect($html)
        ->toContain('Episode terbaru')
        ->toContain('12 episode')
        ->toContain('12 eps')
        ->toContain('program-card__num');
});
