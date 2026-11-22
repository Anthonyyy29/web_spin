<?php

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

test('pesan kilat berkutip tetap utuh di skrip', function () {
    $this->withSession(['error' => 'kata "kutip" dan \\ garis'])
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
