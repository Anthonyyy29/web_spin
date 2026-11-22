<?php

use App\Models\Sponsor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('about menampilkan kabinet sonavara beserta visi dan misi', function () {
    $this->get('/aboutus')
        ->assertOk()
        ->assertSee('Kabinet Sonavara')
        ->assertSee('Sona" berasal dari kata sonus bahasa Latin', false)
        ->assertSee('Visi')
        ->assertSee('Menjadikan Spin The Radio FM sebagai media kampus yang inovatif')
        ->assertSee('Misi')
        ->assertSee('Menghadirkan program siaran dan konten digital')
        ->assertSee('Menjunjung tinggi etika, integritas, disiplin');
});

test('about menampilkan sponsor dari assets uploads', function () {
    $sponsors = Sponsor::factory()->count(2)->sequence(
        ['image' => 'logo-satu.png'],
        ['image' => 'logo-dua.png'],
    )->create();

    $response = $this->get('/aboutus')->assertOk();

    foreach ($sponsors as $sponsor) {
        $response->assertSee('src="/assets/uploads/'.$sponsor->image.'"', false);
    }
    $response->assertSee('logo_active', false)->assertSee('sponsors.js', false);
});

test('about tanpa sponsor tetap terbuka', function () {
    $this->get('/aboutus')->assertOk()->assertDontSee('logo_active', false);
});

test('about memuat peta google yang responsif dan berjudul', function () {
    $this->get('/aboutus')
        ->assertOk()
        ->assertSee('https://www.google.com/maps/embed?pb=', false)
        ->assertSee('title="Peta lokasi', false)
        ->assertSee('loading="lazy"', false);
});

test('about memiliki form kontak dengan action token dan keempat field', function () {
    $html = $this->get('/aboutus')->assertOk()->getContent();

    expect($html)
        ->toContain('action="/aboutus/sendmail"')
        ->toContain('name="_token"')
        ->toMatch('/<input[^>]*type="text"[^>]*id="name"[^>]*name="name"/')
        ->toMatch('/<input[^>]*type="email"[^>]*id="email"[^>]*name="email"/')
        ->toMatch('/<input[^>]*type="text"[^>]*id="subject"[^>]*name="subject"/')
        ->toMatch('/<textarea[^>]*name="message"[^>]*>/')
        ->toContain('for="name"')
        ->toContain('for="message"');
});

test('kirim pesan valid mengalihkan dengan flash sukses', function () {
    Mail::fake();

    $this->post('/aboutus/sendmail', [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'subject' => 'Tanya Program',
        'message' => 'Halo, saya ingin bertanya.',
    ])
        ->assertRedirect('/aboutus')
        ->assertSessionHas('success', 'Your message has been sent successfully!');
});

test('kirim pesan tidak valid memberi error validasi untuk keempat field', function () {
    $this->from('/aboutus')->post('/aboutus/sendmail', ['name' => 'ab', 'email' => 'x', 'subject' => 'ab', 'message' => 'abc'])
        ->assertRedirect('/aboutus')
        ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
});

test('error validasi tampil di halaman dan terhubung ke field', function () {
    $this->from('/aboutus')->post('/aboutus/sendmail', ['name' => 'ab', 'email' => 'x', 'subject' => 'ab', 'message' => 'abc'])
        ->assertRedirect('/aboutus');

    $this->get('/aboutus')
        ->assertOk()
        ->assertSee('The name field must be at least 3 characters.')
        ->assertSee('The email field must be a valid email address.')
        ->assertSee('The subject field must be at least 3 characters.')
        ->assertSee('The message field must be at least 5 characters.')
        ->assertSee('role="alert"', false)
        ->assertSee('aria-describedby="name-error"', false)
        ->assertSee('aria-describedby="message-error"', false);
});

test('about mengembalikan isian lama setelah validasi gagal', function () {
    $this->from('/aboutus')->post('/aboutus/sendmail', [
        'name' => 'Budi Santoso',
        'email' => 'bukan-email',
        'subject' => 'Tanya Program',
        'message' => 'Pesan yang cukup panjang.',
    ])->assertSessionHasErrors(['email']);

    $this->get('/aboutus')
        ->assertOk()
        ->assertSee('value="Budi Santoso"', false)
        ->assertSee('value="bukan-email"', false)
        ->assertSee('Pesan yang cukup panjang.');
});

test('about menandai nav about aktif', function () {
    $html = $this->get('/aboutus')->assertOk()->getContent();

    expect($html)->toMatch('/<a[^>]*href="[^"]*\/aboutus"[^>]*aria-current="page"/');
});

test('about memakai kartu tunggal dengan pil visi pink, pil misi sky, dan misi sebagai daftar bernomor', function () {
    $html = $this->get('/aboutus')->assertOk()->getContent();

    expect($html)
        ->toContain('class="about-card"')
        ->toContain('about-card__cover')
        ->toMatch('/<h3 class="pill pill--pink about-tag[^"]*">Visi<\/h3>/')
        ->toMatch('/<h3 class="pill pill--sky about-tag[^"]*">Misi<\/h3>/')
        ->toContain('band--sky')
        ->toContain('band--pink')
        ->toMatch('/<ol class="about-card__list">(?:\s*<li>[^<]+<\/li>){5}\s*<\/ol>/')
        ->not->toMatch('/<li>\d\. /');
});

test('about tidak lagi meratakan teks justify', function () {
    expect(file_get_contents(public_path('assets/css/pages/about.css')))->not->toContain('justify');
});

test('logo sponsor bersifat dekoratif dan berada dalam kartu pada pita lavender', function () {
    Sponsor::factory()->create(['image' => 'logo-satu.png']);

    $html = $this->get('/aboutus')->assertOk()->getContent();

    expect($html)
        ->toContain('band--lav')
        ->toContain('about-partners__item')
        ->toContain('alt=""')
        ->toContain('Logo bergulir otomatis ke kiri')
        ->not->toContain('alt="Logo sponsor"');
});
