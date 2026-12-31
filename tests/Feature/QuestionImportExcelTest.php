<?php

namespace Tests\Feature;

use App\Exports\QuestionImportTemplateExport;
use App\Models\Question;
use App\Models\QuestionBankTemplate;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class QuestionImportExcelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('fake');
    }

    private function hrAdmin(): User
    {
        return User::factory()->hrAdmin()->create();
    }

    /**
     * @param  array<int, array<int, string|int>>  $rows
     */
    private function makeExcel(array $rows, string $filename = 'soal.xlsx', ?array $headings = null): UploadedFile
    {
        $export = new class($rows, $headings ?? QuestionImportTemplateExport::HEADINGS) implements FromArray, WithHeadings
        {
            /**
             * @param  array<int, array<int, string|int>>  $rows
             * @param  array<int, string>  $headings
             */
            public function __construct(private readonly array $rows, private readonly array $headings) {}

            public function array(): array
            {
                return $this->rows;
            }

            /**
             * @return array<int, string>
             */
            public function headings(): array
            {
                return $this->headings;
            }
        };

        Excel::store($export, $filename, 'fake');
        $path = Storage::disk('fake')->path($filename);

        return new UploadedFile(
            $path,
            $filename,
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true,
        );
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    private function validRows(): array
    {
        return [
            ['Pilihan Ganda', 'Apa fungsi hemoglobin?', 10, 'Mengangkut oksigen', 'Mencerna makanan', 'Melawan infeksi', 'Mengatur gula', 'A'],
            ['Esai', 'Jelaskan sterilisasi alat.', 20, '', '', '', '', '-'],
            ['Unggah Gambar', 'Unggah foto hasil pemeriksaan.', 15, '', '', '', '', '-'],
        ];
    }

    public function test_template_can_be_downloaded(): void
    {
        $response = $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.import.template'));

        $response->assertOk();
        $this->assertStringContainsString('spreadsheet', $response->headers->get('Content-Type'));

        Excel::store(new QuestionImportTemplateExport, 'template.xlsx', 'fake');

        $reader = new class implements ToCollection
        {
            /** @var array<int, Collection<int, Collection<int, mixed>>> */
            public array $sheets = [];

            public function collection(Collection $rows): void
            {
                $this->sheets[] = $rows;
            }
        };
        Excel::import($reader, Storage::disk('fake')->path('template.xlsx'));

        $this->assertCount(3, $reader->sheets);
        $this->assertEquals(QuestionImportTemplateExport::HEADINGS, $reader->sheets[0]->first()->values()->all());
    }

    public function test_template_soal_sheet_contains_example_row_for_each_type(): void
    {
        Excel::store(new QuestionImportTemplateExport, 'template.xlsx', 'fake');

        $reader = new class implements ToCollection
        {
            /** @var array<int, Collection<int, Collection<int, mixed>>> */
            public array $sheets = [];

            public function collection(Collection $rows): void
            {
                $this->sheets[] = $rows;
            }
        };
        Excel::import($reader, Storage::disk('fake')->path('template.xlsx'));

        $rows = $reader->sheets[0]->slice(1)
            ->map(fn (Collection $row): array => $row->values()->all())
            ->values()
            ->all();

        $this->assertCount(3, $rows);
        $this->assertSame(['Pilihan Ganda', 'Esai', 'Unggah Gambar'], array_column($rows, 0));
        $this->assertEquals([10, 20, 15], array_column($rows, 2));
        $this->assertSame(['A', '-', '-'], array_column($rows, 7));
    }

    public function test_template_sheets_are_named(): void
    {
        Excel::store(new QuestionImportTemplateExport, 'template.xlsx', 'fake');

        $spreadsheet = IOFactory::load(Storage::disk('fake')->path('template.xlsx'));

        $this->assertSame(['Soal', 'Contoh', 'Petunjuk'], $spreadsheet->getSheetNames());
    }

    public function test_parsing_downloaded_template_only_reads_soal_sheet(): void
    {
        Excel::store(new QuestionImportTemplateExport, 'template.xlsx', 'fake');
        $file = new UploadedFile(
            Storage::disk('fake')->path('template.xlsx'),
            'template.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true,
        );

        $response = $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), ['file' => $file]);

        $response->assertRedirect(route('template-bank-soal.create'));
        $response->assertSessionMissing('import_errors');
        $response->assertSessionHas('question_import', function (array $data): bool {
            return count($data['questions']) === 3
                && array_column($data['questions'], 'tipe') === ['mc', 'essay', 'image'];
        });
    }

    public function test_parsing_valid_file_fills_form_without_saving(): void
    {
        $response = $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'nama' => 'Tes Hasil Import',
            'file' => $this->makeExcel($this->validRows()),
        ]);

        $response->assertRedirect(route('template-bank-soal.create'));
        $this->assertDatabaseCount('question_bank_templates', 0);
        $this->assertDatabaseCount('questions', 0);

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('Apa fungsi hemoglobin?')
            ->assertSee('Jelaskan sterilisasi alat.');
    }

    public function test_user_can_edit_filled_form_and_save_template(): void
    {
        $admin = $this->hrAdmin();
        $this->actingAs($admin)->post(route('template-bank-soal.import.parse'), [
            'nama' => 'Tes Hasil Import',
            'file' => $this->makeExcel($this->validRows()),
        ]);
        $this->actingAs($admin)->get(route('template-bank-soal.create'));

        $response = $this->actingAs($admin)->post(route('template-bank-soal.store'), [
            'nama' => 'Tes Hasil Import',
            'questions' => [
                [
                    'tipe' => 'mc',
                    'pertanyaan' => 'Apa fungsi hemoglobin?',
                    'nilai_poin' => 10,
                    'correct_option' => 0,
                    'options' => [
                        ['teks_opsi' => 'Mengangkut oksigen'],
                        ['teks_opsi' => 'Mencerna makanan'],
                        ['teks_opsi' => 'Melawan infeksi'],
                        ['teks_opsi' => 'Mengatur gula'],
                    ],
                ],
                [
                    'tipe' => 'essay',
                    'pertanyaan' => 'Jelaskan sterilisasi alat.',
                    'nilai_poin' => 20,
                ],
                [
                    'tipe' => 'image',
                    'pertanyaan' => 'Unggah foto hasil pemeriksaan.',
                    'nilai_poin' => 15,
                ],
            ],
        ]);

        $response->assertRedirect(route('template-bank-soal.index'));
        $template = QuestionBankTemplate::firstOrFail();
        $this->assertEquals('Tes Hasil Import', $template->nama);
        $this->assertCount(3, $template->questions);
        $this->assertEquals([1, 2, 3], $template->questions->pluck('urutan')->all());
        $this->assertTrue($template->questions->first()->options()->where('is_correct', true)->exists());
        $template->questions->each(fn (Question $q) => $this->assertNull($q->gambar_path));
    }

    public function test_invalid_rows_are_reported_and_form_is_not_filled(): void
    {
        $rows = $this->validRows();
        $rows[0][7] = 'Z';

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'nama' => 'Tes Error',
            'file' => $this->makeExcel($rows),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('Baris 2')
            ->assertDontSee('Apa fungsi hemoglobin?');
    }

    public function test_two_option_mc_is_accepted(): void
    {
        $rows = [['Pilihan Ganda', 'Soal dua opsi?', 5, 'A benar', 'B salah', '', '', 'A']];

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel($rows),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('Soal dua opsi?');
    }

    public function test_mc_with_more_than_four_options_is_accepted_dynamically(): void
    {
        $headings = ['Tipe', 'Pertanyaan', 'Poin', 'Opsi A', 'Opsi B', 'Opsi C', 'Opsi D', 'Opsi E', 'Opsi F', 'Kunci Jawaban'];
        $rows = [
            ['Pilihan Ganda', 'Soal lima opsi?', 5, 'A', 'B', 'C', 'D', 'E benar', '', 'E'],
            ['Pilihan Ganda', 'Soal enam opsi?', 5, 'A', 'B', 'C', 'D', 'E', 'F benar', 'F'],
        ];

        $response = $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'nama' => 'Tes Opsi Dinamis',
            'file' => $this->makeExcel($rows, 'soal-dinamis.xlsx', $headings),
        ]);

        $response->assertRedirect(route('template-bank-soal.create'));
        $response->assertSessionHas('question_import', function (array $data): bool {
            return count($data['questions']) === 2
                && $data['questions'][0]['correct_option'] === 4
                && count($data['questions'][0]['options']) === 6
                && $data['questions'][1]['correct_option'] === 5;
        });

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('Soal lima opsi?')
            ->assertSee('E benar')
            ->assertSee('F benar');
    }

    public function test_key_beyond_available_option_columns_is_rejected_with_dynamic_letters(): void
    {
        $headings = ['Tipe', 'Pertanyaan', 'Poin', 'Opsi A', 'Opsi B', 'Opsi C', 'Opsi D', 'Opsi E', 'Kunci Jawaban'];
        $rows = [['Pilihan Ganda', 'Kunci di luar kolom?', 5, 'A', 'B', 'C', 'D', 'E', 'F']];

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel($rows, 'soal-kunci-lebih.xlsx', $headings),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('Kunci Jawaban harus A, B, C, D, atau E.');
    }

    public function test_mc_with_single_option_is_rejected(): void
    {
        $rows = [['Pilihan Ganda', 'Soal satu opsi?', 5, 'A saja', '', '', '', 'A']];

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel($rows),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('minimal mengisi Opsi A dan Opsi B');
    }

    public function test_mc_with_option_gap_is_rejected(): void
    {
        $rows = [['Pilihan Ganda', 'Soal bercelah?', 5, 'A', '', 'C', '', 'C']];

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel($rows),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('Opsi tidak boleh ada celah kosong');
    }

    public function test_key_pointing_to_empty_option_is_rejected(): void
    {
        $rows = [['Pilihan Ganda', 'Kunci kosong?', 5, 'A', 'B', '', '', 'C']];

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel($rows),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('Kunci Jawaban menunjuk opsi yang kosong');
    }

    public function test_unknown_type_is_rejected(): void
    {
        $rows = [['Benar Salah', 'Tipe salah?', 5, 'A', 'B', '', '', 'A']];

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel($rows),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('Baris 2');
    }

    public function test_invalid_points_are_rejected(): void
    {
        foreach ([0, 101, 'abc'] as $poin) {
            $rows = [['Esai', 'Poin salah?', $poin, '', '', '', '', '-']];

            $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
                'file' => $this->makeExcel($rows, 'soal-'.$poin.'.xlsx'),
            ])->assertRedirect(route('template-bank-soal.create'));

            $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
                ->assertOk()
                ->assertSee('Poin harus angka bulat');
        }
    }

    public function test_empty_question_is_rejected(): void
    {
        $rows = [['Esai', '', 10, '', '', '', '', '-']];

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel($rows),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('Pertanyaan wajib diisi');
    }

    public function test_file_without_questions_is_rejected(): void
    {
        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel([]),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('File tidak berisi soal');
    }

    public function test_wrong_extension_is_rejected(): void
    {
        $file = UploadedFile::fake()->create('soal.csv', 10, 'text/csv');

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), ['file' => $file])
            ->assertSessionHasErrors('file');
    }

    public function test_oversized_file_is_rejected(): void
    {
        $file = UploadedFile::fake()->create('soal.xlsx', 2100, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), ['file' => $file])
            ->assertSessionHasErrors('file');
    }

    public function test_more_than_five_hundred_rows_are_rejected(): void
    {
        $rows = [];
        for ($i = 0; $i <= 500; $i++) {
            $rows[] = ['Esai', 'Soal ke-'.$i, 1, '', '', '', '', '-'];
        }

        $this->actingAs($this->hrAdmin())->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel($rows),
        ])->assertRedirect(route('template-bank-soal.create'));

        $this->actingAs($this->hrAdmin())->get(route('template-bank-soal.create'))
            ->assertOk()
            ->assertSee('melebihi batas maksimal 500 soal');
    }

    public function test_non_hr_admin_cannot_access_import_routes(): void
    {
        $user = User::factory()->withRole(Role::Employee)->create();

        $this->actingAs($user)->get(route('template-bank-soal.import.template'))->assertForbidden();
        $this->actingAs($user)->post(route('template-bank-soal.import.parse'), [
            'file' => $this->makeExcel($this->validRows()),
        ])->assertForbidden();
    }
}
