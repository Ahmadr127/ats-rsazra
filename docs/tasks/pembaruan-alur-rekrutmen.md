# Pembaruan Alur Rekrutmen (7 Poin)

Status: **SEDANG DIKERJAKAN**
Terakhir update: 2026-12-28

## Daftar permintaan

| No | Permintaan | Status |
|---|---|---|
| 1 | Pendidikan informal tidak wajib | Selesai (kode), menunggu verifikasi |
| 2 | Media sosial wajib diisi | Selesai (kode), menunggu verifikasi |
| 3 | Tahap penjadwalan khusus per wawancara | Belum mulai |
| 4 | Font default dari `public/fonts/helvetica` | Selesai (kode), menunggu verifikasi |
| 5 | Daftar pelamar di dashboard bisa diklik menuju pipeline (perbaikan 404) | Selesai + tes regresi |
| 6 | Tahap baru "Siko Test" (2 link, bukti unggah terpisah) | Belum mulai |
| 7 | Jadwal MCU wajib unggah PDF "surat pengantar mcu" + dilampirkan di email | Belum mulai |

## Keputusan final user

| No | Keputusan |
|---|---|
| 1 | Sub-field pendidikan informal opsional semua; jika diisi sebagian, field yang diisi wajib valid (partial-fill via `required_with`). |
| 2 | Media sosial wajib minimal 1 entri (`platform` + `link` wajib per entri). |
| 3 | Tambah 3 tahap baru: `penjadwalan_wawancara_user` ("Penjadwalan Wawancara User"), `penjadwalan_wawancara_manajer_hr` ("Penjadwalan Wawancara Manajer HR"), `penjadwalan_wawancara_direktur` ("Penjadwalan Wawancara Direktur"), masing-masing sebelum tahap wawancara pasangannya. Penjadwalan hanya untuk wawancara, bukan MCU. Simpan jadwal di tahap penjadwalan → tahap penjadwalan otomatis Selesai dan tahap wawancara pasangannya Aktif. Keputusan/penilaian tetap di tahap wawancara. |
| 3a | Pemilih penjadwal = berbasis permission (bukan user yang ditugaskan), dengan permission tetap per tahap: `interview.schedule-user`, `interview.schedule-manager`, `interview.schedule-director`. Urutan tahap diatur lewat Template Alur yang ada. |
| 3b | Validasi template: tahap wawancara wajib berpasangan dengan tahap penjadwalan-nya (dan penjadwalan harus berada sebelum wawancara). Template Staf tanpa penjadwalan direktur; Kepala Unit tanpa penjadwalan user. |
| 3c | Reschedule tetap memakai permission `interview.reschedule` di tahap wawancara (form `_jadwal-wawancara`). Penjadwalan awal hanya terjadi di tahap penjadwalan. |
| 4 | Font self-hosted "Helvetica" (400/700 normal+italic) dari `/fonts/helvetica/`, tanpa Google Fonts. |
| 5 | Baris tabel pengajuan di dashboard dapat diklik (dan nama pelamar berupa tautan) menuju halaman pipeline. |
| 6 | Tahap baru `siko_test` ("Siko Test"); tahap lama `tes_disc`/`tes_mbti` tetap ada untuk kompatibilitas tetapi tidak dipakai di template default. HR mengisi 2 link; kandidat mengunggah bukti gambar terpisah per link (masing-masing 1–5); setelah keduanya terunggah, tahap otomatis lanjut. Label UI/email hanya "Link 1" dan "Link 2" (tanpa istilah DISC/MBTI). |
| 7 | PDF "surat pengantar mcu" wajib saat menjadwalkan MCU, disimpan di `application_stages.surat_pengantar_path` (disk `public`), dilampirkan ke email `instruksi_mcu`, dan bisa diunduh dari panel pipeline (read-only). |

## Detail teknis

### 1–2. Form lamaran (`StoreApplicationRequest`, `career/apply.blade.php`)

- Pendidikan informal opsional; sub-field memakai `required_with`.
- Media sosial `required|array|min:1`, tiap entri wajib `platform` dan `link`.

### 4. Font

- `@font-face` "Helvetica" di `resources/css/app.css` dengan sumber `/fonts/helvetica/Helvetica*.ttf`.
- Stack font: `"Helvetica", "Helvetica Neue", Arial, ui-sans-serif, system-ui, sans-serif`.
- Link Google Fonts dihapus dari layout publik, test, dan guest.

### 5. Dashboard → pipeline

- Baris `components/dashboard/application-list.blade.php` dapat diklik dan nama pelamar menjadi anchor ke `lowongan.pipeline.show`.
- Akar masalah 404: `DashboardController::index` eager load `vacancy:id,judul_posisi,unit_id` tanpa `slug`, padahal route binding `Vacancy` memakai `slug` → URL memakai ID (`/lowongan/48/pipeline/26`) sehingga binding gagal.
- Perbaikan: tambahkan `slug` pada select eager load. Tes regresi di `ReportingDashboardTest`.

### 3. Tahap penjadwalan wawancara

- StageSeeder: tambah 3 stage `penjadwalan_*` sebelum `wawancara_*` masing-masing.
- Permissions: tambah `interview.schedule-user`, `interview.schedule-manager`, `interview.schedule-director` (katalog + default role), perbarui tampilan Hak Akses; `interview.schedule` lama dihapus/diganti.
- `InterviewStageMap`: pemetaan penjadwalan → wawancara & permission jadwal.
- WorkflowTemplateSeeder & `WorkflowTemplateController::validateStageConstraints`: pasangan wajib + urutan; Staf tanpa penjadwalan direktur, Kepala Unit tanpa penjadwalan user.
- `InterviewScheduleController@store`: cari stage `penjadwalan_*` aktif, cek permission sesuai tahap, simpan `jadwal`/`lokasi`/`interviewer_id` ke stage wawancara target, panggil `advance()` (penjadwalan → Selesai, wawancara → Aktif), kirim email `wawancara_dijadwalkan` + notifikasi.
- `StoreInterviewScheduleRequest`: `interviewer_id` wajib untuk `penjadwalan_wawancara_user`.
- `ApplicationPipelineService`: stage `penjadwalan_*` silent (tanpa email transisi); blokir lanjut manual dari tahap penjadwalan jika target belum punya `jadwal`.
- UI: `_aksi-penjadwalan.blade.php` (form), `_aksi-wawancara.blade.php` (ringkasan + penilaian), `pipeline-show.blade.php`, `_detail-tahap.blade.php`, PIC map `VacancyPipelineController`.

### 6. Siko Test

- Migration `siko_submissions`: `application_id` (unique, FK cascade), `token` (unique), `link_1`, `link_2`, `catatan`, `sent_at`, `proof_paths_1` (json), `proof_paths_2` (json), `proof_uploaded_at`, timestamps.
- Model `SikoSubmission` + factory; relasi `Application::sikoSubmission()`; observer di `AppServiceProvider`.
- Route publik: `GET/POST /tes-siko/{token}` (`tes-siko.show`, `tes-siko.submit`); route pipeline `POST lowongan/{lowongan}/lamaran/{application}/tes-siko/kirim` (`lowongan.lamaran.siko-test.kirim`, permission `test.send-link`).
- Request: `SendSikoTestRequest` (`link_1`, `link_2` URL wajib + `catatan` opsional), `UploadSikoTestProofRequest` (`proofs_1`, `proofs_2` array gambar wajib, masing-masing 1–5, JPG/JPEG/PNG/WEBP, maks 5 MB).
- Email template `siko_test_tersedia` (Link 1, Link 2, tombol upload).
- `ApplicationPipelineService`: buat submission saat masuk `siko_test` tanpa email; guard manual advance sampai kedua bukti terunggah.
- Controller `SikoTestController` + view `external-tests/show-siko.blade.php`, partial `_aksi-siko-test.blade.php`.
- Seeder: `StageSeeder`, `WorkflowTemplateSeeder`, `DemoPipelineCaseSeeder`, `EmailTemplateSeeder`.
- Tes: `SikoTestFlowTest` + update `NotificationDispatchTest`.

### 7. MCU surat pengantar PDF

- Migration: tambah kolom nullable `surat_pengantar_path` di `application_stages` (+ `$fillable`).
- `StoreMcuScheduleRequest`: `surat_pengantar` wajib `file|mimes:pdf|max:3072`.
- `McuScheduleController@store`: simpan PDF di disk `public` (mis. `mcu-surat-pengantar/...`), simpan path di stage MCU.
- `EmailNotificationService::dispatch` + `TemplatedMail`: dukungan lampiran; email `instruksi_mcu` melampirkan PDF surat pengantar.
- UI: form jadwal MCU `enctype="multipart/form-data"` + input file wajib; panel read-only + `_detail-tahap` menampilkan tautan unduh.
- `EmailTemplateSeeder`: perbarui isi `instruksi_mcu` menyebut lampiran surat pengantar.
- Tes: update `OfferingMcuOnboardingTest` + `NotificationDispatchTest` (upload PDF + cek lampiran), tambah tes validasi.

## Checklist implementasi

### Fase 1 — Poin 1, 2, 4, 5
- [x] Pendidikan informal opsional
- [x] Media sosial wajib
- [x] Font Helvetica self-hosted
- [x] Dashboard: baris & nama pelamar dapat diklik
- [x] Perbaikan 404 (slug pada eager load dashboard)
- [x] Tes regresi URL pipeline dashboard
- [x] Tes form lamaran (poin 1–2) — `ApplicationSubmissionTest` & `ApplicationStepValidationTest` diperbarui
- [x] `npm run build` verifikasi font & dashboard

### Fase 2 — Poin 6 (Siko Test)
- [x] Migration + model + factory + relasi + observer
- [x] Seeder stage/template/demo/email
- [x] Service pipeline + guard + controller kirim link
- [x] Controller publik + request + route + view
- [x] Panel pipeline + detail tahap + PIC
- [x] Tes alur Siko Test (`tests/Feature/SikoTestFlowTest.php`) — 4 passed

### Fase 3 — Poin 7 (MCU PDF)
- [x] Migration + fillable
- [x] Dukungan lampiran email (`TemplatedMail` + `EmailNotificationService`)
- [x] Request + controller + view + seeder email
- [x] Update & tambah tes MCU/notification — `NotificationDispatchTest`, `OfferingMcuOnboardingTest` lulus

### Fase 4 — Poin 3 (Penjadwalan wawancara)
- [x] Stage + permission + Hak Akses
- [x] Seeder template + validasi template (pairing + urutan)
- [x] Service pipeline + controller/request jadwal
- [x] View panel (`_aksi-penjadwalan`) + detail tahap + PIC
- [x] Tes penjadwalan + update tes terdampak (`InterviewScheduleTest` disesuaikan, lulus)

### Fase 5 — Verifikasi akhir
- [x] `vendor/bin/pint --dirty --format agent`
- [x] `npm run build`
- [x] Tes terarah tiap poin (ExternalTestFlowTest 17 passed, WorkflowTemplateTest 24 passed, InterviewScheduleTest 16 passed, SikoTestFlowTest 4 passed, NotificationDispatchTest 11 passed, OfferingMcuOnboardingTest 22 passed)
- [x] Update file task ini

## Catatan verifikasi
- Fase 3/4 mengubah kontrak jadwal: `POST lowongan.mcu.jadwal` kini wajib `surat_pengantar` (PDF), dan `POST lowongan.wawancara.jadwal` kini dijalankan saat tahap `penjadwalan_wawancara_*` aktif (bukan tahap `wawancara_*`).
- Migration baru: `2026_12_28_093524_create_siko_submissions_table.php`, `2026_12_28_093524_add_surat_pengantar_path_to_application_stages_table.php`.
- Belum dijalankan: full test suite (`php artisan test --compact`) dan migrasi di DB dev.
