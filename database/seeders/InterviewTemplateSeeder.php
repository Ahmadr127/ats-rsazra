<?php

namespace Database\Seeders;

use App\Enums\InterviewTemplateType;
use App\Models\InterviewTemplate;
use Illuminate\Database\Seeder;

class InterviewTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $kriteriaItems = [
            'Tingkat pendidikan (formal) yang dapat menunjang posisi yang dilamar',
            'Kesesuaian antara berbagai hal yang pernah ditangani dalam pekerjaan sebelumnya dengan pekerjaan yang dilamar',
            'Pengetahuan praktis atau teoritis yang dikuasai berkenaan dengan posisi yang dilamar',
            'Kemampuan mengatasi permasalahan yang mungkin terjadi pada posisi yang dilamar',
            'Menunjukkan besarnya semangat serta minat terhadap kondisi pekerjaan yang dilamar',
            'Kemampuan beradaptasi dan bekerja sama dengan rekan kerja',
            'Menunjukkan sikap sopan santun dalam bertutur kata maupun bertingkah laku',
            'Kemampuan mengungkapkan ide secara sistematis dan jelas sehingga dapat dipahami dengan benar oleh orang lain',
            'Kemampuan dalam berbahasa asing yang dapat dipahami dengan benar oleh orang lain',
            'Cara berpakaian, kerapihan, serta keadaan fisik secara umum ada tidaknya cacat fisik',
            'Kemampuan untuk mengorganisir orang lain dan bawahan yang berada di bawah pengawasannya',
            'Riwayat pekerjaan kandidat di perusahaan sebelumnya dan pelatihan yang pernah diikuti',
        ];

        $templates = [
            [
                'nama' => 'Kriteria Umum - Kepala Unit',
                'tipe' => InterviewTemplateType::KriteriaPenilaian,
                'jumlah_skala' => 3,
                'items' => $kriteriaItems,
            ],
            [
                'nama' => 'Kriteria Umum - Manajer HR',
                'tipe' => InterviewTemplateType::KriteriaPenilaian,
                'jumlah_skala' => 3,
                'items' => $kriteriaItems,
            ],
            [
                'nama' => 'Kriteria Umum - Direktur',
                'tipe' => InterviewTemplateType::KriteriaPenilaian,
                'jumlah_skala' => 3,
                'items' => $kriteriaItems,
            ],
        ];

        foreach ($templates as $templateData) {
            $template = InterviewTemplate::query()->firstOrCreate(
                ['nama' => $templateData['nama']],
                [
                    'tipe' => $templateData['tipe'],
                    'jumlah_skala' => $templateData['jumlah_skala'],
                ],
            );

            $template->update([
                'tipe' => $templateData['tipe'],
                'jumlah_skala' => $templateData['jumlah_skala'],
            ]);

            $template->items()->delete();

            foreach ($templateData['items'] as $urutan => $teks) {
                $template->items()->create([
                    'teks' => $teks,
                    'urutan' => $urutan + 1,
                ]);
            }
        }
    }
}
