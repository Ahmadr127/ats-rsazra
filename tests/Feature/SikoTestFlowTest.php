<?php

namespace Tests\Feature;

use App\Enums\ApplicationStageStatus;
use App\Mail\TemplatedMail;
use App\Models\Application;
use App\Models\ApplicationStage;
use App\Models\EmailTemplate;
use App\Models\SikoSubmission;
use App\Models\Stage;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vacancy;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowTemplateSnapshot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SikoTestFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'StageSeeder']);
        $this->artisan('db:seed', ['--class' => 'EmailTemplateSeeder']);
    }

    /** @param list<string> $stageKeys */
    private function createVacancy(array $stageKeys): Vacancy
    {
        $template = WorkflowTemplate::factory()->create();

        collect($stageKeys)->each(function (string $key, int $index) use ($template) {
            $stage = Stage::where('key', $key)->firstOrFail();
            $template->stages()->attach($stage->id, ['position' => $index + 1]);
        });

        $template->load('stages');
        $snapshot = WorkflowTemplateSnapshot::createFromTemplate($template);

        return Vacancy::factory()->published()->create([
            'unit_id' => Unit::factory()->create()->id,
            'workflow_template_snapshot_id' => $snapshot->id,
        ]);
    }

    private function makeApplicationAt(Vacancy $vacancy, string $targetKey): Application
    {
        $vacancy->loadMissing('workflowTemplateSnapshot.stages');

        $application = Application::factory()->create([
            'vacancy_id' => $vacancy->id,
            'token' => Str::uuid()->toString(),
        ]);

        $stages = $vacancy->workflowTemplateSnapshot->stages()->orderBy('position')->get();
        $targetIndex = $stages->search(fn ($stage) => $stage->key === $targetKey);

        foreach ($stages as $index => $stage) {
            $status = match (true) {
                $index < $targetIndex => ApplicationStageStatus::Selesai,
                $index === $targetIndex => ApplicationStageStatus::Aktif,
                default => ApplicationStageStatus::Pending,
            };

            ApplicationStage::create([
                'application_id' => $application->id,
                'position' => $stage->position,
                'key' => $stage->key,
                'nama' => $stage->nama,
                'status' => $status,
            ]);
        }

        return $application;
    }

    private function hrAdmin(): User
    {
        return User::factory()->hrAdmin()->create();
    }

    public function test_admin_hr_can_send_siko_test_links_and_email_contains_both_links(): void
    {
        Mail::fake();

        $vacancy = $this->createVacancy(['lamaran', 'siko_test', 'onboarding']);
        $application = $this->makeApplicationAt($vacancy, 'siko_test');
        $submission = SikoSubmission::create([
            'application_id' => $application->id,
            'token' => Str::uuid()->toString(),
        ]);

        $response = $this->actingAs($this->hrAdmin())->post(
            route('lowongan.lamaran.siko-test.kirim', [$vacancy, $application]),
            [
                'link_1' => 'https://siko.example.test/link-1',
                'link_2' => 'https://siko.example.test/link-2',
                'catatan' => 'Kerjakan kedua tes.',
            ],
        );

        $response->assertSessionHasNoErrors();

        $submission->refresh();
        $this->assertSame('https://siko.example.test/link-1', $submission->link_1);
        $this->assertSame('https://siko.example.test/link-2', $submission->link_2);
        $this->assertSame('Kerjakan kedua tes.', $submission->catatan);
        $this->assertNotNull($submission->sent_at);

        Mail::assertQueued(TemplatedMail::class, function (TemplatedMail $mail) use ($application, $submission) {
            return $mail->key === 'siko_test_tersedia'
                && collect($mail->to)->contains('address', $application->candidate->email)
                && str_contains($mail->body, 'https://siko.example.test/link-1')
                && str_contains($mail->body, 'https://siko.example.test/link-2')
                && str_contains($mail->body, route('tes-siko.show', $submission->token))
                && str_contains($mail->body, 'Kerjakan kedua tes.');
        });
    }

    public function test_siko_email_failure_is_reported_when_template_is_missing(): void
    {
        Mail::fake();

        EmailTemplate::where('key', 'siko_test_tersedia')->delete();

        $vacancy = $this->createVacancy(['lamaran', 'siko_test', 'onboarding']);
        $application = $this->makeApplicationAt($vacancy, 'siko_test');

        $response = $this->actingAs($this->hrAdmin())->post(
            route('lowongan.lamaran.siko-test.kirim', [$vacancy, $application]),
            [
                'link_1' => 'https://siko.example.test/link-1',
                'link_2' => 'https://siko.example.test/link-2',
            ],
        );

        $response->assertSessionHasErrors('email');
        Mail::assertNothingQueued();

        $submission = SikoSubmission::where('application_id', $application->id)->first();
        $this->assertNotNull($submission);
        $this->assertSame('https://siko.example.test/link-1', $submission->link_1);
        $this->assertSame('https://siko.example.test/link-2', $submission->link_2);
    }

    public function test_candidate_must_upload_proofs_for_both_links(): void
    {
        Storage::fake('public');

        $vacancy = $this->createVacancy(['lamaran', 'siko_test', 'onboarding']);
        $application = $this->makeApplicationAt($vacancy, 'siko_test');
        $submission = SikoSubmission::factory()->sent()->create([
            'application_id' => $application->id,
        ]);

        $this->post(route('tes-siko.submit', $submission->token), [
            'proofs_1' => [UploadedFile::fake()->image('bukti-1.jpg')],
        ])->assertSessionHasErrors('proofs_2');

        $this->assertNull($submission->fresh()->proof_uploaded_at);
    }

    public function test_candidate_can_upload_both_proofs_and_pipeline_advances(): void
    {
        Storage::fake('public');

        $vacancy = $this->createVacancy(['lamaran', 'siko_test', 'onboarding']);
        $application = $this->makeApplicationAt($vacancy, 'siko_test');
        $submission = SikoSubmission::factory()->sent()->create([
            'application_id' => $application->id,
        ]);

        $response = $this->post(route('tes-siko.submit', $submission->token), [
            'proofs_1' => [UploadedFile::fake()->image('bukti-1.jpg', 800, 600)->size(200)],
            'proofs_2' => [UploadedFile::fake()->image('bukti-2.jpg', 800, 600)->size(200)],
        ]);

        $response->assertRedirect(route('tes-siko.show', $submission->token));

        $submission->refresh();
        $this->assertCount(1, $submission->proof_paths_1);
        $this->assertCount(1, $submission->proof_paths_2);
        $this->assertNotNull($submission->proof_uploaded_at);
        Storage::disk('public')->assertExists($submission->proof_paths_1[0]);
        Storage::disk('public')->assertExists($submission->proof_paths_2[0]);

        $this->assertEquals(
            ApplicationStageStatus::Selesai,
            $application->stages()->where('key', 'siko_test')->first()->status,
        );
        $this->assertEquals(
            ApplicationStageStatus::Aktif,
            $application->stages()->where('key', 'onboarding')->first()->status,
        );
    }

    public function test_manual_advance_from_siko_without_proof_is_rejected(): void
    {
        $vacancy = $this->createVacancy(['lamaran', 'siko_test', 'onboarding']);
        $application = $this->makeApplicationAt($vacancy, 'siko_test');
        SikoSubmission::factory()->sent()->create(['application_id' => $application->id]);

        $this->actingAs($this->hrAdmin())
            ->post(route('lowongan.lamaran.lanjut', [$vacancy, $application]))
            ->assertSessionHasErrors('pipeline');

        $this->assertEquals(
            ApplicationStageStatus::Aktif,
            $application->stages()->where('key', 'siko_test')->first()->status,
        );
    }
}
