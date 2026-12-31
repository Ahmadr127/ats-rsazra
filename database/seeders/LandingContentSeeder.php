<?php

namespace Database\Seeders;

use App\Enums\ProgramCategory;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\LandingHighlight;
use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LandingContentSeeder extends Seeder
{
    /**
     * Seed konten publik awal (nilai default sama dengan konten statis landing lama).
     */
    public function run(): void
    {
        $this->seedHighlights();
        $this->seedPrograms();
        $this->seedFaqs();
    }

    private function seedHighlights(): void
    {
        $items = [
            [
                'judul' => 'Lingkungan Kerja yang Kolaboratif',
                'konten' => 'Kami membangun budaya kerja yang saling mendukung, terbuka, dan berorientasi pada pelayanan terbaik bagi pasien.',
            ],
            [
                'judul' => 'Berkembang Bersama RS Azra',
                'konten' => 'Kesempatan belajar dan pengembangan karier tersedia untuk membantu Anda tumbuh secara profesional.',
            ],
            [
                'judul' => 'Berdampak untuk Masyarakat',
                'konten' => 'Setiap peran di RS Azra berkontribusi langsung pada kualitas layanan kesehatan bagi masyarakat.',
            ],
            [
                'judul' => 'Fasilitas dan Dukungan Kerja',
                'konten' => 'Lingkungan kerja yang aman dan suportif untuk mendukung kinerja terbaik Anda.',
            ],
        ];

        foreach ($items as $item) {
            LandingHighlight::query()->updateOrCreate(
                ['judul' => $item['judul']],
                $item + ['is_active' => true]
            );
        }
    }

    private function seedPrograms(): void
    {
        $programs = [
            ['judul' => 'Program Magang', 'kategori' => ProgramCategory::Program, 'ringkasan' => 'Kesempatan magang bagi mahasiswa untuk belajar langsung di lingkungan rumah sakit.'],
            ['judul' => 'Program Rekrutmen', 'kategori' => ProgramCategory::Program, 'ringkasan' => 'Proses rekrutmen yang transparan untuk talenta terbaik.'],
            ['judul' => 'Program Pengembangan', 'kategori' => ProgramCategory::Program, 'ringkasan' => 'Pengembangan kompetensi berkelanjutan bagi karyawan.'],
            ['judul' => 'Program Kesejahteraan', 'kategori' => ProgramCategory::Program, 'ringkasan' => 'Dukungan kesejahteraan untuk tim RS Azra.'],
        ];

        foreach ($programs as $item) {
            Program::query()->updateOrCreate(
                ['slug' => Str::slug($item['judul'])],
                $item + [
                    'slug' => Str::slug($item['judul']),
                    'konten' => $item['ringkasan'],
                    'is_active' => true,
                ]
            );
        }

        // Contoh aktivitas/event placeholder (admin bisa ganti gambar/konten)
        foreach ([
            ['judul' => 'Aktivitas Tim', 'kategori' => ProgramCategory::Activity],
            ['judul' => 'Pelatihan Karyawan', 'kategori' => ProgramCategory::Activity],
            ['judul' => 'Kegiatan Sosial', 'kategori' => ProgramCategory::Activity],
            ['judul' => 'Momen Kebersamaan', 'kategori' => ProgramCategory::Activity],
            ['judul' => 'Event RS Azra', 'kategori' => ProgramCategory::Event],
            ['judul' => 'Seminar Kesehatan', 'kategori' => ProgramCategory::Event],
            ['judul' => 'Hari Kesehatan', 'kategori' => ProgramCategory::Event],
            ['judul' => 'Gathering', 'kategori' => ProgramCategory::Event],
        ] as $item) {
            Program::query()->updateOrCreate(
                ['slug' => Str::slug($item['judul']).'-'.$item['kategori']->value.'-'.$item['urutan']],
                $item + [
                    'slug' => Str::slug($item['judul']).'-'.$item['kategori']->value.'-'.$item['urutan'],
                    'ringkasan' => $item['judul'].' RS Azra.',
                    'konten' => $item['judul'].' RS Azra.',
                    'is_active' => true,
                ]
            );
        }
    }

    private function seedFaqs(): void
    {
        $categories = [
            'Informasi Umum' => [
                ['pertanyaan' => 'Bagaimana cara melamar pekerjaan di RS Azra?', 'jawaban' => 'Pilih lowongan yang sesuai di halaman Lowongan Kerja, lalu klik Lamar dan lengkapi formulir pendaftaran.', 'is_popular' => true],
                ['pertanyaan' => 'Apakah saya bisa melamar lebih dari satu posisi?', 'jawaban' => 'Anda dapat melamar posisi lain selama memenuhi persyaratan yang ditentukan pada masing-masing lowongan.', 'is_popular' => true],
                ['pertanyaan' => 'Bagaimana saya mengetahui status lamaran saya?', 'jawaban' => 'Status lamaran dapat dipantau melalui tautan status yang diberikan setelah Anda mengirim lamaran.', 'is_popular' => true],
            ],
            'Proses Rekrutmen' => [
                ['pertanyaan' => 'Berapa lama proses rekrutmen berlangsung?', 'jawaban' => 'Durasi proses bergantung pada posisi dan tahapan seleksi. Tim HR akan menghubungi kandidat yang lolos setiap tahap.', 'is_popular' => true],
                ['pertanyaan' => 'Apa saja tahapan seleksi di RS Azra?', 'jawaban' => 'Tahapan dapat mencakup seleksi administrasi, tes, wawancara, MCU, hingga penawaran kerja sesuai kebutuhan posisi.', 'is_popular' => true],
            ],
        ];

        $catOrder = 1;
        foreach ($categories as $name => $faqs) {
            $category = FaqCategory::query()->updateOrCreate(
                ['nama' => $name],
                ['nama' => $name, 'urutan' => $catOrder++, 'is_active' => true]
            );

            $faqOrder = 1;
            foreach ($faqs as $faq) {
                Faq::query()->updateOrCreate(
                    ['faq_category_id' => $category->id, 'pertanyaan' => $faq['pertanyaan']],
                    $faq + ['faq_category_id' => $category->id, 'urutan' => $faqOrder++, 'is_active' => true]
                );
            }
        }
    }
}
