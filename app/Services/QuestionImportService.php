<?php

namespace App\Services;

use Illuminate\Support\Collection;

class QuestionImportService
{
    public const MAX_QUESTIONS = 500;

    /**
     * @return array{questions: array<int, array<string, mixed>>, errors: array<int, string>}
     */
    public function parse(Collection $rows): array
    {
        $questions = [];
        $errors = [];

        if ($rows->count() > self::MAX_QUESTIONS) {
            return [
                'questions' => [],
                'errors' => ['Jumlah soal melebihi batas maksimal '.self::MAX_QUESTIONS.' soal.'],
            ];
        }

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $data = $row instanceof Collection ? $row->toArray() : (array) $row;

            $tipe = $this->normalizeTipe($this->text($data['tipe'] ?? null));
            $pertanyaan = $this->text($data['pertanyaan'] ?? null);
            $poin = filter_var($this->text($data['poin'] ?? null), FILTER_VALIDATE_INT);
            $options = $this->extractOptions($data);
            $kunci = strtoupper($this->text($data['kunci_jawaban'] ?? null));

            if ($tipe === null) {
                $errors[] = "Baris {$rowNumber}: Tipe harus Pilihan Ganda, Esai, atau Unggah Gambar.";

                continue;
            }

            if ($pertanyaan === '') {
                $errors[] = "Baris {$rowNumber}: Pertanyaan wajib diisi.";
            } elseif (mb_strlen($pertanyaan) > 2000) {
                $errors[] = "Baris {$rowNumber}: Pertanyaan maksimal 2000 karakter.";
            }

            if ($poin === false || $poin < 1 || $poin > 100) {
                $errors[] = "Baris {$rowNumber}: Poin harus angka bulat antara 1 dan 100.";
            }

            $correctOption = null;

            if ($tipe === 'mc') {
                $correctOption = $this->validateMcOptions($options, $kunci, $rowNumber, $errors);
            }

            if ($pertanyaan === '' || $poin === false || $poin < 1 || $poin > 100 || ($tipe === 'mc' && $correctOption === null)) {
                continue;
            }

            $questions[] = [
                'id' => null,
                'tipe' => $tipe,
                'pertanyaan' => $pertanyaan,
                'nilai_poin' => $poin,
                'gambar_path' => null,
                'correct_option' => $correctOption ?? 0,
                'options' => $tipe === 'mc'
                    ? $options
                    : [['teks_opsi' => ''], ['teks_opsi' => ''], ['teks_opsi' => ''], ['teks_opsi' => '']],
            ];
        }

        if ($errors === [] && $questions === []) {
            $errors[] = 'File tidak berisi soal.';
        }

        return ['questions' => $questions, 'errors' => $errors];
    }

    /**
     * @param  array<int, array{teks_opsi: string}>  $options
     * @param  array<int, string>  $errors
     */
    private function validateMcOptions(array $options, string $kunci, int $rowNumber, array &$errors): ?int
    {
        $previousEmpty = false;

        foreach ($options as $index => $option) {
            if ($option['teks_opsi'] === '') {
                $previousEmpty = true;

                continue;
            }

            if ($previousEmpty) {
                $errors[] = "Baris {$rowNumber}: Opsi tidak boleh ada celah kosong.";

                return null;
            }
        }

        if (($options[0]['teks_opsi'] ?? '') === '' || ($options[1]['teks_opsi'] ?? '') === '') {
            $errors[] = "Baris {$rowNumber}: Pilihan Ganda minimal mengisi Opsi A dan Opsi B.";

            return null;
        }

        $allowedLetters = array_map(fn (int $i) => $this->letterForIndex($i), range(0, count($options) - 1));
        $allowedList = $this->formatLetterList($allowedLetters);

        if ($kunci === '' || $kunci === '-') {
            $errors[] = "Baris {$rowNumber}: Kunci Jawaban wajib diisi {$allowedList}.";

            return null;
        }

        $index = array_search($kunci, $allowedLetters, true);

        if ($index === false) {
            $errors[] = "Baris {$rowNumber}: Kunci Jawaban harus {$allowedList}.";

            return null;
        }

        if ($options[$index]['teks_opsi'] === '') {
            $errors[] = "Baris {$rowNumber}: Kunci Jawaban menunjuk opsi yang kosong.";

            return null;
        }

        return $index;
    }

    /**
     * Options are dynamic: every "Opsi X" heading present in the uploaded
     * file becomes an option (A, B, C, ...), spanning A up to the highest
     * letter found so missing intermediate columns surface as empty options
     * instead of being silently dropped. Files without option headings fall
     * back to the classic A-D columns (all empty).
     *
     * @param  array<string, mixed>  $data
     * @return array<int, array{teks_opsi: string}>
     */
    private function extractOptions(array $data): array
    {
        $maxIndex = -1;

        foreach (array_keys($data) as $key) {
            if (preg_match('/^opsi_([a-z]+)$/', (string) $key, $matches)) {
                $maxIndex = max($maxIndex, $this->indexForLetter(strtoupper($matches[1])));
            }
        }

        $count = $maxIndex >= 0 ? $maxIndex + 1 : 4;
        $options = [];

        for ($i = 0; $i < $count; $i++) {
            $options[] = ['teks_opsi' => $this->text($data['opsi_'.strtolower($this->letterForIndex($i))] ?? null)];
        }

        return $options;
    }

    private function letterForIndex(int $index): string
    {
        $letter = '';

        do {
            $letter = chr(65 + ($index % 26)).$letter;
            $index = intdiv($index, 26) - 1;
        } while ($index >= 0);

        return $letter;
    }

    private function indexForLetter(string $letter): int
    {
        $index = 0;

        foreach (str_split($letter) as $char) {
            $index = $index * 26 + (ord($char) - 64);
        }

        return $index - 1;
    }

    /**
     * @param  list<string>  $letters
     */
    private function formatLetterList(array $letters): string
    {
        if (count($letters) <= 1) {
            return $letters[0] ?? 'A';
        }

        $last = array_pop($letters);

        return implode(', ', $letters).', atau '.$last;
    }

    private function normalizeTipe(string $tipe): ?string
    {
        $tipe = strtolower(str_replace([' ', '-', '_'], '', $tipe));

        return match ($tipe) {
            'mc', 'pilihanganda' => 'mc',
            'essay', 'esai' => 'essay',
            'image', 'unggahgambar' => 'image',
            default => null,
        };
    }

    private function text(mixed $value): string
    {
        if ($value === null || ! is_scalar($value)) {
            return '';
        }

        return trim((string) $value);
    }
}
