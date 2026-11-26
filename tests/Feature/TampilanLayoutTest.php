<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('layout memuat spin.css, Font Awesome 6 saja, dan judul', function () {
    $this->blade('<x-layouts.public title="Uji">isi</x-layouts.public>')
        ->assertSee('assets/css/spin.css', false)
        ->assertSee('assets/js/searchpodcast.js', false)
        ->assertSee('font-awesome/6.7.2', false)
        ->assertDontSee('font-awesome/4.7.0', false)
        ->assertSee('<title>Uji</title>', false);
});

test('navbar memuat tautan utama dan search bar tanpa Login', function () {
    $view = $this->blade('<x-layouts.public title="Uji">isi</x-layouts.public>');

    foreach (['home', 'listen', 'news', 'crew', 'aboutus'] as $name) {
        $view->assertSee('href="'.route($name).'"', false);
    }
    $view->assertSee('id="searchInput"', false)
        ->assertSee('action="'.url('/listen/search').'"', false)
        ->assertSee('id="suggestionBox"', false);

    preg_match('/<nav.*?<\/nav>/s', (string) $view, $nav);
    expect($nav[0] ?? '')->not->toBe('')->not->toContain(route('login'));
});

test('footer memuat identitas dan kontak', function () {
    $this->blade('<x-layouts.public title="Uji">isi</x-layouts.public>')
        ->assertSee('Spin The Radio FM Universitas Esa Unggul Kampus Bekasi')
        ->assertSee('publicrelations.strfm@gmail.com');
});

test('stiker punya dua lapisan teks dan lapisan belakang tidak dibacakan', function () {
    $view = $this->blade('<x-public.sticker size="xl">SPIN THE RADIO</x-public.sticker>');

    $view->assertSee('sticker--xl', false)
        ->assertSee('sticker__back', false)
        ->assertSee('sticker__front', false)
        ->assertSee('aria-hidden="true"', false);

    expect(substr_count((string) $view, 'SPIN THE RADIO'))->toBe(2);
});

test('pil punya tier ukuran', function () {
    $this->blade('<x-public.pill size="l">Masuk</x-public.pill>')
        ->assertSee('pill--l', false);

    $this->blade('<x-public.pill>Batal</x-public.pill>')
        ->assertSee('pill--m', false);
});

test('footer memakai kontainer seragam dan logo tidak diperbesar', function () {
    $view = $this->blade('<x-layouts.public title="Uji">isi</x-layouts.public>');

    $view->assertSee('spin-footer', false)
        ->assertSee('spin-container', false)
        ->assertSee('navbar-brand', false);
});

test('pesan kilat berkutip tetap utuh di skrip', function () {    $this->withSession(['error' => 'kata "kutip" dan \\ garis'])
        ->blade('<x-layouts.public title="Uji">isi</x-layouts.public>')
        ->assertSee(json_encode('kata "kutip" dan \\ garis', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), false);
});

test('pesan kilat di-escape dan HTML tidak dieksekusi', function () {
    $this->withSession(['error' => '<script>x</script>'])
        ->blade('<x-layouts.public title="Uji">isi</x-layouts.public>')
        ->assertDontSee('<script>x</script>', false);
});

test('komponen publik merender kelas dan tautan yang benar', function () {
    $this->blade('<x-public.pill href="/a" tone="pink">Satu</x-public.pill><x-public.pill>Dua</x-public.pill>')
        ->assertSee('<a href="/a"', false)->assertSee('pill pill--pink', false)
        ->assertSee('<button type="button"', false);

    $this->blade('<x-public.sticker tag="h2" size="md" tone="sky">Judul</x-public.sticker>')
        ->assertSee('<h2', false)->assertSee('sticker sticker--md sticker--sky', false);

    $this->blade('<x-public.page-header title="Listen" :crumbs="[[\'Home\', \'/home\'], [\'Listen\', null]]" />')
        ->assertSee('aria-current="page"', false)->assertSee('href="/home"', false);

    $this->blade('<x-public.program-card :number="1" title="T" subtitle="S" href="/x" tag="PODCAST" tone="pink" />')
        ->assertSee('program-card', false)->assertSee('PODCAST');

    $this->blade('<x-public.film-strip>jalan</x-public.film-strip>')->assertSee('film-strip', false);
});

test('page-header memakai stiker tone sky dan crumb terakhir tanpa tautan', function () {
    $html = (string) $this->blade('<x-public.page-header title="Our Crew" :crumbs="[[\'Home\', \'/home\'], [\'Crew\', null]]" />');

    expect($html)
        ->toContain('sticker--sky')
        ->toMatch('/<li><a href="\/home">Home<\/a><\/li>/')
        ->toMatch('/<li aria-current="page">Crew<\/li>/');
});

test('crew, listen, dan about memuat breadcrumb Home di header', function (string $path, string $label) {
    $html = $this->get($path)->assertOk()->getContent();

    expect($html)
        ->toMatch('/<li><a href="[^"]*\/home">Home<\/a><\/li>/')
        ->toContain('<li aria-current="page">'.$label.'</li>');
})->with([
    ['/crew', 'Crew'],
    ['/listen', 'Listen'],
    ['/aboutus', 'About Us'],
]);

test('navbar HP punya tombol cari dan hamburger yang mengendalikan menu yang sama', function () {
    $html = (string) $this->blade('<x-layouts.public title="Uji">isi</x-layouts.public>');

    expect(substr_count($html, 'aria-controls="navbarNav"'))->toBe(2)
        ->and(substr_count($html, 'id="navbarNav"'))->toBe(1)
        ->and($html)->toContain('id="navSearchToggle"')
        ->toContain('placeholder="Cari podcast"')
        ->toContain('spin-nav__scrim');
});

test('footer satu kolom di HP dan logo berupa potongan persegi panjang', function () {
    $html = (string) $this->blade('<x-public.footer />');

    expect($html)->toContain('logo-crop spin-footer__logo')
        ->toContain('col-lg-2 col-sm-4 col-12')
        ->toContain('col-lg-3 col-sm-8 col-12');
});

test('layout standalone menghilangkan navbar dan footer, bawaan tetap memuatnya', function () {
    $default = (string) $this->blade('<x-layouts.public title="Uji">isi</x-layouts.public>');
    expect($default)->toContain('<nav')->toContain('<footer')->toContain('searchpodcast.js');

    $this->blade('<x-layouts.public title="Uji" :standalone="true">isi</x-layouts.public>')
        ->assertSee('assets/css/spin.css', false)
        ->assertSee('sweetalert2', false)
        ->assertSee('isi')
        ->assertDontSee('<nav', false)
        ->assertDontSee('<footer', false);

    $this->withSession(['error' => 'login gagal'])
        ->blade('<x-layouts.public title="Uji" :standalone="true">isi</x-layouts.public>')
        ->assertSee('login gagal');
});
