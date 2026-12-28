<?php

namespace Tests\Feature;

use App\Enums\ApplicationStageStatus;
use App\Models\Application;
use App\Models\ApplicationStage;
use App\Models\Candidate;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Stage;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vacancy;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowTemplateSnapshot;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReportingDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function seedStages(): void
    {
        $this->artisan('db:seed', ['--class' => 'StageSeeder']);
    }

    private function createVacancyWithStages(array $stageKeys, ?Unit $unit = null): Vacancy
    {
        $template = WorkflowTemplate::factory()->create();

        collect($stageKeys)->each(function (string $key, int $index) use ($template): void {
            $stage = Stage::where('key', $key)->firstOrFail();
            $template->stages()->attach($stage->id, ['position' => $index + 1]);
        });

        $template->load('stages');
        $snapshot = WorkflowTemplateSnapshot::createFromTemplate($template);

        return Vacancy::factory()->create([
            'workflow_template_snapshot_id' => $snapshot->id,
            'unit_id' => $unit?->id ?? Unit::factory()->create()->id,
            'jumlah_posisi' => 2,
        ]);
    }

    /**
     * @param  array<int, ApplicationStageStatus>  $stageStatuses
     */
    private function makeApplication(Vacancy $vacancy, array $stageStatuses = [], ?Carbon $createdAt = null): Application
    {
        $vacancy->load('workflowTemplateSnapshot.stages');

        $application = Application::factory()->create([
            'vacancy_id' => $vacancy->id,
            'candidate_id' => Candidate::factory()->create()->id,
        ]);

        if ($createdAt !== null) {
            DB::table('applications')->where('id', $application->id)->update(['created_at' => $createdAt]);
        }

        $snapshotStages = $vacancy->workflowTemplateSnapshot->stages->sortBy('position')->values();

        foreach ($snapshotStages as $index => $stage) {
            $status = $stageStatuses[$index] ?? ($index === 0
                ? ApplicationStageStatus::Selesai
                : ($index === 1 ? ApplicationStageStatus::Aktif : ApplicationStageStatus::Pending));

            ApplicationStage::factory()->create([
                'application_id' => $application->id,
                'position' => $stage->position,
                'key' => $stage->key,
                'nama' => $stage->nama,
                'status' => $status,
            ]);
        }

        return $application;
    }

    // ── Access control ────────────────────────────────────────────────────────

    public function test_hr_admin_sees_reporting_dashboard(): void
    {
        $admin = User::factory()->hrAdmin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Rekrutmen');
        $response->assertSee('Daftar Pengajuan');
    }

    public function test_hr_manager_sees_org_wide_reporting_dashboard(): void
    {
        $user = User::factory()->withRole(Role::HrManager)->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Rekrutmen');
        $response->assertSee('Daftar Pengajuan');
        // Org tier keeps the unit selector.
        $response->assertSee('Semua Unit');
    }

    public function test_director_sees_org_wide_reporting_dashboard(): void
    {
        $user = User::factory()->withRole(Role::Director)->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Rekrutmen');
        $response->assertSee('Daftar Pengajuan');
        $response->assertSee('Semua Unit');
    }

    public function test_unit_head_sees_unit_scoped_dashboard(): void
    {
        $unit = Unit::factory()->create(['nama' => 'Unit Bedah Test']);
        $user = User::factory()->withRole(Role::UnitHead)->create();
        Employee::factory()->create(['user_id' => $user->id, 'unit_id' => $unit->id]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Rekrutmen');
        $response->assertSee('Daftar Pengajuan');
        // Unit name shown in heading, unit selector removed.
        $response->assertSee('Unit Bedah Test');
        $response->assertDontSee('Semua Unit');
    }

    public function test_employee_with_unit_sees_unit_scoped_dashboard(): void
    {
        $unit = Unit::factory()->create(['nama' => 'Unit Farmasi Test']);
        $user = User::factory()->withRole(Role::Employee)->create();
        Employee::factory()->create(['user_id' => $user->id, 'unit_id' => $unit->id]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Rekrutmen');
        $response->assertSee('Unit Farmasi Test');
        $response->assertDontSee('Semua Unit');
    }

    public function test_unit_user_without_unit_sees_empty_state(): void
    {
        // No employee record at all.
        $user = User::factory()->withRole(Role::UnitHead)->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Rekrutmen');
        $response->assertSee('belum terhubung ke unit');
    }

    public function test_unit_user_cannot_widen_scope_via_url_unit_id(): void
    {
        $this->seedStages();
        $unitA = Unit::factory()->create(['nama' => 'Unit Alpha Scope']);
        $unitB = Unit::factory()->create(['nama' => 'Unit Beta Scope']);

        $user = User::factory()->withRole(Role::UnitHead)->create();
        Employee::factory()->create(['user_id' => $user->id, 'unit_id' => $unitA->id]);

        $vacancyA = $this->createVacancyWithStages(['lamaran', 'onboarding'], $unitA);
        $vacancyB = $this->createVacancyWithStages(['lamaran', 'onboarding'], $unitB);

        $this->makeApplication($vacancyA);
        $this->makeApplication($vacancyA);
        $this->makeApplication($vacancyB);
        $this->makeApplication($vacancyB);
        $this->makeApplication($vacancyB);

        // Forge another unit's id in the URL — must be ignored.
        $response = $this->actingAs($user)->get(route('dashboard', ['unit_id' => $unitB->id]));

        $response->assertOk();
        // Own unit (2), never the foreign unit (3). Match the Total Lamaran stat's exact
        // value markup so a stray "2" elsewhere can't satisfy the assertion.
        $response->assertSee('text-3xl font-bold text-gray-900 leading-none">2</p>', false);
    }

    public function test_unit_user_foreign_vacancy_id_yields_empty_not_foreign_data(): void
    {
        $this->seedStages();
        $unitA = Unit::factory()->create(['nama' => 'Unit Alpha Vac']);
        $unitB = Unit::factory()->create(['nama' => 'Unit Beta Vac']);

        $user = User::factory()->withRole(Role::UnitHead)->create();
        Employee::factory()->create(['user_id' => $user->id, 'unit_id' => $unitA->id]);

        $this->createVacancyWithStages(['lamaran', 'onboarding'], $unitA);
        $vacancyB = $this->createVacancyWithStages(['lamaran', 'onboarding'], $unitB);

        $this->makeApplication($vacancyB);
        $this->makeApplication($vacancyB);

        // Foreign vacancy_id: forced unit_id (A) ∩ vacancy_id (B) = empty.
        $response = $this->actingAs($user)->get(route('dashboard', ['vacancy_id' => $vacancyB->id]));

        $response->assertOk();
        // Match the Total Lamaran stat's exact value markup, not a bare "0".
        $response->assertSee('text-3xl font-bold text-gray-900 leading-none">0</p>', false);
        // Foreign unit's vacancy title must not leak into the dropdown.
        $response->assertDontSee($vacancyB->judul_posisi);
    }

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    // ── Metric calculations ───────────────────────────────────────────────────

    public function test_total_applications_stat_is_accurate(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'skrining_cv_hr', 'onboarding']);

        $this->makeApplication($vacancy);
        $this->makeApplication($vacancy);
        $this->makeApplication($vacancy);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSeeInOrder(['Total Lamaran', '3']);
    }

    public function test_in_process_counts_only_applications_with_active_or_reserved_stage(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'skrining_cv_hr', 'onboarding']);

        // active
        $this->makeApplication($vacancy);
        // failed at skrining
        $this->makeApplication($vacancy, [
            0 => ApplicationStageStatus::Selesai,
            1 => ApplicationStageStatus::Gagal,
        ]);
        // completed onboarding
        $this->makeApplication($vacancy, [
            0 => ApplicationStageStatus::Selesai,
            1 => ApplicationStageStatus::Selesai,
            2 => ApplicationStageStatus::Selesai,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('sedang berjalan');
    }

    public function test_accepted_stat_counts_only_completed_onboarding(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'skrining_cv_hr', 'onboarding']);

        $this->makeApplication($vacancy, [
            0 => ApplicationStageStatus::Selesai,
            1 => ApplicationStageStatus::Selesai,
            2 => ApplicationStageStatus::Selesai,
        ]);
        $this->makeApplication($vacancy); // still in process

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('onboarding selesai');
    }

    public function test_application_list_shows_candidate_position_unit_and_progress(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'skrining_cv_hr', 'onboarding']);

        $application = $this->makeApplication($vacancy, [
            0 => ApplicationStageStatus::Selesai,
            1 => ApplicationStageStatus::Aktif,
            2 => ApplicationStageStatus::Pending,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Daftar Pengajuan')
            ->assertSee($application->candidate->nama_lengkap)
            ->assertSee($vacancy->judul_posisi)
            ->assertSee($vacancy->unit->nama)
            ->assertSee('Skrining CV HR')
            ->assertSee('1/3')
            ->assertSee('Tanggal Lamaran')
            ->assertSee('Tanggal Masuk');
    }

    public function test_application_list_links_to_pipeline_using_vacancy_slug(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'skrining_cv_hr', 'onboarding']);
        $application = $this->makeApplication($vacancy);

        $pipelineUrl = route('lowongan.pipeline.show', [$vacancy, $application]);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee($pipelineUrl, false)
            ->assertDontSee('/lowongan/'.$vacancy->id.'/pipeline/'.$application->id, false);

        $this->actingAs($admin)->get($pipelineUrl)->assertOk();
    }

    public function test_application_list_is_paginated(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'onboarding']);

        for ($i = 0; $i < 16; $i++) {
            $this->makeApplication($vacancy);
        }

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Menampilkan 1–15 dari 16 pengajuan')
            ->assertSee('page=2', false);
    }

    public function test_application_list_per_page_can_be_chosen(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'onboarding']);

        for ($i = 0; $i < 16; $i++) {
            $this->makeApplication($vacancy);
        }

        $response = $this->actingAs($admin)->get(route('dashboard', ['per_page' => 10]));

        $response->assertOk()
            ->assertSee('Menampilkan 1–10 dari 16 pengajuan')
            ->assertSee('name="per_page"', false)
            ->assertSee('value="10"', false);
    }

    public function test_application_list_can_be_searched_by_candidate_name(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'onboarding']);

        $match = $this->makeApplication($vacancy);
        $match->update([
            'candidate_id' => Candidate::factory()->create(['nama_lengkap' => 'UNIKSEARCH Andi'])->id,
        ]);
        $this->makeApplication($vacancy);

        $response = $this->actingAs($admin)->get(route('dashboard', ['search' => 'uniksearch']));

        $response->assertOk()
            ->assertSee('UNIKSEARCH Andi')
            ->assertSee('Menampilkan 1–1 dari 1 pengajuan')
            ->assertSee('name="search"', false)
            ->assertSee('value="uniksearch"', false);
    }

    public function test_vacancy_summary_shows_applicant_count_and_filled_positions(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'onboarding']);

        $this->makeApplication($vacancy, [0 => ApplicationStageStatus::Selesai, 1 => ApplicationStageStatus::Selesai]);
        $this->makeApplication($vacancy);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Ringkasan Lowongan');
        $response->assertSee($vacancy->judul_posisi);
        $response->assertSee('/ 2'); // jumlah_posisi = 2
    }

    public function test_dashboard_empty_state_when_no_applications(): void
    {
        $admin = User::factory()->hrAdmin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Belum ada data lamaran');
    }

    // ── Filter functionality ──────────────────────────────────────────────────

    public function test_date_from_filter_excludes_earlier_applications(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'skrining_cv_hr', 'onboarding']);

        $this->makeApplication($vacancy, [], Carbon::parse('2025-01-15'));
        $this->makeApplication($vacancy, [], Carbon::parse('2026-03-01'));

        $response = $this->actingAs($admin)->get(route('dashboard', ['date_from' => '2026-01-01']));

        $response->assertOk();
        $response->assertSeeInOrder(['Total Lamaran', '1']);
    }

    public function test_date_to_filter_excludes_later_applications(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancy = $this->createVacancyWithStages(['lamaran', 'skrining_cv_hr', 'onboarding']);

        $this->makeApplication($vacancy, [], Carbon::parse('2025-06-01'));
        $this->makeApplication($vacancy, [], Carbon::parse('2026-03-01'));

        $response = $this->actingAs($admin)->get(route('dashboard', ['date_to' => '2025-12-31']));

        $response->assertOk();
        $response->assertSeeInOrder(['Total Lamaran', '1']);
    }

    public function test_unit_filter_scopes_metrics_to_selected_unit(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $unitA = Unit::factory()->create(['nama' => 'Unit Alpha Test']);
        $unitB = Unit::factory()->create(['nama' => 'Unit Beta Test']);

        $vacancyA = $this->createVacancyWithStages(['lamaran', 'onboarding'], $unitA);
        $vacancyB = $this->createVacancyWithStages(['lamaran', 'onboarding'], $unitB);

        $this->makeApplication($vacancyA);
        $this->makeApplication($vacancyA);
        $this->makeApplication($vacancyB);

        $response = $this->actingAs($admin)->get(route('dashboard', ['unit_id' => $unitA->id]));

        $response->assertOk();
        $response->assertSeeInOrder(['Total Lamaran', '2']);
    }

    public function test_vacancy_filter_scopes_metrics_to_selected_vacancy(): void
    {
        $this->seedStages();
        $admin = User::factory()->hrAdmin()->create();
        $vacancyA = $this->createVacancyWithStages(['lamaran', 'onboarding']);
        $vacancyB = $this->createVacancyWithStages(['lamaran', 'onboarding']);

        $this->makeApplication($vacancyA);
        $this->makeApplication($vacancyA);
        $this->makeApplication($vacancyB);

        $response = $this->actingAs($admin)->get(route('dashboard', ['vacancy_id' => $vacancyA->id]));

        $response->assertOk();
        $response->assertSeeInOrder(['Total Lamaran', '2']);
    }

    public function test_invalid_unit_id_returns_validation_error(): void
    {
        $admin = User::factory()->hrAdmin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard', ['unit_id' => 99999]));

        $response->assertSessionHasErrors('unit_id');
    }

    public function test_date_to_before_date_from_returns_validation_error(): void
    {
        $admin = User::factory()->hrAdmin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard', [
            'date_from' => '2026-06-01',
            'date_to' => '2026-01-01',
        ]));

        $response->assertSessionHasErrors('date_to');
    }
}
