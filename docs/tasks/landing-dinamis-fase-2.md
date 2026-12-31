# Landing Dinamis Fase 2 — wiring konten publik ke DB + menu admin

Lanjutan dari `landing-publik-statis.md` (butir 15 yang belum dikerjakan). Fase 1 membuat
landing `/` dan halaman publik tampil persis referensi Astra Career, **masih statis**.
Dokumen ini adalah plan menjadikan seluruh konten publik dinamis dan bisa diubah HR dari
admin, **tanpa menyentuh kode**.

## 0. Hasil audit (kondisi sekarang)

### 0.1 Halaman publik

| URL | Route | View | Layout | Status |
| --- | --- | --- | --- | --- |
| `/` | `home` | `career/landing.blade.php` (1075 baris) | `x-layouts.career` | **Statis.** Hanya `totalRoles` + dropdown unit yang dinamis; hero, 4 slide "Mengapa Azra?", galeri aktivitas/event (8 foto `placeholder.svg`), video, dan grid unit (~600 baris tile diulang) semuanya hardcode. Tombol play video & panah slider mati. |
| `/lowongan-kerja` | `lowongan-kerja.index` | `career/lowongan.blade.php` (905 baris) | `x-layouts.career` | **Statis palsu.** Controller mengisi `total=173, shown=12` hardcode (`CareerController.php:56-57`); 12 kartu contoh di blade; form filter GET tapi controller mengabaikan query; pagination `href="#"`. |
| `/lowongan-kerja/{slug}` | `lowongan-kerja.show` | `career/lowongan-detail.blade.php` (450 baris) | `x-layouts.career` | **Statis palsu.** Selalu menampilkan "Perawat ICU" apa pun slug-nya; tombol Lamar/Bagikan mati; "Pekerjaan terkait" menunjuk slug keliru (`pemberdaya-muda`). |
| `/program-kami` | `program.index` | `career/program-kami.blade.php` | `x-layouts.career` | **Statis.** 4 kartu program hardcode, foto placeholder, tombol "Kunjungi FAQ" mati (tidak ada link). |
| `/pusat-bantuan` | `bantuan.index` | `career/pusat-bantuan.blade.php` | `x-layouts.career` | **Statis.** Form search tidak berfungsi (controller mengabaikan `q`); 2 kartu topik + 5 pertanyaan hardcode; accordion tanpa badan jawaban & tanpa JS toggle; CTA ke `rsazra.co.id`. |
| `/karier` | `karier.index` | `career/index.blade.php` | `x-layouts.public` | **Sudah dinamis.** Vacancy published + belum lewat tenggat + punya flyer (`scopePubliclyListed`), filter unit/jenis, pagination, SEO dari SiteSetting. |
| `/karier/{slug}` | `karier.show` | `career/show.blade.php` | `x-layouts.public` | **Sudah dinamis.** Deskripsi/kualifikasi/tenggat dari DB, schema JobPosting, tombol Lamar ke `karier.lamar`. |
| `/karier/{slug}/lamar` | `karier.lamar` | `career/apply.blade.php` | `x-layouts.public` | Dinamis (tidak berubah di plan ini). |

Masalah arsitektur utama: **ada dua halaman daftar lowongan** (`/lowongan-kerja` kulit Astra
yang statis vs `/karier` kulit publik yang dinamis) dan **dua detail**. Search di landing
mengarah ke `/lowongan-kerja?q=` yang tidak mengolah query — jadi fungsinya putus.
Lihat keputusan di §1.

### 0.2 Layout & menu publik

- `x-layouts.career` (dipakai 4 halaman Astra): menu topbar & side-menu
  Beranda/Lowongan/Program Kami/Pusat Bantuan **hardcode**; "Masuk" dan "Daftar" sama-sama
  ke `login`; tombol bahasa ID/EN mati; side-menu profil/riwayat/ubah sandi/2FA/keluar
  berupa `<button>` mati tanpa cek auth; footer: ikon X & LinkedIn ke `#`, "Syarat dan
  Ketentuan" ke `#`, tahun `2026` hardcode.
- `x-layouts.public` (dipakai `/karier*`): kontak (telepon/WA/email/alamat) **sudah dari
  SiteSetting**; tapi nav hanya "Lowongan + Tentang Kami (eksternal)", tagline
  `"Cepat, Ramah, Berkualitas"`, link & sosmed footer hardcode.

### 0.3 Fondasi yang sudah ada (dipakai ulang, jangan buat baru)

- Tabel `site_settings` (key-value, `SiteSetting::get()` cache `rememberForever` + `flush()`)
  dengan key saat ini: `hero_eyebrow`, `hero_title`, `hero_lede`, `seo_title`,
  `seo_description`, `kontak_telepon`, `kontak_wa_nomor`, `kontak_wa_label`, `kontak_email`,
  `kontak_alamat`. Whitelist validasi di `UpdateSiteSettingRequest`.
- Token dinamis SEO `{jumlah_posisi}`, `{jumlah_unit}`, `{lowongan_terbaru}` via `CareerSeo`.
  **Catatan:** key hero/SEO ini baru dipakai halaman `/karier` (`CareerController@index`);
  method `landing()` menghitungnya hanya untuk meta description — hero landing tetap hardcode.
- Permission `menu.tampilan` + `SiteSettingPolicy` + route `/pengaturan/tampilan`
  (hanya HR Admin secara default), menu sidebar "Tampilan Landing Page" di
  `x-layouts.app`, halaman `site-settings/edit.blade.php` (satu form panjang, belum ada tab).
  Update hanya menimpa key yang **sudah ada** (`SiteSettingController@update`), jadi key
  baru wajib didaftarkan lewat migration `updateOrInsert` seperti pola sebelumnya.
- CMS lowongan sudah lengkap di admin (Template Lowongan → terbitkan Vacancy, flyer,
  slug, SEO per lowongan). Upload gambar memakai pola `store('flyers','public')` +
  hapus file lama (`VacancyController`) — pola yang sama untuk gambar konten baru.
- `units` hanya punya kolom `nama` — belum ada logo/deskripsi/urutan untuk grid landing.
- Test yang sudah ada: `PublicCareerPageTest`, `SiteSettingTest` (hanya mencakup
  `/karier*` dan pengaturan; **belum ada satu pun test untuk `/`, `/lowongan-kerja`,
  `/program-kami`, `/pusat-bantuan`**).

### 0.4 Menu admin saat ini (`x-layouts.app`, semua digerbang `@permission('menu.*')`)

Beranda · Lowongan Kerja · Template Lowongan · Template Alur Kerja · Template Wawancara ·
Template Email · Template Bank Soal · Karyawan · Unit · Akun Pengguna · Peran ·
Tampilan Landing Page · Hak Akses · Laporan · Log Audit.
Plan ini menambah submenu baru di bawah grup "Konten Publik" (§3), tanpa mengubah menu lain.

## 1. Keputusan yang perlu dikonfirmasi sebelum koding

1. **Konsolidasi lowongan (disarankan: satu data, satu URL kanonis).**
   - **Opsi A (rekomendasi):** `/lowongan-kerja` + detailnya menjadi satu-satunya halaman
     publik berkulit Astra, diisi dari data yang sama dengan `/karier` hari ini.
     `/karier` → 301 ke `/lowongan-kerja`, `/karier/{slug}` → halaman detail baru
     (atau sebaliknya pertahankan `/karier/{slug}` sebagai detail kanonis dan
     `/lowongan-kerja/{slug}` me-redirect ke sana). Alur lamar `karier.lamar` tidak berubah.
   - **Opsi B:** `/lowongan-kerja` di-301 ke `/karier` dan kulit Astra hanya untuk
     landing/program/bantuan. Lebih sedikit kerja, tapi daftar lowongan tidak lagi
     berkulit Astra.
   - Opsi C (dua-duanya hidup) tidak disarankan: dobel maintenance + duplikasi SEO.
2. **Filter di `/lowongan-kerja`:** filter statis saat ini (unit berupa string,
   "fungsi" Keperawatan/dsb., "jenjang" Mahasiswa/Lulusan Baru/Profesional) tidak punya
   padanan di model Vacancy (yang ada: `unit_id`, `jenis_pekerjaan` enum 4 nilai,
   `lulusan` enum pendidikan). Rekomendasi: samakan dengan `/karier` —
   `q` + `unit[]` + `type[]` — dan hapus filter fungsi/jenjang.
3. **Layout ganda:** pertahankan `x-layouts.career` dan `x-layouts.public` berdampingan
   (rekomendasi jangka pendek), atau satukan. Plan ini mengasumsikan dipertahankan
   supaya perubahan kecil; kontak/footer di keduanya membaca dari SiteSetting yang sama.
4. **Bahasa ID/EN & "Daftar":** hapus tombol bahasa dan menu Daftar (tidak ada route
   register), atau biarkan sebagai proyek i18n terpisah. Rekomendasi: hapus.
5. **Alamat perusahaan** bertentangan: detail statis menulis "Jl. Raya Syehk Nawawi …,
   Tangerang" sedangkan `kontak_alamat` = "Jl. Pintu Air No.1, Sempur, Bogor …".
   Pada wiring, pakai `kontak_alamat` agar satu sumber kebenaran.

## 2. Model data usulan

Prinsip mengikuti pola existing: tabel eksplisit per jenis konten (seperti `units`,
`vacancies`), bukan CMS generik. Konten berulang → tabel; teks tunggal → `site_settings`.

### 2.1 Tabel baru

```text
programs                      -- Program Kami + galeri Aktivitas/Event di landing
  id, judul, slug (unique), kategori enum(program, activity, event),
  ringkasan (text nullable), konten (text), gambar_path (nullable),
  alt_text (nullable), link_url (nullable), urutan (int), is_active (bool), timestamps

landing_highlights            -- slide "Mengapa Azra?"
  id, judul, konten (text), gambar_1_path (nullable), gambar_2_path, gambar_3_path,
  urutan (int), is_active (bool), timestamps

faq_categories
  id, nama, urutan (int), is_active (bool), timestamps

faqs                          -- Pusat Bantuan
  id, faq_category_id (FK), pertanyaan, jawaban (text),
  is_popular (bool, untuk "paling sering ditanyakan"), urutan (int), is_active (bool), timestamps
```

### 2.2 Perubahan tabel existing

- `units`: tambah `logo_path` (nullable), `deskripsi` (nullable),
  `urutan` (int, default 0). Dipakai loop grid "Kesempatan berkarir" di landing
  (data $units sebenarnya sudah dikirim `landing()` tetapi tidak dipakai untuk grid).
  Logo kosong → fallback `/images/logo.png` (tampilan sekarang).

### 2.3 Key `site_settings` baru (didaftarkan via migration `updateOrInsert`, pola lama)

| Kelompok | Key baru | Dipakai di |
| --- | --- | --- |
| Hero landing | `landing_hero_title`, `landing_hero_subtitle`, `landing_hero_image` (path) | banner atas `/` (sekarang hardcode "Mari Membangun Masa Depan Bersama") |
| Video landing | `landing_video_title`, `landing_video_description`, `landing_video_thumbnail` (path), `landing_video_url` (URL embed YouTube, nullable) | seksi "Mulailah Kariermu Bersama Azra!" |
| CTA landing | `landing_activity_title`, `landing_activity_description`, `landing_event_title`, `landing_event_description` | dua seksi galeri; link "Lihat Selengkapnya" → `program.index` |
| Hero banner | `lowongan_banner_title`, `lowongan_banner_description`, `program_banner_title`, `program_banner_description`, `bantuan_banner_title`, `bantuan_banner_description` | banner 3 halaman |
| SEO per halaman | `lowongan_seo_title`, `lowongan_seo_description`, `program_seo_title`, `program_seo_description`, `bantuan_seo_title`, `bantuan_seo_description` | meta tiap halaman (token `{jumlah_posisi}` dsb. tetap didukung `CareerSeo`) |
| Footer/layout | `sosmed_instagram`, `sosmed_facebook`, `sosmed_youtube`, `sosmed_x`, `sosmed_linkedin`, `footer_syarat_url`, `footer_privasi_url` | footer `x-layouts.career` + samakan di `x-layouts.public` |

Nilai awal semua key & baris tabel baru = **konten hardcode saat ini** (4 slide Mengapa
Azra, 4 kartu aktivitas, 4 kartu event, 4 program, 2 kategori, 5 FAQ) lewat seeder,
agar tampilan tidak berubah sama sekali setelah wiring. Foto `placeholder.svg` tetap
menjadi fallback bila `gambar_path` kosong.

### 2.4 Upload gambar untuk setting

`site_settings.value` hanya teks; path gambar disimpan sebagai value. Tambah endpoint
upload khusus (mis. `PUT /pengaturan/tampilan/media`) yang meniru pola flyer:
`store('landing', 'public')`, hapus file lama, lalu `SiteSetting::flush()`.
Validasi: image, mimes webp/jpg/png/svg sesuai aset existing, max ~2 MB.

## 3. Menu & halaman admin baru

Sidebar `x-layouts.app` saat ini datar. Menu "Tampilan Landing Page" dipertahankan,
ditambah grup **"Konten Publik"** berisi:

| Submenu | Route usulan | Controller | Isi |
| --- | --- | --- | --- |
| Tampilan Landing Page (existing) | `pengaturan-tampilan.edit` | `SiteSettingController` | Dipecah jadi tab: Hero & SEO Karier · Landing · Lowongan · Program · Bantuan · Kontak & Footer · Media. Tab = `<details>`/anchor sederhana, satu form `PUT` seperti sekarang. |
| Mengapa Azra | `/pengaturan/mengapa-azra` | `LandingHighlightController` | CRUD highlight: judul, konten, 3 upload gambar, urutan, aktif. |
| Program & Aktivitas | `/pengaturan/program` | `ProgramController` | CRUD program per kategori; dipakai halaman Program Kami + dua galeri landing. Field: judul, kategori, ringkasan, konten, gambar, link, urutan, aktif. |
| Kategori FAQ | `/pengaturan/kategori-faq` | `FaqCategoryController` | CRUD kategori (nama, urutan, aktif). |
| FAQ Pusat Bantuan | `/pengaturan/faq` | `FaqController` | CRUD FAQ per kategori + toggle "populer", urutan, aktif. |

Pola CRUD mengikuti controller existing (`UnitController`): index dengan pencarian
sederhana, form create/edit, validasi FormRequest, tombol aktif/nonaktif, tombol
"Lihat Halaman" ke route publik terkait, flash `status`. Urutan cukup field angka
`urutan` (hindari dependency drag-drop baru). Setiap perubahan konten wajib
`Cache` flush (kunci baru: `landing_highlights`, `programs_{kategori}`, `faqs` — atau
query langsung tanpa cache karena tabel kecil; putuskan saat implementasi dan uji
jumlah query seperti `test_career_index_query_count_is_bounded`).

Permission baru di `app/Support/Permissions.php` (catalog + group "Konten Publik"),
default hanya HR Admin mengikuti pola `menu.tampilan`:
`menu.highlights`, `highlight.view/create/update/delete`,
`menu.programs`, `program.view/create/update/delete`,
`menu.faqs`, `faq.view/create/update/delete`, `faq-category.view/create/update/delete`.
Route digerbang `permission:` seperti route peran/audit-log existing.
**Verifikasi saat implementasi:** apakah menambah catalog otomatis memberi permission
ke role HR Admin existing (via `PermissionSeeder`), atau perlu migration grant khusus —
cek `PermissionSeeder`/`RolePermissionController` sebelum mengandalkan seeder.

Audit: `SiteSettingController` saat ini **tidak** menulis `AuditLog`. Untuk konten
publik baru, ikuti pola audit yang sudah dipakai modul lain (cek observer/service
existing saat koding) agar perubahan konten terekam di Log Audit.

## 4. Wiring frontend per halaman

### 4.1 `x-layouts.career` (fondasi semua)

- Menu topbar & side-menu: tetap 4 route bernama (`home`, `lowongan-kerja.index`,
  `program.index`, `bantuan.index`) dengan state aktif existing; "Daftar" dihapus,
  ID/EN dihapus (sesuai keputusan §1.4). Side-menu bawah (Profil/Riwayat/Ubah Sandi/
  2FA/Keluar): tampil hanya bila `@auth` dan menaut ke route yang sudah ada
  (`profile.edit`, `password.change`, `logout`); bila guest, blok ini disembunyikan.
- Footer: URL sosmed & syarat/privasi dari key baru §2.3 (fallback ke URL sekarang),
  tahun dari `date('Y')`. Samakan sumber yang sama di `x-layouts.public` (link footer
  & sosmed di sana juga dibaca dari key yang sama; kontak memang sudah dari setting).
- Logo & favicon tetap aset existing.

### 4.2 Landing `/`

- Hero: judul/subtitle/gambar dari setting §2.3. Angka `(totalRoles)`, dropdown unit,
  dan submit search sudah dinamis — arahkan submit ke route daftar lowongan final (§1.1).
- "Mengapa Azra?": `@foreach landing_highlights aktif urut urutan`; markup slider &
  hashed class **tidak diubah** (CSS styled-components harus berpasangan). Nav panah/
  progress yang sekarang mati: aktifkan dengan JS vanilla kecil mengikuti pola
  `sticky-search` existing, atau biarkan statis bila keputusan §1 berbeda.
- Video: judul/deskripsi/thumbnail dari setting; tombol play membuka embed
  `landing_video_url` (modal sederhana) atau menaut ke URL bila diisi.
- Aktivitas & Event: loop `programs` per kategori (`activity`, `event`), caption dari
  judul, gambar dari `gambar_path` (fallback placeholder). Link CTA → `program.index`.
- Grid unit: loop `$units` (chunk untuk baris marquee existing), logo dari
  `units.logo_path` fallback `/images/logo.png`, nama unit, dan tautan ke daftar
  lowongan terfilter `?unit[]={id}`. Grid statis ±600 baris dihapus.

### 4.3 Lowongan `/lowongan-kerja` (+ detail)

- Controller memakai query yang sama dengan `CareerController@index`:
  `publiclyListed()`, filter `q` (judul, escape `LIKE` seperti existing),
  `unit[]`, `type[]`, urut `COALESCE(published_at, created_at) DESC`, `paginate(9)`
  (grid 3 kolom). `total` dihitung dari query, bukan hardcode 173.
- Kartu lowongan diekstrak jadi satu partial/component Blade dipakai ulang oleh
  daftar dan "Pekerjaan terkait" (sekarang markup kartu ditulis 12× + 3×).
  Isi kartu: judul, unit, jenis pekerjaan, lulusan, tenggat — semua dari `Vacancy`.
  Tombol: Lihat Detail → detail kanonis; Lamar → `karier.lamar`.
  Tombol share: `navigator.share` bila tersedia, fallback salin URL (JS kecil).
  Switch "sesuai profil" dihapus (tidak ada profil publik) kecuali ada rencana akun kandidat.
- Detail: lookup `Vacancy` by slug + `publiclyListed`, selain itu 404 (mengikuti
  semantik `show()` existing). Deskripsi dari `deskripsi_pekerjaan`, persyaratan dari
  `kualifikasi`, aside "Tentang Perusahaan" dari `kontak_*`, terkait = unit/lulusan
  sama selain diri sendiri, maks 3. Tambahkan schema JobPosting seperti `show.blade.php`
  bila detail ini yang jadi kanonis.
- SEO: title/description dari setting per halaman §2.3 (+ token), halaman terfilter
  `noindex,follow` seperti `/karier` existing.

### 4.4 Program Kami `/program-kami`

- Banner dari setting; loop `programs` kategori `program` urut `urutan`
  (layout kiri-kanan bergantian mengikuti markup existing).
- CTA bawah → `bantuan.index`. SEO per halaman dari setting.

### 4.5 Pusat Bantuan `/pusat-bantuan`

- Search berfungsi: filter `faqs` aktif berdasarkan `q` pada pertanyaan/jawaban.
- Kartu topik: loop `faq_categories` aktif. Klik kartu menggulir/memfilter ke daftar FAQ kategori itu.
- "Paling sering ditanyakan": FAQ `is_popular` sebagai accordion **dengan badan jawaban**;
  tambah JS toggle kecil (sekarang belum ada sama sekali).
- CTA hubungi kami: dari kontak setting (`wa.me/{kontak_wa_nomor}` atau mailto), bukan root rsazra.co.id.
- SEO per halaman dari setting.

### 4.6 Sitemap

Tambahkan `/lowongan-kerja` (atau URL kanonis hasil §1.1), `/program-kami`,
`/pusat-bantuan`; URL lowongan mengikuti route kanonis yang dipilih.
`SitemapController`+`sitemap.blade.php` sekarang hanya memuat `home` + vacancy.

## 5. Tahapan implementasi

- [ ] **Fase 0 — keputusan:** kunci §1 (kanonis lowongan, filter, bahasa/Daftar, alamat).
- [ ] **Fase 1 — fondasi data:** migration `programs`, `landing_highlights`,
      `faq_categories`, `faqs`, kolom `units`; migration key `site_settings` baru;
      model + factory + seeder berisi konten hardcode sekarang; permission catalog baru.
- [ ] **Fase 2 — admin:** grup menu "Konten Publik" di sidebar; CRUD 4 modul (pola
      `UnitController`); tab pada halaman Tampilan; upload media setting; link preview.
- [ ] **Fase 3 — layout:** `x-layouts.career` (nav/footer/auth) + penyamaan
      `x-layouts.public`; settings dibaca dengan fallback ke tampilan sekarang.
- [ ] **Fase 4 — landing:** hero, Mengapa Azra, video, galeri program/aktivitas,
      grid unit loop; hapus markup statis duplikat.
- [ ] **Fase 5 — lowongan:** controller + partial kartu + detail dinamis + redirect
      route non-kanonis (§1.1) + sitemap/SEO.
- [ ] **Fase 6 — program & bantuan:** loop program; FAQ search/kategori/populer/accordion.
- [ ] **Fase 7 — QA:** `php artisan test --compact` (atau filter terkait),
      `vendor/bin/pint --dirty --format agent`, `npm run build` bila CSS/JS berubah,
      cek visual 1440px + mobile, perbandingan sebelum/sesudah (konten sama).

Estimasi kasar: Fase 1–2 fondasi adalah bagian terbesar (±60%), wiring per halaman
kecil-sedang karena query & komponennya sudah ada di `/karier`.

## 6. Rencana test (mirror `PublicCareerPageTest` & `SiteSettingTest`)

Baru: `LandingDynamicTest` (landing menampilkan hero dari setting, highlight, program,
unit dari DB; lowongan hanya published+flyer+belum tenggat; filter q/unit/type bekerja;
detail 404 untuk draft/kedaluwarsa/slug asing; program & FAQ tampil dari DB; search FAQ),
dan perluasan test admin (non-HR-Admin 403, HR Admin bisa CRUD + upload terhapus file lama,
permission baru muncul di Hak Akses). Non-supporting: `Cache::flush` pada SiteSetting
tetap dipanggil controller existing — pastikan controller konten baru mem-flush kunci yang sama.

## 7. Risiko & catatan

- Class hashed styled-components (`sc-*`, `kdubZE`, dst.) **jangan direname** — markup
  dan `public/css/azra-landing.css` harus berpasangan. Ekstraksi partial kartu harus
  mempertahankan class yang sama.
- Slider & accordion referensi tidak punya JS sama sekali; menambahkannya berarti
  menulis JS vanilla baru (tanpa dependency baru, mengikuti pola `sticky-search`).
- Semua gambar konten saat ini `placeholder.svg` — setelah wiring, admin mengunggah
  gambar asli; fallback placeholder dipertahankan agar tidak pernah broken image.
- `CareerController@landing` saat ini meneruskan `$units` untuk dropdown saja;
  `heroTitle/heroEyebrow` hanya diteruskan `index()`. Penyatuan key hero adalah
  bagian dari Fase 4, bukan mengubah halaman `/karier` yang sudah benar.
- Catatan fase 1: `php artisan test` pernah gagal karena PHP tanpa driver sqlite
  (pre-existing) — verifikasi lingkungan test sebelum Fase 7.
