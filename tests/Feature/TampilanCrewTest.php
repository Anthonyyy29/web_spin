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
