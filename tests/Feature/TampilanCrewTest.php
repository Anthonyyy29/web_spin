<?php

use App\Models\Crew;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('crew menampilkan semua anggota dengan nama dan jabatan', function () {
    $roles = array_keys(Crew::ROLES);
    $anggota = collect([0, 1, 2])->map(fn (int $i) => Crew::factory()->create([
        'name' => 'Anggota Crew '.$i,
        'role' => $roles[$i],
    ]));

    $response = $this->get('/crew')->assertOk()->assertSee('Our Crew');

    foreach ($anggota as $item) {
        $response->assertSee($item->name)->assertSee($item->role);
    }
});

test('crew memakai tautan instagram dan linkedin dari data', function () {
    Crew::factory()->create([
        'instagram_link' => 'https://instagram.com/uji-crew',
        'linkedin_link' => 'https://linkedin.com/in/uji-crew',
    ]);

    $this->get('/crew')
        ->assertOk()
        ->assertSee('href="https://instagram.com/uji-crew"', false)
        ->assertSee('href="https://linkedin.com/in/uji-crew"', false);
});

test('crew tidak menampilkan tautan sosial yang kosong', function () {
    Crew::factory()->create(['instagram_link' => null, 'linkedin_link' => '']);

    $this->get('/crew')
        ->assertOk()
        ->assertDontSee('fa-instagram', false)
        ->assertDontSee('fa-linkedin-in', false);
});

test('crew tanpa data tetap terbuka dengan pesan kosong', function () {
    $this->get('/crew')->assertOk()->assertSee('Belum ada crew.');
});

test('crew menandai nav crew aktif', function () {
    $html = $this->get('/crew')->assertOk()->getContent();

    expect($html)->toMatch('/<a[^>]*href="[^"]*\/crew"[^>]*aria-current="page"/');
});

test('crew tanpa foto memakai gradien dan siluet tanpa merender gambar', function () {
    Crew::factory()->create(['name' => 'Tanpa Foto', 'image' => '']);

    $this->get('/crew')
        ->assertOk()
        ->assertSee('crew-card__sil', false)
        ->assertDontSee('class="crew-card__photo"', false);
});

test('crew dengan foto merender foto asli dengan siluet sebagai cadangan', function () {
    Crew::factory()->create(['name' => 'Dengan Foto', 'image' => 'foto-uji.jpg']);

    $this->get('/crew')
        ->assertOk()
        ->assertSee('src="/assets/uploads/foto-uji.jpg"', false)
        ->assertSee('onerror="this.remove()"', false)
        ->assertSee('crew-card__sil', false);
});

test('crew memakai grid dan komponen kartu yang sama dengan home', function () {
    Crew::factory()->count(5)->create();

    $html = $this->get('/crew')->assertOk()->getContent();

    expect($html)->toContain('crew-page__grid');
    expect(substr_count($html, '<article class="crew-card"'))->toBe(5);
    foreach (['yellow', 'green', 'sky', 'orange', 'yellow'] as $i => $tone) {
        expect($html)->toContain('crew-card__role--'.$tone);
    }
});

test('crew tanpa tautan sosial tetap merender bar nama yang sama', function () {
    Crew::factory()->create(['name' => str_repeat('Panjang ', 12), 'instagram_link' => null, 'linkedin_link' => null]);

    $this->get('/crew')
        ->assertOk()
        ->assertSee('crew-card__foot', false)
        ->assertSee('crew-card__links', false);
});
