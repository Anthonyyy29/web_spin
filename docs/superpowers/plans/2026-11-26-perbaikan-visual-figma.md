# Perbaikan Visual Terhadap Figma Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Menyamakan tampilan situs publik Spin The Radio FM dengan desain Figma yang sudah disetujui — ukuran stiker, tier pil, gutter halaman, kartu program, kartu episode, footer, hero HP, berita, about, login, dan segmen — tanpa mengubah route, controller (kecuali satu tambahan `withCount`), atau data.

**Architecture:** Perbaikan terkonsentrasi di dua tempat. Pertama `public/assets/css/spin.css` (token, `.sticker`, `.pill`, `.program-card`, navbar, footer, `.spin-container`) yang dipakai semua halaman. Kedua CSS per halaman di `public/assets/css/pages/`. Markup Blade hanya disentuh bila memang perlu kelas/atribut baru (stiker dua lapis, tier pil, `data-` untuk pengukuran). Satu-satunya perubahan PHP non-tampilan adalah `HomeController` dan `ListenController` untuk mengirim jumlah episode.

**Tech Stack:** Laravel 13, PHP 8.5, Blade, Bootstrap 5.3.3 (CDN) untuk grid/collapse, CSS statis di `public/assets/css`, Pest 5.

**Spec:** Tidak ada dokumen spec terpisah. Sumber kebenaran adalah audit 2026-11-26 di percakapan, yang setiap angkanya diambil dari node Figma (`fileKey` = `vjbfFtKJvevNzEWTKRIKNR`) dan `getComputedStyle` di `http://localhost`. Tabel **Nilai acuan** di bawah adalah ringkasan audit itu.

## Nilai acuan (dari Figma, 1 frame = 1 CSS px)

| Komponen | Node | Desktop | Mobile |
|---|---|---|---|
| Stiker XL (hero) | `26:346` | fs 104, belakang stroke 24, depan stroke 6, shadow 3/4 | fs 38, stroke 9 / 3 |
| Stiker L | `26:678` | fs 60, stroke 14 / 4 | — |
| Stiker M | `19:65` | fs 38, stroke 9 / 3 | — |
| Stiker S | `31:3428` | fs 38, stroke 9 / 3 | — |
| Pil L | `18:5`, `31:3498` | h 55, pad 14/34, border 3, radius 999, shadow 0/5 | — |
| Pil M | `31:5055`, `17:6` | h 45, pad 9/22 | — |
| Pil kategori news | `31:4455` | h 47 | h 47 |
| Gutter | semua section | 64px kiri/kanan, konten 1312 | 16px, konten 358 |
| Navbar | `18:66` | h 97, pad 18/64, search 300×55 | h 81, pad 14/16, aksi 98×44 |
| Page header | `19:65` | h 267 | h 182 |
| Footer | `19:94` / `19:120` | pad 56/64/32/64, logo 140×95 r8, judul 18 ExtraBold, link 14 Medium, copyright 13 | pad 36/16/28/16, 1 kolom |
| Kartu program | `17:5` | 309×330, pad 3, strip 44, gambar 237×250, judul 14 ExtraBold, sub 12 Medium, nomor 42 (teks 18) | 173×291 (`31:147`) |
| Kartu crew | `17:96` | 309×397, pad 3, name bar 45 pad 12/14 | 173×291 (`34:2087`) |
| Kartu episode | `31:2311` | 644×316, pad 24, gap 16, player 590×70 r40, label 18 ExtraBold, desc 16 Medium, pil 242×45 | — |
| Hero home | `26:169` / `27:455` | 1440×680, pad 150/64/60, art 500×470, lead 18 | 390×777, pad 96/16/48, art 358×300, tagline 22, lead 15 |
| News daftar | `31:4419` / `31:4610` | lead 640×460 + 4 tile 316×222 gap 16, caption 81 pad 16/20 judul 14/12 | lead 358×260 + 2×2 tile 173×202 |
| News detail | `31:1825` | section pad 48/64/72/64, gambar 632×474 (4:3), gap 48 | — |
| About | `31:3423` / `31:3464` | kartu 1312×835, cover 440×829, body pad 40/44/40 gap 20; form pad 36/40 | — |
| Login | `36:242` / `36:267` | kartu 440×639, r16, pad 40, gap 20, logo 220×150 r12, input h85, pil 356×55 | kartu 358×623, pad 32/24/32 |
| Segmen | `31:5044` / `31:5042` | polaroid 566×516 pad 20/20/28, shadow 6, caption 34; section pad 72/64 | section pad 40/16 |

## Global Constraints

- **Jangan mengubah** route, nama rute, model, migrasi, seeder, atau struktur data. Satu-satunya perubahan PHP non-tampilan: `withCount('episodes')` di `HomeController` dan pengiriman `episodeCount` di `ListenController` (Task 2).
- **Tanpa dependensi baru.** Tanpa npm/Vite. Semua gaya di `public/assets/css`.
- **Hanya token warna yang sudah ada** di `:root` (`--maroon --yellow --sky --green --pink --orange --orange-deep --lav --ink --cream`). Jangan menambah hex baru. Bila perlu warna stroke stiker, pakai `--orange-deep` (`#C85000`, selisihnya dengan `#c94f00` di Figma tidak terlihat).
- **Satu sumber ukuran.** Ukuran bersama hanya di `spin.css`. CSS halaman tidak boleh menimpa `.sticker`, `.pill`, atau `.spin-container` kecuali untuk pengecualian yang disebut di task.
- **Teks antarmuka tidak berubah.** Tidak menerjemahkan, tidak mengganti copy, tidak menghapus elemen. Kelas dan atribut baru boleh ditambah.
- **Aksesibilitas:** setiap lapisan teks dekoratif diberi `aria-hidden="true"`; target sentuh minimal 44px; kontras teks isi tetap seperti sekarang.
- **Tidak boleh ada scroll horizontal** di 390px: `document.documentElement.scrollWidth === window.innerWidth`. Jangan menyelesaikan luapan dengan `overflow-x: hidden` di `body` (itu menutupi bug, bukan memperbaikinya) — kecuali sudah ada dan bukan bagian dari task.
- **Jangan hapus tes.** Bila assertion lama gagal karena kelas/atribut baru, longgarkan assertion-nya.
- Jalankan `vendor/bin/pint --dirty --format agent` sebelum commit.
- Commit atas nama user, **tanpa** `Co-Authored-By` dan tanpa sebutan AI. Gaya pesan repo: `fix: ...` / `refactor: ...`. Jangan commit `docs/superpowers`.
- Kerjakan di branch baru dari `UI-updated-ezra`: `git switch -c perbaikan-visual-figma`.

## Risiko dan keputusan terbuka

Hal yang sengaja tidak dikunci di plan ini, beserta cara memutuskan saat eksekusi.

1. **Stiker dua lapis vs satu lapis.** Plan memilih dua lapis (paling dekat ke Figma). Risikonya: dua kali render teks, dan `-webkit-text-stroke` bisa memotong di atas/bawah. Bila hasilnya terlihat lebih buruk dari sekarang, mundur ke satu lapis dengan stroke tipis dan catat sebagai penyimpangan yang disengaja, jangan diam-diam.
2. **`.spin-container` vs `.container` Bootstrap.** Mengganti kontainer menyentuh grid Bootstrap di footer dan navbar. Bila ada halaman yang posisinya bergeser tak terduga, batasi `.spin-container` hanya pada elemen yang memang perlu (jangan mengganti semua `.container` sekaligus).
3. **Bootstrap `col-*` di footer.** Figma memakai kolom 430/150/240/300 gap 64. Grid Bootstrap tidak bisa persis; plan hanya menyamakan padding, logo, dan tipografi. Kolom dibiarkan memakai `col-lg-*`. Penyimpangan lebar kolom dicatat, tidak dipaksa.
4. **Tinggi hero 777 di HP.** Nilainya berasal dari padding + gap + isi. Plan menyesuaikan padding dan ukuran isi, bukan `height: 777px`. Bila hasilnya 760–790, itu diterima; catat angka akhirnya.
5. **Warna stroke.** `--orange-deep` `#C85000` vs Figma `#c94f00`. Selisih tidak terlihat; tidak menambah token baru.
6. **Pemutar audio.** Figma memakai placeholder pemutar (tombol play + waveform + 12:34). Situs memakai iframe Spotify. Ini **bukan** bug dan tidak diperbaiki di plan ini; hanya ukuran bingkainya yang disamakan.

## Review Focus

Hal yang paling mudah rusak dan tidak terlihat dari tabel nilai; tiap baris punya langkah verifikasinya.

1. **Stiker dua lapis** (Task 1) — lapisan belakang tidak boleh ikut terbaca pembaca layar, tidak boleh menambah tinggi baris, dan tidak boleh memotong descender pada 390px.
2. **Tier pil** (Task 1) — pil yang sudah `width: 100%` di HP tidak boleh berubah jadi lebih tinggi dari 55px atau meluap; `about-tag` yang memakai `.pill` tetap rapat (bukan 55px).
3. **Data kosong** (Task 2) — `Content` tanpa episode harus tetap menampilkan "Episode terbaru · 0 episode" tanpa error, dan kartu tidak melebar karena teks sub.
4. **Footer** (Task 4) — logo tidak lagi terpotong `scale(1.3)`; pada 390px empat kolom harus bertumpuk satu kolom dan tidak ada luapan.
5. **Hero HP** (Task 6) — mengecilkan tinggi hero tidak boleh memotong CTA atau art; `scrollWidth` tetap 390.
6. **News detail** (Task 7) — gambar Reel (iframe Instagram) tidak boleh dipaksa `aspect-ratio: 4/3`; hanya `<img>`.

---

## Urutan dan paralelisme

Task 1 (fondasi) **wajib selesai dulu**: Task 2–10 memakai `.sticker`, `.pill`, dan `.spin-container` yang ia tetapkan.

Setelah Task 1: Task 2 (data + kartu program) harus lebih dulu dari Task 3 (karena kartu program juga muncul di Listen). Task 4–10 tidak berbagi berkas (footer, navbar, home.css, news.css, about.css, login.css, segment.css) sehingga boleh **paralel**. Task 11 (verifikasi menyeluruh) terakhir.

Berkas tes per task terpisah, jadi tidak ada konflik tes.

## Peta berkas

| Berkas | Tanggung jawab | Task |
|---|---|---|
| `public/assets/css/spin.css` | token, `.sticker`, `.pill`, `.program-card`, `.spin-container`, navbar, footer | 1, 2, 4, 5 |
| `resources/views/components/public/sticker.blade.php` | markup dua lapis | 1 |
| `resources/views/components/public/pill.blade.php` | prop `size` | 1 |
| `resources/views/components/public/{navbar,footer}.blade.php` | `.spin-container`, ukuran | 4, 5 |
| `resources/views/home.blade.php` | `.spin-container`, hero HP | 6 |
| `app/Http/Controllers/{Home,Listen}Controller.php` | `withCount('episodes')` | 2 |
| `resources/views/listen.blade.php` | `:episode-count` | 2 |
| `public/assets/css/pages/{home,news,about,login,segment,episodes}.css` | gaya per halaman | 3, 6, 7, 8, 9, 10 |
| `tests/Feature/Tampilan*Test.php` | assertion baru | 1–10 |

## Cara ukur (dipakai di setiap verifikasi)

Chrome DevTools MCP, `pageId: 1`. Selalu `emulate` dulu, karena `resize_page` mentok di ±500px.

```js
// 1440
await tools["chrome-devtools"].emulate({ pageId: 1, viewport: "1440x900x2" });
// 390
await tools["chrome-devtools"].emulate({ pageId: 1, viewport: "390x844x2,mobile,touch" });
```

Pengukur seragam — tempel di `evaluate_script`, ganti `SEL` sesuai task:

```js
() => {
  const el = document.querySelector('SEL');
  if (!el) return null;
  const s = getComputedStyle(el);
  const r = el.getBoundingClientRect();
  return {
    box: [Math.round(r.width), Math.round(r.height)],
    left: Math.round(r.left),
    fs: s.fontSize, pad: s.padding, gap: s.gap,
    bg: s.backgroundColor, color: s.color,
    border: s.borderWidth, radius: s.borderRadius, shadow: s.boxShadow,
    stroke: s.webkitTextStrokeWidth,
    scrollW: document.documentElement.scrollWidth, innerW: innerWidth
  };
}
```

Lulus bila `box`, `left`, dan `scrollW === innerW` sesuai tabel **Nilai acuan** (toleransi ±2px untuk pembulatan). Catat angka sebelum/sesudah di laporan task.

---

### Task 1: Fondasi — stiker dua lapis, tier pil, kontainer seragam

**Files:**
- Modify: `public/assets/css/spin.css` (`.sticker*`, `.pill*`, tambah `.spin-container`)
- Modify: `resources/views/components/public/sticker.blade.php`
- Modify: `resources/views/components/public/pill.blade.php`
- Test: `tests/Feature/TampilanLayoutTest.php`

**Interfaces:**
- Produces: `.sticker` merender dua `<span>`: `.sticker__back` (aria-hidden, krem + stroke tebal) dan `.sticker__front` (warna tone + stroke oranye). Keduanya ditumpuk dengan `display: grid; grid-area: 1/1`.
- Produces: `<x-public.sticker size="xl|lg|md|sm" tone="yellow|sky">` — `xl` baru (104px desktop / 38px HP), `lg` 60/38, `md` 38/38, `sm` 38/32.

**Stiker per pemakaian** (dari node Figma; jangan menebak):

| Pemakaian | Node | Size |
|---|---|---|
| Hero home "SPIN THE RADIO" | `26:346` | `xl` (104 / 38) |
| Seksi Home "Our Podcast", "Our Crew" | `26:678`, `26:453` | `lg` (60 / 38) |
| News "Top News", blok kategori | `31:4467`, `31:4496` | `lg` (60 / 38) |
| Listen "Our Segment Podcast", "last Podcast" | `31:2202`, `31:2301` | `lg` (60 / 38) |
| Judul page header | `19:65` | tetap dikendalikan `.page-header .sticker` |
| About "Kabinet Sonavara", "Find Us", "Partners" | `31:3428`, `31:3501` | `sm` (38 / 38) |
| Stiker dalam kartu/blok berwarna | — | `md` (38 / 38) |
- Produces: `<x-public.pill size="l|m">` — default `m`; `.pill--l` h 55 pad 14/34, `.pill--m` h 45 pad 9/22, font 14.
- Produces: `.spin-container` = `width:100%; max-width:1440px; margin-inline:auto; padding-inline:64px` dan `16px` di bawah 768px. Ini pengganti `.container` Bootstrap untuk area publik.

- [ ] **Step 1: Tulis tes markup stiker dan pil**

Di `tests/Feature/TampilanLayoutTest.php` tambahkan:

```php
test('stiker punya dua lapisan teks dan lapisan belakang tidak dibacakan', function () {
    $view = $this->blade('<x-public.sticker size="xl">SPIN THE RADIO</x-public.sticker>');

    $view->assertSee('sticker--xl', false)
        ->assertSee('sticker__back', false)
        ->assertSee('sticker__front', false)
        ->assertSee('aria-hidden="true"', false);
    // teks muncul dua kali (belakang + depan), satu di antaranya disembunyikan
    expect(substr_count((string) $view, 'SPIN THE RADIO'))->toBe(2);
});

test('pil punya tier ukuran', function () {
    $this->blade('<x-public.pill size="l">Masuk</x-public.pill>')
        ->assertSee('pill--l', false);
    $this->blade('<x-public.pill>Batal</x-public.pill>')
        ->assertSee('pill--m', false);
});
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --compact tests/Feature/TampilanLayoutTest.php`
Expected: FAIL (`sticker--xl` / `pill--l` tidak ada).

- [ ] **Step 3: Ubah komponen stiker**

`resources/views/components/public/sticker.blade.php` menjadi:

```blade
@props(['tag' => 'h2', 'size' => 'md', 'tone' => 'yellow'])
@php($tag = in_array($tag, ['h1', 'h2', 'h3', 'span'], true) ? $tag : 'h2')
<{{ $tag }} {{ $attributes->class(['sticker', 'sticker--'.$size, 'sticker--'.$tone]) }}>
    <span class="sticker__back" aria-hidden="true">{{ $slot }}</span>
    <span class="sticker__front">{{ $slot }}</span>
</{{ $tag }}>
```

- [ ] **Step 4: Tulis ulang `.sticker` di `spin.css`**

Ganti blok `.sticker` (baris ~36–58) dengan pendekatan dua lapis. Rasio berasal dari Figma: belakang stroke `24/104`, depan `6/104`, jadi em-nya `0.231em` dan `0.058em`.

```css
.sticker {
    display: inline-grid;
    margin: 0;
    font-family: var(--font-title);
    font-weight: 400;
    line-height: 1.05;
    text-transform: uppercase;
    letter-spacing: .02em;
    max-width: 100%;
}
.sticker > span { grid-area: 1 / 1; }
.sticker__back {
    color: var(--cream);
    -webkit-text-stroke: .231em var(--cream);
    paint-order: stroke fill;
    text-shadow: .029em .038em 0 var(--ink);
}
.sticker__front {
    color: var(--yellow);
    -webkit-text-stroke: .058em var(--orange-deep);
    paint-order: stroke fill;
}
.sticker--sky .sticker__front { color: var(--sky); }

/* HP dulu, desktop menimpa. Urutan jangan dibalik. */
.sticker--xl { font-size: 2.375rem; }   /* 38 */
.sticker--lg { font-size: 2.375rem; }   /* 38 */
.sticker--md { font-size: 2.375rem; }   /* 38 */
.sticker--sm { font-size: 2rem; }       /* 32 */

@media (min-width: 768px) {
    .sticker--xl { font-size: 6.5rem; }    /* 104 */
    .sticker--lg { font-size: 3.75rem; }   /* 60 */
    .sticker--md { font-size: 2.375rem; }  /* 38 */
    .sticker--sm { font-size: 2.375rem; }  /* 38 */
}
```

`line-height: 1.05` tidak cukup untuk stroke `0.231em`; tambahkan `padding: .06em .12em` pada `.sticker` agar halo krem tidak terpotong, dan `overflow: visible`.

Catatan implementasi: `.sticker--xl` dipakai hero (`home.blade.php`); ukuran lama `sticker--lg` (hero desktop 104px) dipindahkan ke `xl`, jadi periksa kembali pemakaian `size="lg"` di `home.blade.php` dan ganti ke `xl` pada Task 6.

- [ ] **Step 5: Tier pil**

Ganti `.pill` (baris ~80–109):

```css
.pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    min-height: 45px;
    padding: 9px 22px;
    border: 3px solid var(--ink);
    border-radius: 999px;
    box-shadow: 0 5px 0 var(--ink);
    font-family: "Poppins", sans-serif;
    font-weight: 700;
    font-size: .875rem;
    letter-spacing: .08em;
    text-transform: uppercase;
    text-decoration: none;
    cursor: pointer;
    transition: transform .12s, box-shadow .12s;
}
.pill--l { min-height: 55px; padding: 14px 34px; }
.pill--m { min-height: 45px; padding: 9px 22px; }
```

Sisakan aturan `:hover`/`:focus-visible`/warna yang sudah ada tanpa perubahan.

- [ ] **Step 6: Komponen pil menerima `size`**

`resources/views/components/public/pill.blade.php`:

```blade
@props(['href' => null, 'tone' => 'maroon', 'type' => 'button', 'size' => 'm'])
@php($classes = ['pill', 'pill--'.$tone, 'pill--'.$size])
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type === 'a' ? 'button' : $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
```

Pertahankan perilaku lama persis (tag `<a>` bila `href` ada, selain itu `<button>`).

- [ ] **Step 7: Tambah `.spin-container`**

Di `spin.css`, dekat `.band`:

```css
.spin-container {
    width: 100%;
    max-width: 1440px;
    margin-inline: auto;
    padding-inline: 1rem;
}
@media (min-width: 768px) {
    .spin-container { padding-inline: 64px; }
}
```

Belum dipakai di task ini; Task 4–7 yang memakainya.

- [ ] **Step 8: Jalankan tes dan cek visual**

Run: `php artisan test --compact tests/Feature/TampilanLayoutTest.php`
Expected: PASS.

Ukur di `/home` (1440): stiker hero `fs = 104px`, `stroke = 6.03px` (0.058 × 104), tinggi total ±152px, tidak ada pergeseran vertikal teks. Di 390: `fs = 38px`.

- [ ] **Step 9: Commit**

```bash
git add public/assets/css/spin.css resources/views/components/public/sticker.blade.php resources/views/components/public/pill.blade.php tests/Feature/TampilanLayoutTest.php
git commit -m "refactor: samakan stiker dua lapis, tier pil, dan kontainer publik dengan Figma"
```

---

### Task 2: Jumlah episode + ukuran kartu program

**Files:**
- Modify: `app/Http/Controllers/HomeController.php`
- Modify: `app/Http/Controllers/ListenController.php`
- Modify: `resources/views/listen.blade.php`
- Modify: `public/assets/css/spin.css` (`.program-card*`)
- Test: `tests/Feature/TampilanHomeTest.php`, `tests/Feature/TampilanListenTest.php`

**Interfaces:**
- Produces: setiap `Content` pada Home dan Listen membawa `episodes_count` sehingga `<small class="program-card__sub">Episode terbaru · N episode</small>` selalu tampil.

- [ ] **Step 1: Tulis tes jumlah episode**

`tests/Feature/TampilanHomeTest.php` (tambahkan `use App\Models\Episode;` di kepala berkas):

```php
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
```

`tests/Feature/TampilanListenTest.php` tambahkan assertion serupa untuk `/listen`.

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --compact --filter="jumlah episode|sub judul nol"`
Expected: FAIL (teks "Episode terbaru" tidak ditemukan).

- [ ] **Step 3: Kirim `episodes_count`**

`HomeController::index()`:

```php
'content' => Content::withCount('episodes')->limit(4)->get(),
```

`ListenController::index()`:

```php
return $this->listing(Content::withCount('episodes')->get(), Episode::latest()->limit(3)->get(), '');
```

`ListenController::searchEpisode()` memakai `collect()` karena tidak menampilkan kartu program; biarkan. Jangan menyentuh `suggestions()`.

- [ ] **Step 4: Pakai jumlah episode di Listen**

`resources/views/listen.blade.php` baris 24–30, tambahkan:

```blade
:episode-count="$content->episodes_count ?? null"
```

- [ ] **Step 5: Sesuaikan ukuran kartu program di `spin.css`**

```css
.program-card {
    grid-template-columns: 44px minmax(0, 1fr);
    gap: 8px;
    padding: 3px;
}
.program-card__strip { font-size: .9375rem; }        /* 15px */
.program-card__frame { aspect-ratio: 237 / 250; padding: 6px; }
.program-card__row   { padding: 6px 5px 3px; }
.program-card__num   { width: 42px; height: 42px; font-size: 1.125rem; }
.program-card__title { font-size: .875rem; }
.program-card__sub   { font-size: .75rem; }
```

Di blok `max-width: 575.98px` pertahankan versi HP (28px strip, num 28px) — Figma HP `173×291` sudah cocok.

- [ ] **Step 6: Tes dan ukur**

Run: `php artisan test --compact tests/Feature/TampilanHomeTest.php tests/Feature/TampilanListenTest.php`
Expected: PASS.

Ukur `/home` 1440: `.program-card` `box ≈ [309, 330]`, `.program-card__strip` lebar 44, `.program-card__num` 42, `.program-card__sub` ada (bukan 0 elemen). Ukur `/listen` 390: kartu `[173, 193]` tidak melebar.

- [ ] **Step 7: Commit**

```bash
git add app/Http/Controllers/HomeController.php app/Http/Controllers/ListenController.php resources/views/listen.blade.php public/assets/css/spin.css tests/Feature/TampilanHomeTest.php tests/Feature/TampilanListenTest.php
git commit -m "fix: tampilkan jumlah episode di kartu program dan samakan ukurannya"
```

---

### Task 3: Kartu episode (Listen & Segmen)

**Files:**
- Modify: `public/assets/css/pages/episodes.css`
- Test: `tests/Feature/TampilanListenTest.php`

**Interfaces:**
- Produces: `.podcast-card` pad 24 gap 16, player 70px, label `18px/800`, desc `16px/500`, tombol memakai `.pill--m`.

- [ ] **Step 1: Tulis tes markup tombol**

Susunan `podcast-card` saat ini ada di `resources/views/components/public/episode-card.blade.php` (judul → player → label → desc → tombol). Tambahkan assertion:

```php
test('tombol lihat selengkapnya memakai pil ukuran M', function () {
    $content = Content::factory()->create();
    Episode::factory()->create([
        'id_content' => $content->id,
        'description' => str_repeat('Deskripsi panjang. ', 30),
    ]);

    $this->get('/listen')
        ->assertOk()
        ->assertSee('read-more', false)
        ->assertSee('pill--m', false);
});
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --compact --filter="pil ukuran M"`
Expected: FAIL (`pill--m` belum ada pada tombol).

- [ ] **Step 3: Ubah markup tombol**

`episode-card.blade.php` baris terakhir, ganti:

```blade
<button type="button" class="read-more pill pill--maroon pill--m" hidden>Lihat Selengkapnya</button>
```

`episode-readmore.js` mengandalkan `hidden` dan `.podcast-card p`; keduanya tetap. Karena tombol kini `inline-flex`, `hidden` tetap bekerja (atribut `hidden` mengalahkan `display: inline-flex` pada UA stylesheet hanya bila tidak ada aturan CSS lain — tambahkan `.read-more[hidden] { display: none; }` untuk memastikan).

- [ ] **Step 4: Samakan CSS**

```css
.podcast-card { padding: 24px; gap: 16px; }
.podcast-card__player { height: 70px; border-radius: 40px; }
.podcast-card__label { font-size: 1.125rem; font-weight: 800; }
.podcast-card__desc { font-size: 1rem; font-weight: 500; line-height: 1.6; }
.read-more[hidden] { display: none; }
```

Hapus aturan `.read-more` lama yang mengatur padding/font sendiri agar tidak menimpa `.pill`.

- [ ] **Step 5: Ukur**

`/listen` 1440: `.podcast-card` `[646, 316]` (tetap), `.podcast-card__player` tinggi 70, label `18px`, desc `16px`, tombol tinggi 45.

- [ ] **Step 6: Commit**

```bash
git add public/assets/css/pages/episodes.css resources/views/components/public/episode-card.blade.php tests/Feature/TampilanListenTest.php
git commit -m "fix: samakan kartu episode dengan Figma"
```

---

### Task 4: Footer

**Files:**
- Modify: `resources/views/components/public/footer.blade.php`
- Modify: `public/assets/css/spin.css` (`.spin-footer*`, `.logo-crop`)
- Modify: `public/assets/css/pages/*.css` bila ada override `.spin-footer`
- Test: `tests/Feature/TampilanLayoutTest.php`

- [ ] **Step 1: Tulis tes struktur**

```php
test('footer memakai kontainer seragam dan logo tidak diperbesar', function () {
    $view = $this->blade('<x-layouts.public title="Uji">isi</x-layouts.public>');

    $view->assertSee('spin-footer', false)
        ->assertSee('spin-container', false)
        ->assertDontSee('transform: scale(1.3)', false);
});
```

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --compact --filter="kontainer seragam"`
Expected: FAIL.

- [ ] **Step 3: Ganti `.container` jadi `.spin-container`**

Di `footer.blade.php` baris 2: `<div class="container">` → `<div class="spin-container">`.

- [ ] **Step 4: Samakan CSS footer**

```css
.spin-footer { padding: 36px 0 28px; }        /* HP: 36/16/28/16 */
@media (min-width: 768px) {
    .spin-footer { padding: 56px 0 32px; }    /* desktop: 56/64/32/64 */
}
.spin-footer__logo { width: 140px; height: 95px; }
.logo-crop { border-radius: 8px; }
.logo-crop img { transform: none; }           /* hapus scale(1.3) */
.spin-footer__title { font-size: 1.125rem; font-weight: 800; }  /* 18 ExtraBold */
.spin-footer a, .spin-footer p { font-size: .875rem; }          /* 14 Medium, kecuali copyright */
.spin-footer__copy p { font-size: .8125rem; }                   /* 13 */
```

Periksa `.logo-crop` juga dipakai navbar (Task 5) — jangan sampai logo navbar ikut membesar; bila perlu batasi dengan `.spin-footer .logo-crop img { transform: none; }` saja agar navbar tidak berubah.

- [ ] **Step 5: Ukur**

1440: footer content `left = 64`, `right = 1376` (konten 1312); logo `[140, 95]`, radius 8px; judul `18px`; copyright `13px`.
390: satu kolom, konten `left = 16`, `width = 358`, `scrollW = 390`.

- [ ] **Step 6: Commit**

```bash
git add resources/views/components/public/footer.blade.php public/assets/css/spin.css tests/Feature/TampilanLayoutTest.php
git commit -m "fix: samakan padding, logo, dan tipografi footer dengan Figma"
```

---

### Task 5: Navbar

**Files:**
- Modify: `resources/views/components/public/navbar.blade.php`
- Modify: `public/assets/css/spin.css` (`.spin-nav*`, `.spin-search`, `.spin-nav__toggle`)
- Test: `tests/Feature/TampilanLayoutTest.php`

- [ ] **Step 1: Jalankan tes yang ada, catat yang gagal**

Run: `php artisan test --compact tests/Feature/TampilanLayoutTest.php`
Expected: PASS semua (tes lama tidak mengunci ukuran) — lanjut tanpa tes baru bila tidak ada perilaku yang perlu dikunci. Bila menambah tes, kunci hal yang bermakna: `.spin-nav__inner` memakai `spin-container`, dan `#navSearchToggle` masih ada.

- [ ] **Step 2: Ganti kontainer**

`navbar.blade.php` baris 9: `<div class="container spin-nav__inner">` → `<div class="spin-container spin-nav__inner">`.

- [ ] **Step 3: Samakan CSS**

```css
.spin-nav { padding: 0; }
.spin-nav__inner { min-height: 81px; padding-block: 14px; }
@media (min-width: 992px) {
    .spin-nav { padding: 18px 0; }
    .spin-nav__inner { min-height: 0; padding-block: 0; }
}
.spin-search { width: 300px; min-height: 55px; }
.spin-search input { font-size: 1rem; }
.spin-nav__toggle { width: 44px; height: 44px; }
```

Catat: tinggi navbar desktop Figma 97 = pad 18×2 + isi 61. Dengan `.spin-container` padding-inline 64, brand mulai di 64 dan logo 90×61.

- [ ] **Step 4: Ukur**

1440: `.spin-nav` tinggi 97, brand `left = 64`, `.spin-search` `[300, 55]`.
390: tinggi 81, brand `left = 16`, dua toggle `44×44`, `scrollW = 390`. Pastikan search yang belum dibuka tetap `0×0`.

- [ ] **Step 5: Commit**

```bash
git add resources/views/components/public/navbar.blade.php public/assets/css/spin.css
git commit -m "fix: samakan tinggi navbar dan lebar pencarian dengan Figma"
```

---

### Task 6: Hero Home (desktop & HP)

**Files:**
- Modify: `public/assets/css/pages/home.css`
- Modify: `resources/views/home.blade.php`
- Test: `tests/Feature/TampilanHomeTest.php`

- [ ] **Step 1: Ganti kontainer dan ukuran stiker**

`home.blade.php`: `.container` pada hero → `.spin-container`, dan `size="lg"` pada stiker hero → `size="xl"` (Task 1 mendefinisikan `xl` = 104px desktop / 38px HP). Stiker seksi "Our Podcast" dan "Our Crew" memakai `size="lg"` sesuai tabel Stiker per pemakaian.

Periksa juga pemakaian `size` lain di halaman ini agar cocok dengan tabel: stiker di dalam kartu/blok berwarna = `md`.

- [ ] **Step 2: Samakan CSS**

```css
.home-hero { padding: 6rem 0 3rem; }                  /* HP: 96/16/48 */
.home-hero__art { max-width: 358px; aspect-ratio: 358 / 300; }
.home-hero__lead { font-size: .9375rem; }             /* 15px HP */
.home-hero__cta .pill { width: 100%; }
@media (min-width: 768px) {
    .home-hero { min-height: 680px; padding: 6rem 0 3.75rem; }
    .home-hero__lead { font-size: 1.125rem; max-width: 408px; }
    .home-hero__art { max-width: 500px; aspect-ratio: 500 / 470; }
    .home-hero__cta .pill { width: auto; }
}
.home-hero__tagline { font-size: 1.375rem; }          /* 22px HP */
@media (min-width: 768px) { .home-hero__tagline { font-size: 2.125rem; } }
```

- [ ] **Step 3: Ukur**

1440: hero `[1440, 680]`, art `[500, 470]`, lead `18px`, stiker `104px`, `left` teks = 64.
390: hero `[390, 777]`, art `[358, 300]`, tagline `22px`, lead `15px`, CTA dua pil `358×55`, `scrollW = 390`.

Bila tinggi 390 masih ≠ 777, sesuaikan padding/gap — jangan memaksa `height` tetap.

- [ ] **Step 4: Commit**

```bash
git add public/assets/css/pages/home.css resources/views/home.blade.php
git commit -m "fix: samakan hero home desktop dan HP dengan Figma"
```

---

### Task 7: News (daftar & detail)

**Files:**
- Modify: `public/assets/css/pages/news.css`
- Modify: `resources/views/components/public/news-categories.blade.php` (hanya bila perlu `size="m"`)
- Test: `tests/Feature/TampilanNewsTest.php`

- [ ] **Step 1: Caption tile dan blok kategori**

```css
.news-tile__caption { padding: 16px 20px; gap: 4px; }
.news-tile__title { font-size: .875rem; font-weight: 800; }   /* 14 */
.news-tile__date  { font-size: .75rem; font-weight: 500; }    /* 12 */
.news-block { padding: 24px 24px 28px; }
.news-block__rows .news-row { min-height: 110px; }
```

Pil kategori (`31:4455`) memakai tinggi 47 dan font 13, yang sudah ada di `.news-categories__pill`. Jangan diubah ke `.pill--l` — beri `size="m"` hanya bila setelah Task 1 tingginya bergeser dari 47.

- [ ] **Step 2: Gambar detail berita**

```css
.news-detail__media { aspect-ratio: 4 / 3; }
.news-detail__media img { width: 100%; height: 100%; object-fit: cover; }
.news-detail__media iframe,
.news-detail__media .instagram-media { aspect-ratio: auto; }
```

Penting: `aspect-ratio` hanya untuk `<img>`; embed Reel jangan dipaksa (lihat Review Focus 6).

- [ ] **Step 3: Padding seksi detail**

```css
.news-page--detail { padding: 48px 0 72px; }
```

Cukup satu nilai; Figma memakai 48 atas dan 72 bawah di desktop.

- [ ] **Step 4: Ukur**

1440 `/news`: lead `640×460`, tile `316×222`, caption tinggi 81, judul `14px`, blok pad `24/24/28`.
390: lead `358×260`, tile `173×202`, `scrollW = 390`.
`/news/details/{id}` 1440: media `632×474`, section pad atas 48.

Catatan: `.news-page--detail` juga dipakai halaman kategori? Tidak — periksa `resources/views/news.blade.php` dan `news-details.blade.php`. Bila kelas yang sama dipakai daftar berita, batasi aturan padding ke `body` halaman detail atau tambahkan kelas pembeda, jangan mengubah jarak daftar berita.

- [ ] **Step 5: Commit**

```bash
git add public/assets/css/pages/news.css tests/Feature/TampilanNewsTest.php
git commit -m "fix: samakan caption berita, blok kategori, dan gambar detail dengan Figma"
```

---

### Task 8: About

**Files:**
- Modify: `public/assets/css/pages/about.css`
- Test: `tests/Feature/TampilanAboutTest.php`

- [ ] **Step 1: Kartu & body**

```css
.about-card { border-radius: 14px; }
@media (min-width: 992px) {
    .about-card { grid-template-columns: 440px minmax(0, 1fr); }
    .about-card__cover { height: 100%; }
    .about-card__body { padding: 40px 44px; display: flex; flex-direction: column; gap: 20px; }
    .about-card__body > * { margin: 0; }                 /* gap menggantikan margin */
}
.about-card__list { gap: 12px; }
```

Tinggi kartu 835 berasal dari isi (gap 20), bukan tinggi tetap.

- [ ] **Step 2: Form**

```css
@media (min-width: 992px) {
    .about-form { padding: 36px 40px; }
}
```

- [ ] **Step 3: Ukur**

1440 `/aboutus`: kartu `[1312, 835]` (toleransi ±10), cover `[440, 829]`, body pad `40/44/40`, jarak antar blok 20, form pad `36/40`.

- [ ] **Step 4: Commit**

```bash
git add public/assets/css/pages/about.css
git commit -m "fix: samakan kartu dan form about dengan Figma"
```

---

### Task 9: Login

**Files:**
- Modify: `public/assets/css/pages/login.css`
- Test: `tests/Feature/LoginPageTest.php`

- [ ] **Step 1: Kartu desktop**

```css
.login-card { padding: 40px; border-radius: 16px; gap: 20px; }
.login-card__logo { border-radius: 12px; }
.login-card label { font-size: .8125rem; }              /* 13 */
.login-form__submit { min-height: 55px; }               /* Pil L */
@media (max-width: 575.98px) {
    .login-card { padding: 32px 24px; }
}
```

- [ ] **Step 2: Ukur**

1440: kartu `[440, 639]`, radius 16, pad 40, logo `[220,150]` r12, input tinggi 85 (label + kolom), submit 55.
390: kartu `[358, 623]`, pad `32/24/32`, `scrollW = 390`.

- [ ] **Step 3: Commit**

```bash
git add public/assets/css/pages/login.css
git commit -m "fix: samakan kartu login dengan Figma"
```

---

### Task 10: Segmen

**Files:**
- Modify: `public/assets/css/pages/segment.css`
- Test: `tests/Feature/TampilanSegmenTest.php`

- [ ] **Step 1: Polaroid**

```css
.segment-hero { padding: 72px 0; }
.segment-polaroid { padding: 20px 20px 28px; box-shadow: 6px 6px 0 var(--ink); }
.segment-polaroid__photo { aspect-ratio: 520 / 400; }
.segment-polaroid__caption { font-size: 2.125rem; }      /* 34 */
.segment-polaroid__tape { width: 120px; height: 28px; top: -14px; left: 50%; transform: translateX(-50%); }
```

- [ ] **Step 2: Ukur**

1440 `/listen/content/{id}`: polaroid `[566, 516]`, shadow 6px, caption `34px`, section pad `72/64`, section tinggi ±660.

- [ ] **Step 3: Commit**

```bash
git add public/assets/css/pages/segment.css
git commit -m "fix: samakan polaroid dan seksi segmen dengan Figma"
```

---

### Task 11: Verifikasi menyeluruh

**Files:**
- Tidak ada berkas baru. Perbaikan hanya bila ada temuan.

- [ ] **Step 1: Jalankan seluruh tes**

Run: `php artisan test --compact`
Expected: PASS semua. Bila ada yang gagal karena perubahan tampilan, perbaiki kode — jangan hapus tes.

- [ ] **Step 2: Sapu semua halaman di dua lebar**

Halaman: `/home`, `/crew`, `/listen`, `/listen/content/1`, `/news`, `/news/details/75`, `/aboutus`, `/login`.

Untuk tiap halaman dan tiap lebar, catat:

```js
() => ({
  path: location.pathname,
  innerW: innerWidth,
  scrollW: document.documentElement.scrollWidth,
  overflow: document.documentElement.scrollWidth > innerWidth,
  // gutter kiri/kanan konten utama
  gutters: (() => {
    const el = document.querySelector('main .spin-container, main section > div, .page-header__inner');
    if (!el) return null;
    const r = el.getBoundingClientRect();
    return [Math.round(r.left), Math.round(innerWidth - r.right)];
  })()
})
```

Expected: `overflow === false` di semua pasangan; gutter `64/64` di 1440 dan `16/16` di 390.

- [ ] **Step 3: Bandingkan dengan tabel Nilai acuan**

Periksa satu per satu komponen yang disebut di tabel. Yang masih menyimpang > 2px dicatat, lalu diperbaiki di task pemiliknya (bukan ditambal di task ini).

- [ ] **Step 4: Cek kondisi tepi**

- Content tanpa episode: kartu tetap rapi (Task 2).
- Berita dengan Reel Instagram: iframe tidak terpotong (Task 7).
- Stiker dengan teks panjang (mis. "OUR SATISFIED PARTNERS") tidak meluap di 390.
- Menu HP dibuka: navbar dan tautan tetap bisa diklik (tidak tertimpa).

- [ ] **Step 5: Pint**

```bash
vendor/bin/pint --dirty --format agent
```

- [ ] **Step 6: Laporan akhhir di chat**

Tulis tabel singkat: komponen, nilai Figma, nilai akhir, status. Sebutkan sisa penyimpangan yang disengaja (mis. warna stroke `#C85000` vs `#c94f00`, iframe Spotify menggantikan pemutar contoh di Figma).

- [ ] **Step 7: Commit penutup (bila ada perubahan)**

```bash
git add -A public/assets/css resources/views
git commit -m "fix: rapikan sisa penyimpangan visual terhadap Figma"
```
