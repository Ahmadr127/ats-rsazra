<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'key' => 'lamaran_diterima',
                'deskripsi' => 'Dikirim ke kandidat saat lamaran berhasil diterima',
                'subjek' => 'Konfirmasi Penerimaan Lamaran — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nKami telah menerima lamaran Anda untuk posisi {judul_lowongan} di RS Azra.\n\nAnda dapat memantau status lamaran Anda melalui tautan berikut:\n{link_status}\n\nTerima kasih atas minat Anda bergabung bersama kami.\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'transisi_tahap',
                'deskripsi' => 'Dikirim ke kandidat saat berpindah ke tahap berikutnya',
                'subjek' => 'Pembaruan Status Lamaran — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nKami ingin memberitahu bahwa status lamaran Anda untuk posisi {judul_lowongan} telah diperbarui.\n\nAnda dapat melihat status terkini melalui tautan berikut:\n{link_status}\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'lolos_skrining_cv',
                'deskripsi' => 'Dikirim ke kandidat yang lolos skrining CV, mengundang ke tahap selanjutnya',
                'subjek' => 'Selamat! Anda Lolos Skrining CV — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nSelamat! Anda telah lolos tahap skrining CV untuk posisi {judul_lowongan} di RS Azra.\n\nKami akan menghubungi Anda kembali mengenai tahap selanjutnya dalam proses rekrutmen.\n\nPantau terus status lamaran Anda di:\n{link_status}\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'tes_tersedia',
                'deskripsi' => 'Dikirim ke kandidat saat tes (kompetensi/DiSC/MBTI) tersedia',
                'subjek' => 'Tes Tersedia untuk Lamaran Anda — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nTes untuk posisi {judul_lowongan} kini tersedia untuk Anda.\n\nSilakan akses tes melalui tautan berikut:\n{link_tes}\n\nPastikan Anda mengerjakan tes sebelum batas waktu yang telah ditentukan.\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'tes_disc_tersedia',
                'deskripsi' => 'Dikirim ke kandidat saat Admin HR mengirim link tes DISC eksternal',
                'subjek' => 'Tes DISC Eksternal — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nTes DISC untuk posisi {judul_lowongan} di RS Azra telah tersedia.\n\nSilakan kerjakan tes melalui tautan berikut:\n{link_tes}\n\nCatatan dari HR:\n{catatan}\n\nSetelah selesai, unggah bukti hasil tes melalui halaman berikut:\n{link_upload}\n\nAnda dapat mengunggah 1–5 gambar bukti (JPG, JPEG, PNG, atau WEBP) dengan ukuran maksimal 5 MB per gambar. Setelah bukti dikirim, proses seleksi akan dilanjutkan secara otomatis.\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'tes_mbti_tersedia',
                'deskripsi' => 'Dikirim ke kandidat saat Admin HR mengirim link tes MBTI eksternal',
                'subjek' => 'Tes MBTI Eksternal — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nTes MBTI untuk posisi {judul_lowongan} di RS Azra telah tersedia.\n\nSilakan kerjakan tes melalui tautan berikut:\n{link_tes}\n\nCatatan dari HR:\n{catatan}\n\nSetelah selesai, unggah bukti hasil tes melalui halaman berikut:\n{link_upload}\n\nAnda dapat mengunggah 1–5 gambar bukti (JPG, JPEG, PNG, atau WEBP) dengan ukuran maksimal 5 MB per gambar. Setelah bukti dikirim, proses seleksi akan dilanjutkan secara otomatis.\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'siko_test_tersedia',
                'deskripsi' => 'Dikirim ke kandidat saat Admin HR mengirim link Psikotes',
                'subjek' => 'Psikotes — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nPsikotes untuk posisi {judul_lowongan} di RS Azra telah tersedia.\n\nSilakan kerjakan tes melalui tautan berikut:\n\nLink 1:\n{link_1}\n\nLink 2:\n{link_2}\n\nCatatan dari HR:\n{catatan}\n\nSetelah selesai, unggah bukti hasil tes untuk masing-masing link melalui halaman berikut:\n{link_upload}\n\nAnda dapat mengunggah 1–5 gambar bukti per link (JPG, JPEG, PNG, atau WEBP) dengan ukuran maksimal 5 MB per gambar. Setelah kedua bukti dikirim, proses seleksi akan dilanjutkan secara otomatis.\n\nJika tersedia, panduan contoh gambar bukti yang benar terlampir pada email ini. Pastikan bukti yang diunggah terbaca jelas, menampilkan nama Anda, dan memperlihatkan hasil akhir tes.\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'wawancara_dijadwalkan',
                'deskripsi' => 'Dikirim ke kandidat saat wawancara dijadwalkan',
                'subjek' => 'Undangan Wawancara — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nAnda diundang untuk mengikuti wawancara untuk posisi {judul_lowongan} di RS Azra.\n\nDetail wawancara:\nTanggal & Waktu: {tanggal_interview}\nLokasi: {lokasi_interview}\n\nBerkas lamaran wajib (surat lamaran, CV, ijazah, transkrip nilai, foto terbaru, KTP, KK, NPWP) dan berkas lain yang berhubungan dengan posisi yang dilamar, seperti STR, sertifikat, surat keterangan selesai bekerja (jika ada).\n\nCatatan: Setibanya di RS Azra, mohon menunggu di lobi dan melakukan konfirmasi kepada petugas customer service bahwa Saudara/i merupakan calon pegawai yang akan mengikuti wawancara.\n\nDemikian kami sampaikan. Atas perhatian dan kerja sama Saudara/i kami ucapkan terima kasih.\n\nHormat kami,\nSodik (0897 2917 830) - HR Recruitment\nRumah Sakit Azra",
            ],
            [
                'key' => 'wawancara_dijadwalkan_pic',
                'deskripsi' => 'Dikirim ke PIC wawancara (pemegang permission notif jadwal wawancara) saat jadwal wawancara diinput atau diubah',
                'subjek' => 'Jadwal Wawancara — {judul_lowongan}',
                'isi' => "Yth. {nama_penerima},\n\nJadwal wawancara kandidat berikut telah diinput:\n\nKandidat: {nama_kandidat}\nLowongan: {judul_lowongan}\nTanggal & Waktu: {tanggal_interview}\nLokasi: {lokasi_interview}\n\nLihat detail pipeline kandidat:\n{link_pipeline}\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'pengingat_hari_h_wawancara',
                'deskripsi' => 'Dikirim ke PIC wawancara pada hari-H pelaksanaan wawancara',
                'subjek' => 'Pengingat Hari-H Wawancara — {judul_lowongan}',
                'isi' => "Yth. {nama_penerima},\n\nPengingat bahwa wawancara kandidat berikut dilaksanakan hari ini:\n\nKandidat: {nama_kandidat}\nLowongan: {judul_lowongan}\nTanggal & Waktu: {tanggal_interview}\nLokasi: {lokasi_interview}\n\nLihat detail pipeline kandidat:\n{link_pipeline}\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'kandidat_ditolak',
                'deskripsi' => 'Dikirim ke kandidat yang tidak lolos (termasuk auto-reject reserved)',
                'subjek' => 'Hasil Seleksi Lamaran — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nTerima kasih atas minat dan waktu yang telah Anda berikan dalam proses rekrutmen untuk posisi {judul_lowongan} di RS Azra.\n\nSetelah melalui proses seleksi, kami dengan menyesal memberitahu bahwa Anda tidak dapat kami proses lebih lanjut pada tahap ini.\n\nKami mengapresiasi partisipasi Anda dan mengucapkan terima kasih atas kepercayaan Anda kepada RS Azra.\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'surat_penawaran',
                'deskripsi' => 'Dikirim ke kandidat bersama surat penawaran kerja',
                'subjek' => 'Surat Penawaran Kerja — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nSelamat! Kami dengan bangga menawarkan posisi {jabatan_ditawarkan} di RS Azra kepada Anda.\n\nDetail Penawaran:\nPosisi: {jabatan_ditawarkan}\nGaji: {gaji}\nTanggal Mulai: {tanggal_mulai}\n\nSilakan klik salah satu tautan berikut untuk merespon penawaran ini:\n\nTerima Penawaran:\n{link_terima}\n\nTolak Penawaran:\n{link_tolak}\n\nTautan ini berlaku selama 7 hari. Jika ada pertanyaan, jangan ragu untuk menghubungi tim HR kami.\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'undangan_panggil_kembali_lanjut',
                'deskripsi' => 'Dikirim ke kandidat bertunda yang dipanggil kembali untuk melanjutkan lamaran',
                'subjek' => 'Undangan Melanjutkan Proses — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nTerima kasih atas minat Anda untuk kembali mengikuti proses rekrutmen posisi {judul_lowongan} di RS Azra.\n\nStatus lamaran Anda yang sebelumnya ditangguhkan telah dilanjutkan. Silakan buka tautan berikut untuk melihat tahap selanjutnya:\n\n{link_status}\n\nJika ada pertanyaan, jangan ragu untuk menghubungi tim HR kami.\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'instruksi_mcu',
                'deskripsi' => 'Dikirim ke kandidat dengan instruksi pemeriksaan kesehatan (MCU) beserta surat pengantar',
                'subjek' => 'Instruksi Medical Check-Up (MCU) — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nSebagai bagian dari proses rekrutmen untuk posisi {judul_lowongan}, Anda diwajibkan mengikuti pemeriksaan kesehatan (MCU).\n\nDetail MCU:\nTanggal & Waktu: {jadwal_mcu}\nLokasi: {lokasi_mcu}\n\nKeterangan MCU:\n{keterangan_mcu}\n\nSurat pengantar MCU terlampir pada email ini. Harap bawa surat pengantar saat pelaksanaan MCU.\n\nMohon hadir tepat waktu. Jika ada kendala, segera hubungi tim HR kami.\n\nPantau status lamaran Anda di:\n{link_status}\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'progress_rekrutmen',
                'deskripsi' => 'Dikirim ke pemegang permission notifikasi khusus (notification.screening-user / notification.onboarding) di unit kandidat saat kandidat masuk tahap skrining CV user atau onboarding',
                'subjek' => 'Progress Rekrutmen — {judul_lowongan}',
                'isi' => "Yth. {nama_penerima},\n\nBerikut pembaruan progress rekrutmen di unit {nama_unit}:\n\nKandidat: {nama_kandidat}\nLowongan: {judul_lowongan}\nTahap: {tahap}\nStatus: {status_progress}\n\nLihat detail pipeline kandidat:\n{link_pipeline}\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'undangan_onboarding',
                'deskripsi' => 'Dikirim ke kandidat yang diterima dengan informasi onboarding',
                'subjek' => 'Selamat Datang di RS Azra — Informasi Onboarding',
                'isi' => "Yth. {nama_kandidat},\n\nSelamat bergabung dengan keluarga besar RS Azra!\n\nOnboarding Anda dijadwalkan pada: {tanggal_onboarding}\n\nMohon hadir sesuai jadwal dan siapkan dokumen-dokumen yang diperlukan. Detail lebih lanjut akan disampaikan oleh tim HR.\n\nSalam,\nTim HR RS Azra",
            ],
            [
                'key' => 'tindakan_diperlukan',
                'deskripsi' => 'Dikirim ke pengguna internal (Kepala Unit, Manajer HR, Direktur) saat tindakan diperlukan',
                'subjek' => 'Tindakan Diperlukan — {judul_lowongan}',
                'isi' => "Yth. {nama_penerima},\n\nTerdapat kandidat yang memerlukan tindakan Anda untuk posisi {judul_lowongan}.\n\nSilakan masuk ke sistem untuk meninjau dan mengambil tindakan yang diperlukan.\n\nSalam,\nSistem Rekrutmen RS Azra",
            ],
            [
                'key' => 'undangan_panggil_kembali',
                'deskripsi' => 'Dikirim ke kandidat yang pernah gagal, mengundang melamar kembali di periode baru',
                'subjek' => 'Undangan Melamar Kembali — {judul_lowongan}',
                'isi' => "Yth. {nama_kandidat},\n\nKami membuka kembali lowongan untuk posisi {judul_lowongan} di RS Azra dan ingin mengundang Anda untuk melamar kembali pada periode ini.\n\nSilakan ajukan lamaran baru melalui tautan berikut:\n{link_lamar}\n\nKami menantikan partisipasi Anda kembali dalam proses rekrutmen kami.\n\nSalam,\nTim HR RS Azra",
            ],
        ];

        foreach ($templates as $template) {
            $key = $template['key'];
            unset($template['key']);
            EmailTemplate::unguarded(fn () => EmailTemplate::firstOrCreate(['key' => $key], ['key' => $key, ...$template]));
        }
    }
}
