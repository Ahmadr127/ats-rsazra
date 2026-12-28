<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\SikoSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SikoSubmission>
 */
class SikoSubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'token' => Str::uuid()->toString(),
            'link_1' => null,
            'link_2' => null,
            'catatan' => null,
            'sent_at' => null,
            'proof_paths_1' => null,
            'proof_paths_2' => null,
            'proof_uploaded_at' => null,
        ];
    }

    public function sent(): static
    {
        return $this->state([
            'link_1' => 'https://siko.example.test/link-1/'.Str::uuid(),
            'link_2' => 'https://siko.example.test/link-2/'.Str::uuid(),
            'catatan' => 'Kerjakan tes sesuai instruksi.',
            'sent_at' => now()->subMinutes(10),
        ]);
    }

    public function withProof(): static
    {
        return $this->sent()->state([
            'proof_paths_1' => ['test-proofs/1/bukti-1.jpg'],
            'proof_paths_2' => ['test-proofs/1/bukti-2.jpg'],
            'proof_uploaded_at' => now()->subMinutes(5),
        ]);
    }
}
