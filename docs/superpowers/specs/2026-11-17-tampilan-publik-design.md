# Desain: tampilan publik gaya Poster Sonavara

Sumber desain visual: file Figma <https://www.figma.com/design/vjbfFtKJvevNzEWTKRIKNR> (frame **Home v2 / Desktop 1440** dan **Home v2 / Mobile 390**). Referensi gaya: feeds Instagram Kabinet Gen 7 (Sonavara).

## Tujuan dan alasan

Situs publik (pengunjung tanpa login) terasa generik: navbar Bootstrap hitam bawaan, hero foto blur, tombol biru standar, latar gradien abu-abu. Pemilik ingin tampilan yang terasa seperti poster dan feeds Spin The Radio FM. Alasan utama: identitas, bukan fungsi.

## Cakupan

Semua halaman publik: `/home`, `/crew`, `/listen`, `/listen/content/{id}`, `/listen/search`, `/news`, `/news/category/{category}`, `/news/details/{id}`, `/aboutus`, `/login`.

## Bukan tujuan

- Tidak mengubah route, controller, model, atau data.
- Tidak menyentuh dashboard/admin (Tailwind, AdminLTE).
- Tidak menambah dependensi. Tidak ada Vite/npm untuk halaman publik; CSS dan JS tetap berupa berkas statis di `public/assets`.
- Bukan "gaya penuh" feeds: tidak ada latar ilustrasi penuh, tumpukan stiker, atau foto di bingkai film. Dekorasi hanya di hero dan pemisah section.

## Anti-tujuan

Halaman yang indah tapi sulit dibaca di HP, scroll horizontal di 390px, atau fungsi yang hilang (pencarian podcast, pemutar radio, form kontak, flash message).

## Keputusan pemilik (dari percakapan)

- Layout dari Figma disukai; warna memakai palet resmi dari feeds.
- Tingkat gaya: **sedang** (palet resmi, judul stiker retro, tombol pil, kartu bergaya PROGRAM; dekorasi hanya di hero dan pemisah).
- Cara membangun: layout Blade bersama + satu CSS baru, Bootstrap tetap dipakai untuk grid dan collapse.

## Palet resmi (dari `kabinet.png`)

| Nama | Hex | Pakai untuk |
|---|---|---|
| maroon | `#9A134B` | navbar, footer, strip label kartu, tombol utama, judul di atas terang |
| yellow | `#FEEA71` | isi judul stiker, latar hero, teks di atas maroon |
| sky | `#97D7FF` | latar section podcast, tagline, tombol Login |
| green | `#A7E268` | aksen (label, placeholder) |
| pink | `#FF7CBB` | tombol sekunder, tombol play |
| orange | `#FE6900` | outline judul stiker, strip film, bintang |
| lavender | `#BCA4F5` | latar section crew |
| ink (turunan) | `#2A1740` | border, bayangan keras, teks utama |
| cream (turunan) | `#FFF8D6` | latar halaman |

`ink` dan `cream` bukan dari feeds; keputusan penulis desain agar teks dan border terbaca.

## Tipografi

Poppins (isi, label), Titan One (judul stiker), Shrikhand (tagline dan nama jabatan, aksen miring ala "Meet The Team"). Ketiganya dari Google Fonts. Font asli feeds belum diketahui; Titan One dan Shrikhand adalah pendekatan. Cek lisensi bila font asli dipakai.

## Pola tampilan

- **Judul stiker:** isi kuning, outline oranye, lapisan putih dan bayangan keras di belakang.
- **Tombol pil:** pil penuh, border `ink` 3px, bayangan `ink` 0 5px tanpa blur, teks kapital berjarak.
- **Kartu program/podcast:** strip maroon vertikal bertulisan huruf bertumpuk, bingkai gambar kuning, baris judul dengan nomor bulat maroon.
- **Kartu crew:** foto dengan nama jabatan bergaya script di atasnya, nama di bar putih bawah.
- **Film strip:** pita `ink` berlubang di atas dan bawah, teks berjalan kuning; pemisah hero dan section pertama.
- **Dekorasi hero:** gelombang maroon di bawah navbar, vinyl dan polaroid, bintang bergerigi, titik halftone.
- **Section:** Our Podcast = gradien sky ke oranye muda; Our Crew = gradien lavender ke pink.

## Pendekatan yang dipertimbangkan

1. **Layout bersama + satu CSS baru, Bootstrap tetap (dipilih).** Risiko terkecil; JS yang ada tidak diubah perilakunya.
2. Pindah ke Tailwind lewat Vite seperti admin. Ditolak: semua markup dan JS publik ditulis ulang untuk urusan tampilan.
3. Hanya menimpa CSS lama. Ditolak: 9 berkas tetap menduplikasi head dan script.

## Ralat pemilik (2026-11-17)

- Navbar: **tombol Login dihapus, diganti search bar**. Halaman login hanya terbuka lewat alamat `/login`.
- **Pemutar radio dihapus dulu** dari desain dan kode.
- **Carousel crew tetap bisa digeser atau di-tap** (bukan statis): kartu berikut mengintip, panah di desktop, penunjuk titik; di HP geser sentuh.
- Pekerjaan dibagi dua fase: **Fase 1 desain Figma** (`plans/2026-11-17-desain-figma-tampilan-publik.md`), lalu **Fase 2 kode** (`plans/2026-11-17-tampilan-publik.md`) setelah Figma disetujui.

## Pilihan penulis (disetujui pemilik, kecuali dicatat)

- Hanya Home yang sudah ada di Figma; halaman lain disusun dari komponen yang sama dan perlu direview pemilik.
- Pencarian tetap di navbar (sebagai search bar).
- Branch kode: `tampilan-publik` dari HEAD saat ini.
- Font Awesome 4.7 dihapus; hanya 6.7.2.
- Sidebar "Tags" di halaman News (tautan kosong) diganti pil kategori. Belum ditinjau pemilik.
