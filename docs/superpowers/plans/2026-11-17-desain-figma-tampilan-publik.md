# Desain Figma Tampilan Publik Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking. **Setiap subagent yang menulis ke Figma wajib memuat skill `figma:figma-use` dan `figma:figma-generate-design` sebelum memanggil `use_figma`, dan menyertakan `skillNames: "figma-use,figma-generate-design"`.**

**Goal:** Semua halaman publik Spin The Radio FM terdesain di Figma (desktop 1440 dan HP 390) dalam gaya Poster Sonavara, dengan komponen dan variabel yang dipakai ulang, sehingga pemilik bisa menyetujuinya sebelum ada kode.

**Architecture:** Satu file Figma. Halaman `Fondasi` memuat variabel warna, gaya teks, gaya efek, dan komponen. Tiap halaman situs punya halaman Figma sendiri berisi frame Desktop 1440 dan Mobile 390 yang dibangun dari instance komponen. Home v2 yang sudah ada menjadi acuan visual dan dibangun ulang memakai komponen.

**Tech Stack:** Figma (MCP: `use_figma`, `get_screenshot`, `create_session`), Plugin API, font Poppins / Titan One / Shrikhand.

**Spec:** `docs/superpowers/specs/2026-11-17-tampilan-publik-design.md`. Setelah desain disetujui, lanjut ke `docs/superpowers/plans/2026-11-17-tampilan-publik.md` (plan coding, Fase 2).

**File Figma:** `https://www.figma.com/design/vjbfFtKJvevNzEWTKRIKNR` — `fileKey` = `vjbfFtKJvevNzEWTKRIKNR`. Buat `create_session` dulu dan pakai `sessionId`-nya di setiap panggilan.

## Global Constraints

- Palet persis: maroon `#9A134B`, yellow `#FEEA71`, sky `#97D7FF`, green `#A7E268`, pink `#FF7CBB`, orange `#FE6900`, lavender `#BCA4F5`, ink `#2A1740`, cream `#FFF8D6`. Dibuat sebagai **variabel** (koleksi `Spin/Warna`), dan semua fill/stroke terikat variabel, bukan hex mentah.
- Font: Poppins (isi/label; style `Medium`, `SemiBold`, `Bold`, `ExtraBold` — tulis persis seperti ini, bukan `Semi Bold`), Titan One dan Shrikhand (hanya `Regular`).
- Lebar frame: Desktop **1440**, Mobile **390**. Jarak horizontal halaman 64px (desktop) dan 16px (HP).
- Semua kontainer berisi anak yang berhubungan memakai auto layout. Frame halaman diposisikan jauh dari (0,0) dan tidak saling menimpa.
- Gambar dan foto memakai placeholder warna/siluet (bingkai bertanda "Gambar"); jangan menempelkan tangkapan layar UI penuh sebagai isi.
- Nama layer bermakna dan konsisten: `Page / Nama / Desktop 1440`, komponen `Komponen/Nama`.
- **Tanpa** tombol Login di navbar. **Navbar punya kolom pencarian** (`Search`) di tempatnya. **Tanpa** pemutar radio di desain mana pun untuk saat ini.
- Carousel crew harus terbaca sebagai bisa digeser: kartu berikutnya mengintip di tepi, ada panah (desktop) dan penunjuk titik; di HP ada petunjuk geser.
- Setiap tugas menulis hasilnya ke Figma lalu mengembalikan ID node dan mengambil satu screenshot komposisi untuk dicek; perbaiki hanya yang cacat. Warna 0–1 pada Plugin API, `await` setiap Promise, muat font sebelum mengubah teks.
- Jangan mengubah kode Laravel di fase ini.

## Review Focus

Keadaan yang tidak ada di spec tapi mudah terlewat; tiap baris punya frame/varian di task pemiliknya.

1. **Menu HP terbuka** (hamburger ditekan) dan **saran pencarian terbuka** (kotak hasil di bawah search bar, desktop dan HP). (Task 2, 3)
2. **Data sedikit/kosong/banyak:** carousel crew dengan 1 anggota dan 10, daftar tanpa isi ("No news available.", pesan kosong). (Task 3, 5–7)
3. **Judul sangat panjang** pada kartu dan stiker: terbungkus rapi tanpa meluap di 390px. (Task 2)
4. **Form:** keadaan error validasi (About, Login) dan **flash/toast** sukses dan error. (Task 8, 9)
5. **Berita dengan embed Instagram Reel versus berita bergambar** di halaman detail. (Task 7)

---

## Urutan dan paralelisme

Task 1 dan 2 berurutan (fondasi dulu). Task 3 (Home) menyusul karena menetapkan pola navbar/carousel. Task 4–9 tidak berbagi frame sehingga boleh dikerjakan **paralel oleh subagent**, masing-masing di halaman Figma sendiri. Task 10 terakhir.

Tiap subagent paralel: kerjakan hanya di halaman Figma miliknya; jangan mengubah komponen di `Fondasi`. Bila butuh varian baru, laporkan ke koordinator untuk menambahkannya.

## Peta halaman Figma

| Halaman Figma | Isi |
|---|---|
| `Fondasi` | variabel, gaya teks, gaya efek, komponen, papan kondisi (kondisi tombol, search, menu) |
| `Home` | Desktop 1440, Mobile 390, Mobile menu terbuka |
| `Crew` | Desktop, Mobile |
| `Listen` | Desktop, Mobile, Hasil pencarian, saran pencarian |
| `Segmen` | Desktop, Mobile |
| `News` | Daftar (Desktop, Mobile), Kategori (Desktop, Mobile), Detail bergambar dan Detail Reel |
| `About` | Desktop, Mobile, keadaan error form |
| `Login` | Desktop, Mobile, keadaan error |
| `Arsip` | frame v1 dan Home v2 lama |

---

### Task 1: Susun file dan variabel/gaya

**Files:** file Figma saja.

**Interfaces:**
- Produces: koleksi variabel `Spin/Warna` (9 warna di atas, scope: `FRAME_FILL`+`SHAPE_FILL`+`STROKE_COLOR` untuk warna latar/garis; `TEXT_FILL` untuk teks), gaya teks `Sticker/XL 104`, `Sticker/L 60`, `Sticker/M 38`, `Sticker/S 30`, `Tagline Shrikhand 34`, `Heading Poppins ExtraBold 18`, `Body Poppins Medium 16`, `Label Pil 14` (kapital, jarak huruf 16%), `Kecil 12`; gaya efek `Bayangan keras 0/5`, `Bayangan keras 6/6`, `Bayangan stiker`.

- [ ] **Step 1: `create_session`** dengan deskripsi "Fondasi desain publik SPIN".
- [ ] **Step 2: Inspeksi** (`use_figma` baca saja): daftar halaman dan frame yang ada (`Poster` berisi 6 frame: v1 desktop/mobile, v1 mobile berwarna, Home v2 desktop/mobile). Kembalikan ID.
- [ ] **Step 3: Susun halaman.** Ganti nama `Poster` → `Arsip` dan pindahkan semua frame lama ke sana; buat halaman `Fondasi`, `Home`, `Crew`, `Listen`, `Segmen`, `News`, `About`, `Login`. (Memindah node antar halaman: buat ulang bila `appendChild` lintas halaman gagal, jangan menyisakan frame yatim.)
- [ ] **Step 4: Buat variabel, gaya teks, dan gaya efek** persis seperti Interfaces. Kembalikan jumlah variabel (9), gaya teks (9), gaya efek (3).
- [ ] **Step 5: Papan palet** di `Fondasi`: 9 kotak warna berlabel nama dan hex, dan contoh tiap gaya teks. Screenshot dan cek.

---

### Task 2: Komponen

**Files:** halaman Figma `Fondasi`.

**Interfaces:**
- Consumes: variabel dan gaya dari Task 1.
- Produces komponen (nama persis; properti teks diberi nama agar bisa diubah lewat `setProperties`):
  - `Komponen/Pil` — varian `Tone=maroon|yellow|pink|sky`, `Size=L|M`; properti teks `Label`.
  - `Komponen/Stiker` — varian `Size=XL|L|M|S`, `Tone=yellow|sky`; properti teks `Teks`. Lapisan putih + bayangan di belakang, lapisan warna + outline oranye di depan, dengan ruang cukup agar tidak terpotong.
  - `Komponen/Film strip` — varian `Lebar=Desktop|Mobile`; properti teks `Teks`.
  - `Komponen/Kartu program` — properti teks `Judul`, `Subjudul`, `Nomor`, `Label` (default PODCAST); varian `Tone=pink|lav|green|orange`, `Ukuran=Desktop|Mobile`.
  - `Komponen/Kartu crew` — properti teks `Jabatan`, `Nama`; varian `Warna jabatan=yellow|green|sky|orange`, `Ukuran=Desktop|Mobile`; ikon Instagram dan LinkedIn.
  - `Komponen/Search` — varian `Keadaan=Diam|Fokus|Saran terbuka`, `Lebar=Desktop|Mobile`; input bertepi `ink`, ikon kaca pembesar, kotak saran (grup segmen berlabel + butir) pada `Saran terbuka`.
  - `Komponen/Navbar` — varian `Lebar=Desktop|Mobile`, `Menu=Tertutup|Terbuka`, `Aktif=Home|Listen|News|Crew|About`. Desktop: logo, 5 tautan (aktif = pil kuning), `Komponen/Search`. HP: logo, `Komponen/Search` ringkas atau ikon cari, hamburger; `Terbuka` menampilkan daftar tautan bertumpuk dan search penuh. **Tanpa Login.**
  - `Komponen/Page header` — gelombang maroon, `Komponen/Stiker` judul, breadcrumb (properti teks `Crumb 1..3`); varian `Lebar`.
  - `Komponen/Footer` — varian `Lebar`; isi: logo dan deskripsi STRFM, Product (Listen, News, About Us), Social Media (Spotify, Instagram, TikTok, YouTube), Contact (telepon, email, alamat kampus), baris copyright.
  - `Komponen/Carousel kontrol` — panah kiri/kanan (bulat, `ink`, bayangan keras) dan penunjuk titik (`Aktif` 1–5); varian `Lebar`.
  - `Komponen/Toast` — varian `Jenis=Sukses|Error`.
  - `Komponen/Input` — varian `Keadaan=Normal|Fokus|Error`; properti teks `Label`, `Isi`, `Pesan error`.

- [ ] **Step 1: Bangun komponen** dalam beberapa panggilan (satu kelompok per panggilan: pil+stiker+film strip; kartu; search+navbar; page header+footer; kontrol+toast+input). Setiap komponen terikat variabel dan gaya, auto layout, dan diberi `description` singkat.
- [ ] **Step 2: Papan komponen** di `Fondasi`: tata semua varian berlabel. Kembalikan ID komponen/set.
- [ ] **Step 3: Cek** — satu screenshot per papan. Pastikan tidak ada teks terpotong, label varian terbaca, dan stiker panjang ("OUR PODCAST") tidak terpotong.
- [ ] **Step 4: Uji judul panjang** (Review Focus 3): instance `Kartu program` dan `Kartu crew` dengan judul dua baris dan 40 karakter tanpa spasi; pastikan membungkus/tertahan tanpa meluap.

---

### Task 3: Home (dibangun ulang dari komponen)

**Files:** halaman Figma `Home`.

**Interfaces:** Consumes semua komponen Task 2. Produces frame `Home / Desktop 1440`, `Home / Mobile 390`, `Home / Mobile menu terbuka`.

- [ ] **Step 1: Bangun `Home / Desktop 1440`** mengikuti frame acuan Home v2 di `Arsip`: instance `Navbar` (Aktif=Home), hero (gelombang, judul stiker "SPIN THE RADIO", tagline Shrikhand, tombol "Lihat podcast" dan "Listen"; vinyl+polaroid+bintang+halftone), `Film strip`, Our Podcast (4 `Kartu program`, tombol "Lihat semua"), Our Crew sebagai **carousel**: baris `Kartu crew` yang dipotong di tepi kanan sehingga kartu ke-5 mengintip, `Carousel kontrol` (panah dan titik), tombol "Lihat semua", lalu `Footer`. **Tanpa** bar pemutar radio dan tombol "► Putar".
- [ ] **Step 2: Bangun `Home / Mobile 390`**: navbar HP, hero bertumpuk, Our Podcast 2×2, Our Crew carousel (kartu ~1,3 lebar layar, kartu berikut mengintip, titik penunjuk, label kecil "Geser →"), Footer.
- [ ] **Step 3: Bangun `Home / Mobile menu terbuka`**: navbar HP varian `Terbuka` di atas konten yang digelapkan.
- [ ] **Step 4: Cek screenshot** ketiganya; bandingkan dengan Home v2 lama (visual setara, plus carousel dan search). Perbaiki hanya yang cacat.

---

### Task 4: Crew

**Files:** halaman `Crew`. **Isi dari data nyata:** tiap kartu = foto, nama, jabatan, tautan Instagram dan LinkedIn.

- [ ] **Step 1: `Crew / Desktop 1440`:** Navbar (Aktif=Crew), Page header ("Our Crew", crumb Home › Crew), grid 4 kolom `Kartu crew` (3 baris, 12 anggota contoh dengan jabatan: General Manager, Vice General Manager, Secretary, Finance, Head of Podcast, Head of Social Media, Head of PR, dst.), Footer.
- [ ] **Step 2: `Crew / Mobile 390`:** grid 2 kolom.
- [ ] **Step 3: Keadaan kosong** (Review Focus 2): frame kecil `Crew / Kosong` dengan pesan "Belum ada crew." dan hero tetap.
- [ ] **Step 4: Cek screenshot.**

---

### Task 5: Listen (daftar, hasil pencarian, segmen)

**Files:** halaman `Listen` dan `Segmen`. **Isi dari data nyata:** `Listen` = galeri segmen (gambar) + "last Podcast" (kartu episode: audio embed, deskripsi, tombol "Lihat Selengkapnya"); hasil pencarian = hanya "Result Podcast"; `Segmen` = sampul segmen + judul + daftar episode.

- [ ] **Step 1: `Listen / Desktop 1440` dan `Mobile 390`:** Navbar (Aktif=Listen), Page header, judul "Our Segment Podcast" dengan grid `Kartu program` (4 kolom / 2 kolom HP), judul "Last Podcast" dengan kartu episode (pemutar audio placeholder berbentuk bar bergelombang, deskripsi terpotong 200 karakter + pil "Lihat Selengkapnya"), Footer.
- [ ] **Step 2: `Listen / Hasil pencarian` (desktop dan HP):** hanya "Result Podcast", plus keadaan `Search` Saran terbuka pada navbar di frame terpisah `Listen / Saran pencarian`.
- [ ] **Step 3: `Segmen / Desktop 1440` dan `Mobile 390`:** Page header (crumb Home › Listen › judul), sampul besar bergaya polaroid + judul stiker + kalimat pengantar, daftar kartu episode, Footer. Tambah `Segmen / Kosong` (tanpa episode).
- [ ] **Step 4: Cek screenshot** setiap frame.

---

### Task 6: News (daftar dan kategori)

**Files:** halaman `News`. **Isi dari data nyata:** daftar = nav kategori (pil) + "Top news" (1 besar + 4 kecil bertumpuk-overlay judul dan tanggal) + blok per kategori (3 berita + kartu "View More") ; kategori = judul kategori + grid kartu berita (gambar, judul, beberapa baris deskripsi, "Read More", tanggal). Sidebar "Tags" lama berisi tautan kosong: **diganti** pil kategori (keputusan penulis, tandai di laporan).

- [ ] **Step 1: `News / Daftar Desktop 1440` dan `Mobile 390`:** Navbar (Aktif=News), Page header, pil kategori (Campus Buzz dan kategori lain; aktif disorot), mosaik Top news, 4 blok kategori (2×2 desktop, bertumpuk HP), Footer.
- [ ] **Step 2: `News / Kategori Desktop` dan `Mobile`:** pil kategori dengan kategori aktif, judul kategori sebagai stiker, grid 3 kolom / 1 kolom kartu berita, Footer.
- [ ] **Step 3: `News / Kosong`:** pesan "No news available."
- [ ] **Step 4: Cek screenshot.**

---

### Task 7: Detail berita

**Files:** halaman `News`. **Isi:** gambar **atau** embed Instagram Reel (kolom kiri), judul, tanggal, beberapa paragraf deskripsi (kolom kanan); HP bertumpuk.

- [ ] **Step 1: `News / Detail gambar` Desktop dan Mobile:** Navbar, pil kategori, Page header (crumb Home › News › judul), gambar kiri 6/12, teks kanan 6/12, Footer.
- [ ] **Step 2: `News / Detail Reel` Desktop dan Mobile:** sama, tapi kolom kiri berisi kerangka embed Reel (bingkai ber-rasio 9:16 dengan ikon Instagram dan tulisan "View this post on Instagram"). Jangan memakai kode embed asli.
- [ ] **Step 3: Cek screenshot.**

---

### Task 8: About Us

**Files:** halaman `About`. **Isi dari data nyata:** kartu "Kabinet Sonavara" (gambar cover, tiga paragraf makna, Visi 1 butir, Misi 5 butir bernomor); "Find Us & Reach Out" (peta Google di kiri, form Contact Us di kanan: Full Name, Email, Subject, Message, tombol Send); "Our Satisfied Partners" (logo sponsor bergulir otomatis).

- [ ] **Step 1: `About / Desktop 1440`:** Navbar (Aktif=About), Page header, kartu Kabinet Sonavara (gaya poster, judul stiker), bagian peta + form memakai `Komponen/Input` dan `Pil`, bagian sponsor sebagai baris logo placeholder dengan petunjuk gulir otomatis, Footer.
- [ ] **Step 2: `About / Mobile 390`.**
- [ ] **Step 3: `About / Form error`:** form dengan keempat `Input` berkeadaan Error (pesan validasi) dan `Toast` Error. Tambah `Toast` Sukses di frame yang sama (Review Focus 4).
- [ ] **Step 4: Cek screenshot.**

---

### Task 9: Login

**Files:** halaman `Login`. **Isi dari data nyata:** gambar/logo di samping, judul LOGIN, field Username dan Password, tombol Login, tautan "Return Home". Catatan: tombol Login dihapus dari navbar, jadi halaman ini hanya dibuka lewat alamat `/login`.

- [ ] **Step 1: `Login / Desktop 1440`:** Navbar (tanpa Aktif), kartu form dua kolom (logo/vinyl di kiri, form di kanan), Footer.
- [ ] **Step 2: `Login / Mobile 390`:** satu kolom.
- [ ] **Step 3: `Login / Error`:** `Input` Error dan `Toast` Error "login gagal".
- [ ] **Step 4: Cek screenshot.**

---

### Task 10: Tinjau dan serah-terima (setelah Task 3–9)

**Files:** file Figma; `docs/superpowers/plans/2026-11-17-desain-figma-tampilan-publik.md` (centang), `docs/superpowers/plans/2026-11-17-tampilan-publik.md` (sesuaikan), memori proyek.

- [ ] **Step 1: Audit struktur** (`use_figma` baca saja): untuk setiap frame halaman, jumlah node per tipe, jumlah instance komponen, jumlah fill/stroke yang tidak terikat variabel (harus mendekati 0 untuk warna palet), dan tidak ada gambar raster penuh-UI. Laporkan.
- [ ] **Step 2: Papan ringkasan:** satu halaman `Ringkasan` berisi tautan antar frame (daftar frame per halaman) dan daftar keputusan penulis (sidebar Tags diganti pil kategori, Login tidak ada di navbar, pemutar radio ditunda, carousel crew, font pendekatan).
- [ ] **Step 3: Minta pemilik meninjau** link file dan setiap halaman; catat revisi.
- [ ] **Step 4: Setelah disetujui**, perbarui plan coding dan memori proyek bila ada perubahan, lalu mulai Fase 2.

---

## Catatan progres (memori)

Status 2026-11-17: Task 1-10 selesai dan diperiksa lewat screenshot. Menunggu tinjauan pemilik atas file Figma. Halaman `Ringkasan` (frame 35:3166) memuat daftar frame, keputusan, dan celah komponen.

- [x] Task 1 Susun file dan variabel/gaya
- [x] Task 2 Komponen (ditambah varian Kartu program/Kartu crew Mobile 2 kolom, Pil kategori, Navbar Aktif=Tidak ada)
- [x] Task 3 Home
- [x] Task 4 Crew
- [x] Task 5 Listen dan Segmen
- [x] Task 6 News daftar dan kategori
- [x] Task 7 Detail berita
- [x] Task 8 About
- [x] Task 9 Login
- [x] Task 10 Tinjau dan serah-terima (Step 3 minta pemilik meninjau: BELUM; Step 4 setelah disetujui: BELUM)
