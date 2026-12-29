# Landing & Halaman Publik Statis (mengikuti career.astra.co.id)

Tujuan: landing page `/` dan halaman publik lain (lowongan, detail lowongan, program kami, pusat bantuan) tampil **persis** seperti referensi Astra Career, dengan warna brand diganti teal Azra `#007774` dan seluruh teks/logo Astra diganti Azra. **Fase sekarang: statis dulu** (data contoh/hardcode, belum wiring ke DB).

Referensi visual: Save-Page dump `career.astra.co.id` (folder `referensi/` sudah dihapus setelah aset diekstrak). Aset ada di `public/images/landing/`, font Inter di `public/fonts/inter/`, CSS gabungan di `public/css/azra-landing.css`.

## Aturan
- Warna: biru Astra `#005baa` → teal `#007774`; hover `#01447f` → `#00524f`; aksen Ant `#1890ff/#40a9ff/#096dd9` → `#0d9488/#14b8a6/#0f766e`; tint biru muda (`rgb(234,240,249)`, `rgb(243,246,254)`, `rgb(204,218,231)`) → tint teal (`rgb(232,245,244)`, `rgb(238,247,246)`, `rgb(196,226,224)`).
- Teks: `Astra` → `Azra`, `ASTRA` → `AZRA`, `PT ASTRA INTERNATIONAL TBK.` → `RS AZRA`, `Perusahaan Grup Astra` → `RS Azra`.
- Logo topbar: `public/images/logo.png`. Grid "Kesempatan berkarir" (96 tile): logo Azra + nama unit RS Azra.
- Tidak ada elemen floating (badge Virtue dihapus).
- Tanpa dependency baru.

## Rute
| URL | Nama | View |
| --- | --- | --- |
| `/` | `home` | `career/landing.blade.php` |
| `/lowongan-kerja` | `lowongan-kerja.index` | `career/lowongan.blade.php` |
| `/lowongan-kerja/{slug}` | `lowongan-kerja.show` | `career/lowongan-detail.blade.php` |
| `/program-kami` | `program.index` | `career/program-kami.blade.php` |
| `/pusat-bantuan` | `bantuan.index` | `career/pusat-bantuan.blade.php` |

Catatan: `/lowongan` sudah dipakai rute admin (`lowongan.index`), jadi halaman publik memakai `/lowongan-kerja`. Rute dinamis lama (`/karier`, `/karier/{slug}`) tetap ada.

Semua halaman memakai layout bersama `resources/views/career/layouts/astra.blade.php` (side menu, topbar, footer, meta SEO) dengan parameter `$active` = `home|lowongan|program|bantuan`.

## Checklist
- [x] 0. Ekstrak aset (178 gambar) ke `public/images/landing/`, dekorasi CSS ke `public/images/landing/deco/`, font Inter ke `public/fonts/inter/`
- [x] 1. `public/css/azra-landing.css` — prune CSS referensi (hanya rule yang match, gabungan 5 halaman) + recolor ke teal + font-face Inter
- [x] 2. Landing `/` statis: `resources/views/career/landing.blade.php`, `CareerController@landing`, route `home`
- [x] 3. Navbar + topbar sticky, logo Azra, menu: Beranda, Lowongan, Program Kami, Pusat Bantuan, Daftar/Masuk, ID/EN (Agenda, Berita dan Artikel, Tentang Kami dihapus)
- [x] 4. Landing: **search menyatu** — input pencarian + select "Semua Perusahaan" dalam satu baris form (submit ke `/lowongan-kerja?q=`)
- [x] 5. Landing: **sticky search bar** muncul saat scroll melewati section pencarian (`IntersectionObserver` → `.azra-sticky-search.is-visible`)
- [x] 6. Hapus floating badge (`ksPmHp`)
- [x] 7. Halaman **Lowongan** statis (`/lowongan-kerja`) — banner + bar filter (search + 3 select) + grid kartu 3 kolom + pagination, 12 data contoh
- [x] 8. Halaman **Detail Lowongan** statis (`/lowongan-kerja/{slug}`) — kartu info, breadcrumb, deskripsi + persyaratan, aside "Tentang Perusahaan", "Pekerjaan terkait"
- [x] 9. Halaman **Program Kami** statis (`/program-kami`) — 4 kartu program + CTA FAQ
- [x] 10. Halaman **Pusat Bantuan** statis (`/pusat-bantuan`) — search + 2 kartu topik + accordion FAQ + CTA Hubungi Kami
- [x] 11. Layout bersama `career/layouts/astra.blade.php` + `$active` untuk menandai menu aktif
- [x] 12. Semua link navbar mengarah ke route lokal (bukan `career.astra.co.id`)
- [x] 13. QA: cek visual 1440px (Playwright, tanpa console error / request gagal), `pint --dirty`, `php artisan view:clear`
- [x] 14. Menu & section **Agenda**, **Berita & Artikel**, **Tentang Kami** dihapus (dari navbar, side menu, dan landing)
- [ ] 15. (Fase 2) Wiring data: lowongan dari DB, agenda/berita/program dari SiteSetting atau tabel konten

## Catatan teknis
- CSS referensi memakai hashed class styled-components (`.gDUXmZ`, `.kdubZE`, `.hnUkJn`, dst). Jangan rename — markup & CSS harus berpasangan.
- Slider statis: track tidak digeser JS, panah/dots hanya visual.
- Accordion FAQ di Pusat Bantuan masih markup statis (belum ada toggle JS).
- `php artisan test` gagal karena PHP tanpa driver sqlite (pre-existing), bukan karena perubahan ini.
