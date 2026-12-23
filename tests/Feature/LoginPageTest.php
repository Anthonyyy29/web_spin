<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('tamu melihat form login', function () {
    $this->get('/login')->assertOk()
        ->assertSee('action="'.url('/login/checklogin').'"', false)
        ->assertSee('name="username"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="_token"', false)
        ->assertSee('assets/css/spin.css', false);
});

test('halaman login mandiri: tanpa navbar dan footer, dengan judul dan subteks Figma', function () {
    // Keputusan Figma 36:240: login berdiri sendiri (menggantikan asersi lama navbar tanpa aria-current).
    $this->get('/login')->assertOk()
        ->assertDontSee('<nav', false)
        ->assertDontSee('spin-nav', false)
        ->assertDontSee('<footer', false)
        ->assertSee('assets/css/pages/login.css', false)
        ->assertSee('Masuk untuk mengelola Spin The Radio FM')
        ->assertSee('<h1 id="login-title" class="login-card__title">Login</h1>', false)
        ->assertSee('href="'.url('/').'"', false);
});

test('halaman login memuat tombol submit dan tautan Return Home', function () {
    $this->get('/login')->assertOk()
        ->assertSee('type="submit"', false)
        ->assertSee('Return Home');
});

test('pesan kilat tampil dan di-escape', function () {
    $this->withSession(['error' => 'login gagal'])->get('/login')->assertSee('login gagal');
    $this->withSession(['error' => '<script>x</script>'])->get('/login')
        ->assertDontSee('<script>x</script>', false);
});

test('yang sudah login dialihkan ke dashboard', function () {
    $this->actingAs(User::factory()->create())->get('/login')
        ->assertRedirect('/dashboard')->assertSessionHas('success', 'login berhasil');
});

test('pesan kilat berkutip tetap utuh di skrip', function () {
    $this->withSession(['error' => 'kata "kutip" dan \\ garis'])->get('/login')
        ->assertOk()
        ->assertSee(json_encode('kata "kutip" dan \\ garis', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), false);
});
