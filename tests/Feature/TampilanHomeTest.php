<?php

use App\Models\Content;
use App\Models\Crew;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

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
