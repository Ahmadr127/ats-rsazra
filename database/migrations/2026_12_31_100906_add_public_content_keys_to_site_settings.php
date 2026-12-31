<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rows = [
            // Hero landing
            ['key' => 'landing_hero_title', 'value' => 'Mari Membangun Masa Depan Bersama', 'label' => 'Judul hero landing', 'description' => 'Judul utama di banner halaman beranda.'],
            ['key' => 'landing_hero_subtitle', 'value' => 'Bergabunglah dengan tim kami untuk menciptakan perubahan yang berarti.', 'label' => 'Subjudul hero landing', 'description' => 'Teks pendukung di banner beranda.'],
            ['key' => 'landing_hero_image', 'value' => null, 'label' => 'Gambar hero landing', 'description' => 'Path gambar banner beranda (upload via admin).'],

            // Video landing
            ['key' => 'landing_video_title', 'value' => 'Mulailah Kariermu Bersama Azra!', 'label' => 'Judul seksi video', 'description' => 'Judul seksi video di beranda.'],
            ['key' => 'landing_video_description', 'value' => 'Kenali lebih dekat lingkungan kerja dan budaya di RS Azra.', 'label' => 'Deskripsi seksi video', 'description' => 'Teks pendukung seksi video.'],
            ['key' => 'landing_video_thumbnail', 'value' => null, 'label' => 'Thumbnail video', 'description' => 'Path gambar thumbnail video.'],
            ['key' => 'landing_video_url', 'value' => null, 'label' => 'URL video (YouTube embed)', 'description' => 'URL embed video, contoh https://www.youtube.com/embed/....'],

            // CTA landing
            ['key' => 'landing_activity_title', 'value' => 'Aktivitas', 'label' => 'Judul seksi aktivitas', 'description' => 'Judul blok aktivitas di beranda.'],
            ['key' => 'landing_activity_description', 'value' => 'Berbagai aktivitas yang mendukung pengembangan dan kebersamaan tim.', 'label' => 'Deskripsi seksi aktivitas', 'description' => 'Deskripsi blok aktivitas.'],
            ['key' => 'landing_event_title', 'value' => 'Event', 'label' => 'Judul seksi event', 'description' => 'Judul blok event di beranda.'],
            ['key' => 'landing_event_description', 'value' => 'Ikuti event dan kegiatan terbaru dari RS Azra.', 'label' => 'Deskripsi seksi event', 'description' => 'Deskripsi blok event.'],

            // Banner halaman
            ['key' => 'lowongan_banner_title', 'value' => 'Lowongan Kerja', 'label' => 'Judul banner lowongan', 'description' => 'Judul banner halaman lowongan.'],
            ['key' => 'lowongan_banner_description', 'value' => 'Temukan posisi yang sesuai dengan minat dan keahlian Anda.', 'label' => 'Deskripsi banner lowongan', 'description' => 'Deskripsi banner halaman lowongan.'],
            ['key' => 'program_banner_title', 'value' => 'Program Kami', 'label' => 'Judul banner program', 'description' => 'Judul banner halaman program.'],
            ['key' => 'program_banner_description', 'value' => 'Ikuti kegiatan dan program yang diselenggarakan oleh RS Azra.', 'label' => 'Deskripsi banner program', 'description' => 'Deskripsi banner halaman program.'],
            ['key' => 'bantuan_banner_title', 'value' => 'Pusat Bantuan', 'label' => 'Judul banner bantuan', 'description' => 'Judul banner halaman pusat bantuan.'],
            ['key' => 'bantuan_banner_description', 'value' => 'Temukan jawaban atas pertanyaan seputar rekrutmen di RS Azra.', 'label' => 'Deskripsi banner bantuan', 'description' => 'Deskripsi banner halaman pusat bantuan.'],

            // SEO per halaman
            ['key' => 'lowongan_seo_title', 'value' => 'Lowongan Kerja - RS Azra', 'label' => 'SEO title lowongan', 'description' => 'Judul SEO halaman lowongan.'],
            ['key' => 'lowongan_seo_description', 'value' => 'Temukan {jumlah_posisi} lowongan kerja di RS Azra. Pilih posisi yang sesuai dan lamar langsung.', 'label' => 'SEO description lowongan', 'description' => 'Deskripsi SEO halaman lowongan. Mendukung token dinamis.'],
            ['key' => 'program_seo_title', 'value' => 'Program Kami - RS Azra', 'label' => 'SEO title program', 'description' => 'Judul SEO halaman program.'],
            ['key' => 'program_seo_description', 'value' => 'Ikuti kegiatan dan program yang diselenggarakan oleh RS Azra.', 'label' => 'SEO description program', 'description' => 'Deskripsi SEO halaman program.'],
            ['key' => 'bantuan_seo_title', 'value' => 'Pusat Bantuan - RS Azra', 'label' => 'SEO title bantuan', 'description' => 'Judul SEO halaman pusat bantuan.'],
            ['key' => 'bantuan_seo_description', 'value' => 'Temukan jawaban atas pertanyaan seputar rekrutmen dan lowongan di RS Azra.', 'label' => 'SEO description bantuan', 'description' => 'Deskripsi SEO halaman pusat bantuan.'],

            // Footer / sosmed
            ['key' => 'sosmed_instagram', 'value' => 'https://www.instagram.com/rsazra/', 'label' => 'Instagram URL', 'description' => 'Tautan Instagram.'],
            ['key' => 'sosmed_facebook', 'value' => 'https://www.facebook.com/rsazra', 'label' => 'Facebook URL', 'description' => 'Tautan Facebook.'],
            ['key' => 'sosmed_youtube', 'value' => 'https://www.youtube.com/@rsazra', 'label' => 'YouTube URL', 'description' => 'Tautan YouTube.'],
            ['key' => 'sosmed_x', 'value' => null, 'label' => 'X (Twitter) URL', 'description' => 'Tautan X/Twitter.'],
            ['key' => 'sosmed_linkedin', 'value' => null, 'label' => 'LinkedIn URL', 'description' => 'Tautan LinkedIn.'],
            ['key' => 'footer_syarat_url', 'value' => null, 'label' => 'URL Syarat & Ketentuan', 'description' => 'Tautan halaman syarat dan ketentuan.'],
            ['key' => 'footer_privasi_url', 'value' => null, 'label' => 'URL Kebijakan Privasi', 'description' => 'Tautan halaman kebijakan privasi.'],
        ];

        foreach ($rows as $row) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $row['key']],
                $row + ['created_at' => now(), 'updated_at' => now()]
            );
        }

        Cache::forget('site_settings');
    }

    public function down(): void
    {
        DB::table('site_settings')->whereIn('key', [
            'landing_hero_title', 'landing_hero_subtitle', 'landing_hero_image',
            'landing_video_title', 'landing_video_description', 'landing_video_thumbnail', 'landing_video_url',
            'landing_activity_title', 'landing_activity_description', 'landing_event_title', 'landing_event_description',
            'lowongan_banner_title', 'lowongan_banner_description', 'program_banner_title', 'program_banner_description', 'bantuan_banner_title', 'bantuan_banner_description',
            'lowongan_seo_title', 'lowongan_seo_description', 'program_seo_title', 'program_seo_description', 'bantuan_seo_title', 'bantuan_seo_description',
            'sosmed_instagram', 'sosmed_facebook', 'sosmed_youtube', 'sosmed_x', 'sosmed_linkedin', 'footer_syarat_url', 'footer_privasi_url',
        ])->delete();

        Cache::forget('site_settings');
    }
};
