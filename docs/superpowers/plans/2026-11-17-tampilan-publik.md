# Tampilan Publik Gaya Poster Implementation Plan

> **FASE 2 (kode). Jangan dimulai sebelum desain Figma disetujui.** Fase 1 ada di `docs/superpowers/plans/2026-11-17-desain-figma-tampilan-publik.md`. Ralat dari pemilik (2026-11-17) sudah diterapkan di sini: navbar tanpa tombol Login dan memakai search bar; pemutar radio dihapus dulu; carousel crew tetap bisa digeser; komponen dan susunan akhir mengikuti Figma yang disetujui.

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Semua halaman publik Spin The Radio FM tampil dengan gaya Poster Sonavara (palet resmi, judul stiker, tombol pil, kartu PROGRAM), tanpa mengubah fungsi.

**Architecture:** Satu layout Blade bersama (`<x-layouts.public>`) memuat head, navbar, footer, flash, dan script; komponen Blade anonim kecil dipakai ulang di semua halaman. Satu CSS bersama (`public/assets/css/spin.css`) memuat token dan komponen; CSS khusus halaman ada di `public/assets/css/pages/`. Bootstrap 5.3.3 (CDN) tetap untuk grid dan collapse; JS yang ada dipindah ke berkas kecil yang aman bila elemennya tidak ada.

**Tech Stack:** Laravel, Blade, Bootstrap 5.3.3 CDN, Font Awesome 6.7.2, jQuery + Owl Carousel (hanya sponsor About), Pest.

**Spec:** `docs/superpowers/specs/2026-11-17-tampilan-publik-design.md` (palet, tipografi, pola, keputusan). Acuan visual: Figma `https://www.figma.com/design/vjbfFtKJvevNzEWTKRIKNR` (frame **Home v2 / Desktop 1440** dan **Home v2 / Mobile 390**; baca dengan `get_design_context`/`get_screenshot`).

## Global Constraints

- Tidak mengubah route, controller, model, migrasi.
- Tanpa dependensi baru. Tanpa Vite/npm untuk halaman publik. Aset statis di `public/assets/css`, `public/assets/js`.
- Hanya Font Awesome 6.7.2. Font Awesome 4.7 (`stackpath.bootstrapcdn.com/font-awesome/4.7.0`) dihapus. Bootstrap tetap `bootstrap@5.3.3`.
- Palet persis: maroon `#9A134B`, yellow `#FEEA71`, sky `#97D7FF`, green `#A7E268`, pink `#FF7CBB`, orange `#FE6900`, lavender `#BCA4F5`, ink `#2A1740`, cream `#FFF8D6`. Didefinisikan sekali sebagai variabel CSS di `spin.css`; halaman memakai variabel, bukan hex.
- Font: Poppins (isi), Titan One (judul stiker), Shrikhand (tagline, jabatan), dari Google Fonts.
- Semua keluaran dinamis tetap di-escape (`{{ }}`); flash memakai `@json` seperti sekarang. Path gambar tetap `/assets/uploads/{file}`.
- Teks antarmuka tetap seperti sekarang (campuran Indonesia/Inggris); jangan menerjemahkan.
- Link internal memakai `route()` bila rute bernama (`home`, `crew`, `listen`, `news`, `aboutus`, `login`); sisanya `url()`/path lama. Segmen kategori berita di-encode dengan `rawurlencode`.
- Layar 390px: tidak boleh ada scroll horizontal (`document.documentElement.scrollWidth <= window.innerWidth`).
- Tes memakai Pest + `RefreshDatabase` + factory. Jangan hapus tes. Jalankan `vendor/bin/pint --dirty --format agent` sebelum commit.
- Commit: atas nama pengguna saja, **tanpa** `Co-Authored-By` atau sebutan AI. Pesan singkat berawalan `feat:`/`fix:`/`refactor:`.
- Kerjakan di branch `tampilan-publik` yang dibuat dari HEAD saat ini (`git switch -c tampilan-publik`).

## Review Focus

Masukan yang tidak disebut spec tapi paling mungkin merusak; tiap baris punya tesnya di task pemiliknya.

1. Data kosong (tanpa crew, berita, podcast, episode, sponsor): halaman tetap 200 dan menampilkan pesan kosong, bukan layout rusak. (Task 2–7)
2. Judul/teks panjang atau tanpa spasi: tidak menimbulkan scroll horizontal di 390px. (Task 1 CSS `overflow-wrap`, dicek di Task 8)
3. Kategori berita bernama spasi/karakter khusus (`Campus Buzz`): tautan terbentuk benar dan membuka halaman 200. (Task 6)
4. Pesan flash berisi kutip atau HTML tetap utuh di skrip dan tidak tereksekusi. (Task 1, tes lama dipertahankan)
5. Halaman tanpa carousel/sponsor/podcast-card tidak memunculkan error JS (skrip lama `index.js` melempar error bila elemen tidak ada). (Task 1, 2, 5, 7)

---

## Urutan dan paralelisme

Task 1 (fondasi) harus selesai dulu. Task 2–8 tidak berbagi berkas (tiap task punya blade, CSS halaman, JS, dan berkas tes sendiri) sehingga boleh dikerjakan **paralel oleh subagent**. Task 9 (pembersihan dan verifikasi akhir) paling akhir.

Catatan: hanya Home yang ada di Figma. Untuk halaman lain, susun dari komponen Task 1 mengikuti pola di spec; tandai di laporan hal yang kamu putuskan sendiri.

## Peta berkas

| Berkas | Tanggung jawab |
|---|---|
| `public/assets/css/spin.css` | token, tipografi, komponen bersama, responsif |
| `public/assets/css/pages/{home,crew,listen,segment,news,about,login}.css` | gaya khusus halaman |
| `resources/views/components/layouts/public.blade.php` | head, navbar, slot, footer, flash, `@stack('styles'/'scripts')` |
| `resources/views/components/public/{navbar,footer,pill,sticker,film-strip,program-card,page-header}.blade.php` | komponen bersama |
| `public/assets/js/{crew-carousel,episode-readmore,sponsors}.js` | JS kecil, aman bila elemen tidak ada (`episode-readmore` dan `sponsors` dipindah dari `index.js`) |
| `tests/Feature/Tampilan*Test.php` | tes per task |

---

### Task 1: Fondasi — layout, komponen, CSS

**Files:**
- Create: `public/assets/css/spin.css`, `resources/views/components/layouts/public.blade.php`, `resources/views/components/public/{navbar,footer,pill,sticker,film-strip,program-card,page-header}.blade.php`
- Create: `tests/Feature/TampilanLayoutTest.php`
- Modify: `public/assets/js/searchpodcast.js` (hanya bila perlu agar aman tanpa `#searchInput`)

**Interfaces:**
- Produces: `<x-layouts.public :title="'Judul'" body-class="halaman-x">…</x-layouts.public>`; `title` default `STRFM Esa Unggul`, `bodyClass` default `''`. Slot default = isi halaman. `@stack('styles')` di head (setelah `spin.css`), `@stack('scripts')` sebelum `</body>` (setelah Bootstrap bundle dan jQuery).
- Produces: `<x-public.pill :href="..." tone="maroon|yellow|pink|sky" type="button|a">label</x-public.pill>` — tag `<a>` bila `href` ada, selain itu `<button type="button">`; kelas `pill pill--{tone}`.
- Produces: `<x-public.sticker tag="h1|h2|h3|span" size="lg|md|sm" tone="yellow|sky">teks</x-public.sticker>` — kelas `sticker sticker--{size} sticker--{tone}`.
- Produces: `<x-public.film-strip>teks berjalan</x-public.film-strip>`.
- Produces: `<x-public.program-card :number="1" :title="..." :subtitle="..." :image="..." :href="..." tag="PODCAST" tone="pink|lav|green|orange" />` — `image` nama berkas di `/assets/uploads`; kosong → blok warna `tone`.
- Produces: `<x-public.page-header :title="..." :crumbs="[['Home', route('home')], ['Listen', null]]" />` — pita maroon bergelombang, judul stiker, breadcrumb (item terakhir tanpa tautan, `aria-current="page"`).
- Produces: variabel CSS `--maroon --yellow --sky --green --pink --orange --lav --ink --cream` di `:root`.
- Navbar: tautan Home, Listen, News, Crew, About, dan **search bar** (form `GET /listen/search`, input `name="query"` `id="searchInput"`, kotak saran `id="suggestionBox"` berkelas `list-group position-absolute w-100 shadow d-none` di dalam pembungkus `.position-relative`, seperti navbar lama). **Tanpa tombol Login** (halaman login hanya lewat alamat `/login`). Tautan aktif ditentukan `request()->routeIs()` dengan `aria-current="page"`. Di bawah 992px berubah jadi tombol menu bulat (Bootstrap collapse). Memuat `<script>const BASE_URL = "/";</script>` (dipakai `searchpodcast.js`).

- [ ] **Step 1: Tulis tes `TampilanLayoutTest`**

Halaman lama belum memakai layout, jadi uji layout langsung lewat `$this->blade('<x-layouts.public title="Uji">isi</x-layouts.public>')` (helper `blade()` bawaan `TestCase`); untuk flash gunakan `$this->withSession([...])->blade(...)`:
  - `test('layout memuat spin.css, Font Awesome 6 saja, dan judul')`: `assertSee('assets/css/spin.css', false)`, `assertDontSee('font-awesome/4.7.0', false)`, `assertSee('<title>Uji</title>', false)`.
  - `test('navbar memuat tautan utama dan search bar tanpa Login')`: `assertSee(route('home'), false)`, `route('listen')`, `route('news')`, `route('crew')`, `route('aboutus')`, `id="searchInput"`, `action` ke `/listen/search`; `assertDontSee(route('login'), false)` di dalam elemen `<nav`.
  - `test('footer memuat identitas dan kontak')`: `assertSee('Spin The Radio FM Universitas Esa Unggul Kampus Bekasi')`.
  - `test('flash berkutip utuh dan HTML tidak dieksekusi')`: dua tes flash dari `LoginPageTest` (kutip memakai `json_encode` dengan flag `JSON_HEX_*`; `<script>x</script>` tidak muncul mentah).
  - `test('penanda halaman aktif')` ditempatkan di tiap tes halaman (Task 2–8), bukan di sini: `aria-current="page"` pada tautan navbar halaman itu.

- [ ] **Step 2: Jalankan, pastikan gagal**

Run: `php artisan test --compact tests/Feature/TampilanLayoutTest.php`
Expected: FAIL (`spin.css` tidak ditemukan).

- [ ] **Step 3: Implementasi `public/assets/css/spin.css`**

Isi: variabel palet, `body` (Poppins, latar `--cream`, `overflow-x: hidden`, `overflow-wrap: anywhere` untuk teks panjang), kelas `.sticker*` (isi kuning, `-webkit-text-stroke` oranye dengan `paint-order: stroke fill`, lapisan putih dan bayangan keras lewat `text-shadow`), `.pill*` (border `--ink` 3px, bayangan `0 5px 0 var(--ink)`, kapital, jarak huruf), `.program-card*` (strip maroon vertikal, bingkai kuning, nomor bulat), `.film-strip`, `.page-header` (gelombang maroon), `.halftone`, navbar, footer. Mengikuti frame Figma Home v2; breakpoint utama 992px dan 576px. Tombol dan tautan punya `:focus-visible` terlihat dan target sentuh ≥ 44px di HP.

- [ ] **Step 4: Implementasi layout dan komponen**

`public.blade.php` memuat: meta viewport, favicon, Bootstrap 5.3.3 CSS, Font Awesome 6.7.2, Google Fonts (Poppins 400/500/600/700/800, Titan One, Shrikhand), `spin.css`, `@stack('styles')`; `<body class="{{ $bodyClass }}">`: navbar, `<main>{{ $slot }}</main>`, footer; lalu Bootstrap bundle, jQuery, SweetAlert2 dan blok flash `success`/`error` (salin persis perilaku `layouts/footer.blade.php`: `@json(session('…'))`, timer 2000), lalu `@stack('scripts')`. Footer baru memuat konten footer lama (logo, Product, Social Media, Contact, copyright) bergaya maroon; ganti tautan `href="#"` seperlunya tetap `#` (data sosial belum tersedia).

- [ ] **Step 5: Pastikan skrip aman**

`searchpodcast.js` tidak boleh melempar error bila `#searchInput` tidak ada (jQuery sudah aman; cek `fetchPodcastData` hanya dipanggil bila elemen ada).

- [ ] **Step 6: Jalankan tes, pastikan lulus**

Run: `php artisan test --compact tests/Feature/TampilanLayoutTest.php`
Expected: PASS. `SitusPublikTest` juga harus tetap lulus (halaman lama belum disentuh).

- [ ] **Step 7: Format dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add public/assets/css/spin.css resources/views/components tests/Feature/TampilanLayoutTest.php
git commit -m "feat: layout publik bersama, komponen, dan spin.css"
```

---

### Task 2: Home

**Files:**
- Modify: `resources/views/home.blade.php`
- Create: `public/assets/css/pages/home.css`, `public/assets/js/crew-carousel.js`, `tests/Feature/TampilanHomeTest.php`

**Interfaces:**
- Consumes: layout, `pill`, `sticker`, `film-strip`, `program-card` (Task 1). Data tetap dari controller (`$crew` = `Crew::sortedByRole(10)`, `$content` = 4 segmen).
- Produces: carousel crew bisa digeser: baris `id="crew-slider"` memakai CSS `scroll-snap` (geser sentuh native), tombol panah kiri/kanan (tap menggeser satu kartu) dan penunjuk titik, tanpa dependensi (Owl tidak dipakai di Home). `crew-carousel.js` aman bila `#crew-slider` tidak ada.

- [ ] **Step 1: Tulis tes `TampilanHomeTest`**
  - `home menampilkan crew terurut jabatan dalam carousel`: buat 6 crew, `assertSeeInOrder` namanya dalam urutan `sortedByRole`; `id="crew-slider"` ada, tombol panah (`aria-label` "Sebelumnya"/"Berikutnya") ada, dan `crew-carousel.js` dimuat.
  - `home menampilkan 4 podcast dengan tautan segmen` (`/listen/content/{id}`).
  - `home tidak memuat pemutar radio`: `assertDontSee('id="playButton"', false)` dan `radio-player.js` (dihapus dulu atas permintaan pemilik).
  - `home tanpa data tetap terbuka` (Review Focus 1): tanpa Content/Crew → 200 dan teks kosong yang ditentukan.
  - Tes lama di `SitusPublikTest` (`assertSeeInOrder(['listen/content/', 'crew-slider'])`) harus tetap lulus: pertahankan `id="crew-slider"` pada baris kartu crew.

- [ ] **Step 2: Jalankan, pastikan gagal** — `php artisan test --compact tests/Feature/TampilanHomeTest.php` → FAIL.

- [ ] **Step 3: Tulis ulang `home.blade.php`** memakai layout dan komponen, mengikuti Figma Home v2: hero (judul stiker "SPIN THE RADIO", tagline Shrikhand, tombol "Lihat podcast" dan "Listen", vinyl dan polaroid, gelombang), film strip, Our Podcast (4 `program-card`, tombol "Lihat semua" ke `route('listen')`), Our Crew (carousel kartu crew sesuai Figma, tombol ke `route('crew')`, tautan Instagram bila ada). Pemutar radio dan tombol "Putar" dihapus (kode radio lama di `index.js` ikut hilang di Task 9). Owl Carousel dihapus dari Home; tulis `crew-carousel.js` dan muat lewat `@push('scripts')`.

- [ ] **Step 4: Jalankan tes** — `php artisan test --compact tests/Feature/TampilanHomeTest.php tests/Feature/SitusPublikTest.php` → PASS.

- [ ] **Step 5: Cek visual** di 1440 dan 390 dibanding Figma; tanpa scroll horizontal.

- [ ] **Step 6: Format dan commit** — `feat: tampilan home gaya poster`.

---

### Task 3: Crew

**Files:** Modify `resources/views/crew.blade.php`; Create `public/assets/css/pages/crew.css`, `tests/Feature/TampilanCrewTest.php`.

**Interfaces:** Consumes layout, `page-header`, `sticker`. Data: `$crew` (koleksi `Crew`: `name`, `role`, `image`, `instagram_link`, `linkedin_link`).

- [ ] **Step 1: Tes:** semua crew tampil dengan nama dan jabatan; tautan Instagram dan LinkedIn memakai `href` dari data; tanpa crew → 200 dengan pesan kosong; `/crew` menandai nav aktif.
- [ ] **Step 2: Jalankan, gagal.**
- [ ] **Step 3: Tulis ulang `crew.blade.php`:** `page-header` ("Our Crew"), grid kartu crew bergaya Figma (jabatan Shrikhand di atas foto, nama di bar putih, ikon Instagram/LinkedIn Font Awesome 6). Hapus footer inline lama (sudah ada di layout).
- [ ] **Step 4: Jalankan tes, lulus; cek visual 1440/390.**
- [ ] **Step 5: Format dan commit** — `feat: tampilan halaman crew`.

---

### Task 4: Listen (daftar dan hasil pencarian)

**Files:** Modify `resources/views/listen.blade.php`; Create `public/assets/css/pages/listen.css`, `tests/Feature/TampilanListenTest.php`.

**Interfaces:** Consumes layout, `page-header`, `program-card`, `pill`. Data: `$contents`, `$last_episodes`, `$search_mode` (`''` atau `'podcast'`). Mempertahankan: `id="podcast-gallery-listen"`, judul `Result Podcast`/`last Podcast`, `.podcast-container`, `.podcast-card`.
- Pencarian tetap di navbar (Task 1); halaman ini tidak punya form pencarian sendiri.

- [ ] **Step 1: Tes:** `/listen` memuat search bar navbar (`id="searchInput"`, `action` ke `/listen/search`); segmen tampil sebagai kartu bertautan `/listen/content/{id}`; mode pencarian memuat `Result Podcast` dan **tidak** memuat blok segmen; tanpa segmen dan episode → 200 dengan pesan kosong; flash `error` "Podcast not found" muncul setelah redirect pencarian gagal (lewat layout).
- [ ] **Step 2: Jalankan, gagal.**
- [ ] **Step 3: Tulis ulang `listen.blade.php`.** Hapus alert error inline (sudah lewat flash layout). Muat `searchpodcast.js` lewat layout (Task 1).
- [ ] **Step 4: Jalankan tes (termasuk `SitusPublikTest`), lulus; cek visual.**
- [ ] **Step 5: Format dan commit** — `feat: tampilan halaman listen`.

---

### Task 5: Segmen podcast (`/listen/content/{id}`)

**Files:** Modify `resources/views/listen-segment.blade.php`; Create `public/assets/css/pages/segment.css`, `public/assets/js/episode-readmore.js`, `tests/Feature/TampilanSegmenTest.php`.

**Interfaces:** Consumes layout, `page-header` (crumbs Home › Listen › judul segmen). Data: `$content` (`title`, `image`), `$episodes` (`audio`, `description`). `episode-readmore.js` memuat logika "Lihat Selengkapnya" dari `index.js` (potong 200 karakter, tombol `.read-more`) dan aman tanpa `.podcast-card`.

- [ ] **Step 1: Tes:** judul segmen, deskripsi episode, `iframe` dengan `src` audio, tombol `.read-more`, tautan crumb ke `/listen`; segmen tanpa episode → 200 dengan pesan kosong; `/listen/content/999999` → 404.
- [ ] **Step 2: Jalankan, gagal.**
- [ ] **Step 3: Tulis ulang blade dan pindahkan JS.**
- [ ] **Step 4: Tes lulus; cek visual (iframe audio tidak meluap di 390px).**
- [ ] **Step 5: Format dan commit** — `feat: tampilan segmen podcast`.

---

### Task 6: News (daftar, kategori, detail)

**Files:** Modify `resources/views/news.blade.php`, `news-category.blade.php`, `news-details.blade.php`; Create `resources/views/components/public/news-categories.blade.php`, `public/assets/css/pages/news.css`, `tests/Feature/TampilanNewsTest.php`.

**Interfaces:** Consumes layout, `page-header`, `sticker`. Produces `<x-public.news-categories :categories="$categoryList" :active="$activeCategory ?? null" />` — deretan pil kategori; tiap tautan `url('/news/category/'.rawurlencode($category))`, kategori aktif `aria-current="page"`. Menggantikan `layouts/news-header.blade.php`. Data persis seperti `NewsController` (`top_news`, `categorized_news`, `news`, `activeCategory`, `description_row`, `created_at`, `image`, `id`, `title`, `category`); semua keluaran dinamis dan embed Instagram Reel di detail tetap seperti sekarang.

- [ ] **Step 1: Tes:** daftar memuat judul, tautan detail `/news/details/{id}` dan pil semua kategori; kategori `Campus Buzz` menghasilkan tautan ter-encode (`Campus%20Buzz`) yang membuka 200 (Review Focus 3); halaman kategori menandai pil aktif; detail memuat judul, tanggal, baris deskripsi dan (bila ada `instagram_link`) embed reel; tanpa berita → `/news` 200 dengan "No news available."; `/news/details/999999` → 404.
- [ ] **Step 2: Jalankan, gagal.**
- [ ] **Step 3: Tulis ulang tiga blade; buat komponen kategori.** Hapus ketergantungan `slick` dan Font Awesome 5 dari halaman news.
- [ ] **Step 4: Tes lulus (termasuk `SitusPublikTest`); cek visual.**
- [ ] **Step 5: Format dan commit** — `feat: tampilan halaman news`.

---

### Task 7: About Us

**Files:** Modify `resources/views/about-us.blade.php`; Create `public/assets/css/pages/about.css`, `public/assets/js/sponsors.js`, `tests/Feature/TampilanAboutTest.php`.

**Interfaces:** Consumes layout, `page-header`, `sticker`, `pill`. Data: `$sponsors` (`image`). Mempertahankan: teks Kabinet Sonavara/visi/misi persis, form `POST /aboutus/sendmail` dengan `@csrf` dan field `name`, `email`, `subject`, `message` (id sama), peta Google. `sponsors.js` memuat `logo_carouselInit` dari `index.js`, aman tanpa `.logo_active`; Owl Carousel (CSS dan JS CDN) dimuat hanya di halaman ini lewat `@push`.

- [ ] **Step 1: Tes:** teks "Kabinet Sonavara" dan visi/misi tampil; sponsor tampil via `assets/uploads/{image}`; form punya `action` ke `/aboutus/sendmail`, `_token`, keempat field; kirim valid → redirect dengan flash sukses; kirim tidak valid → error validasi untuk keempat field **dan tampil di halaman** (cek di blade lama bagaimana errors ditampilkan; pertahankan); tanpa sponsor → 200.
- [ ] **Step 2: Jalankan, gagal.**
- [ ] **Step 3: Tulis ulang blade dan pindahkan JS.**
- [ ] **Step 4: Tes lulus; cek visual (peta responsif di 390px).**
- [ ] **Step 5: Format dan commit** — `feat: tampilan about us`.

---

### Task 8: Login

**Files:** Modify `resources/views/login.blade.php`, `tests/Feature/LoginPageTest.php` (hanya `assertSee('assets/css/login.css')` → `assertSee('assets/css/spin.css')`); Create `public/assets/css/pages/login.css`.

**Interfaces:** Consumes layout, `sticker`, `pill`. Mempertahankan: `action="{{ url('/login/checklogin') }}"`, `method="post"`, `@csrf`, `name="username"`, `name="password"`, `<input type="hidden" name="id" value="1">`, tautan "Return Home". Flash lewat layout (hapus blok flash inline).

- [ ] **Step 1: Ubah tes lama** sesuai di atas, tambah: halaman login memuat navbar (tanpa `aria-current`, tanpa tombol Login), dan tombol submit.
- [ ] **Step 2: Jalankan `LoginPageTest`, gagal pada assertion CSS.**
- [ ] **Step 3: Tulis ulang `login.blade.php`:** kartu form bergaya poster (judul stiker "LOGIN", input bertepi `--ink`, tombol pil maroon), gambar logo di samping pada desktop.
- [ ] **Step 4: Jalankan `LoginPageTest` dan `LoginTest`, lulus; cek visual.**
- [ ] **Step 5: Format dan commit** — `feat: tampilan halaman login`.

---

### Task 9: Pembersihan dan verifikasi akhir (setelah Task 2–8)

**Files:** Delete `resources/views/layouts/{navbar,footer,news-header}.blade.php`, `public/assets/css/{index,news,login}.css`, `public/assets/js/{index,main}.js`, `public/assets/css/owl.carousel.min.css` **hanya bila** `grep -rn` tidak menemukan acuan lagi. Modify: `docs/superpowers/plans/2026-11-17-tampilan-publik.md` (centang progres).

- [ ] **Step 1: Cari acuan** — `grep -rnE "layouts\.(navbar|footer|news-header)|assets/css/(index|news|login)|assets/js/(index|main)\.js|owl\.carousel" resources app routes tests public/assets` ; hapus hanya berkas tanpa acuan, sisanya biarkan dan catat. Jangan menghapus `owl.carousel.min.js`/lib bila masih dipakai About.
- [ ] **Step 2: Jalankan seluruh tes publik** — `php artisan test --compact tests/Feature/SitusPublikTest.php tests/Feature/Tampilan*.php tests/Feature/LoginPageTest.php tests/Feature/LoginTest.php` → PASS. Lalu minta pengguna menjalankan `php artisan test --compact` (seluruh suite).
- [ ] **Step 3: Cek peramban** untuk setiap URL (`/home`, `/crew`, `/listen`, `/listen/content/{id}`, `/news`, `/news/category/{kategori}`, `/news/details/{id}`, `/aboutus`, `/login`) di lebar 1440 dan 390: tanpa scroll horizontal, tanpa error konsol (`read_console_messages`), nav aktif benar. Catat hasil.
- [ ] **Step 4: Format dan commit** — `chore: hapus aset tampilan lama` (jika ada yang dihapus).

---

## Catatan progres (memori)

Perbarui centang saat task selesai; satu baris catatan bila ada keputusan yang menyimpang.

- [x] Task 1 Fondasi
- [x] Task 2 Home
- [x] Task 3 Crew
- [x] Task 4 Listen
- [x] Task 5 Segmen
- [x] Task 6 News
- [x] Task 7 About
- [x] Task 8 Login
- [x] Task 9 Pembersihan dan verifikasi

Catatan penyimpangan: `episode-readmore.js` dibuat di Task 4 (bukan Task 5); embed News memakai kolom `video` (kolom `instagram_link` tidak ada); Owl lokal 2.3.4 dipakai ulang di About; task dijalankan berurutan, bukan paralel.
