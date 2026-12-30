<?php

namespace App\Services;

use App\Enums\ApplicationStageStatus;
use App\Models\Application;
use App\Models\ApplicationStage;
use App\Models\DiscSubmission;
use App\Models\MbtiSubmission;
use App\Models\SikoSubmission;
use App\Models\TestSubmission;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApplicationPipelineService
{
    public function __construct(private readonly EmailNotificationService $emailNotificationService) {}

    /**
     * Advance the application to the next pipeline stage.
     *
     * @throws \RuntimeException when no active stage exists or already at last stage
     */
    public function advance(Application $application): void
    {
        $application->load(['candidate', 'vacancy']);

        $completedStageName = null;

        DB::transaction(function () use ($application, &$completedStageName): void {
            $stages = $application->stages()->lockForUpdate()->orderBy('position')->get();

            $currentStage = $stages->first(
                fn ($s) => $s->status->isAdvanceable()
            );

            if (! $currentStage) {
                throw new \RuntimeException('Tidak ada tahap aktif yang dapat dilanjutkan.');
            }

            $this->guardExternalTestProof($application, $currentStage);

            $nextStage = $stages->first(
                fn ($s) => $s->position > $currentStage->position && $s->status === ApplicationStageStatus::Pending
            );

            $currentStage->update(['status' => ApplicationStageStatus::Selesai]);

            if ($nextStage) {
                $nextStage->update(['status' => ApplicationStageStatus::Aktif]);
            }

            $completedStageName = $currentStage->nama;
        });

        $application->load(['stages', 'candidate', 'vacancy.vacancyTest']);

        $nextStage = $application->stages
            ->where('status', ApplicationStageStatus::Aktif)
            ->first();

        // Specialized entry notifications only: progressing into the user
        // screening stage prompts the unit's screening PIC to input their
        // decision, and progressing into onboarding notifies the unit.
        // Every other transition stays silent (no blanket progress mail).
        $entryNotification = match ($nextStage?->key) {
            'skrining_cv_user' => [
                Permissions::NOTIFICATION_SCREENING_USER,
                'Lanjut ke tahap '.$nextStage->nama.' — silakan input keputusan skrining',
            ],
            'onboarding' => [
                Permissions::NOTIFICATION_ONBOARDING,
                'Lanjut ke tahap '.$nextStage->nama,
            ],
            default => null,
        };

        if ($entryNotification) {
            [$permission, $status] = $entryNotification;

            $this->notifyRecruitmentProgress(
                $application,
                $permission,
                $completedStageName ?? 'Tahap sebelumnya',
                $status,
            );
        }

        if ($nextStage?->key === 'tes_kompetensi') {
            $vacancyTest = $application->vacancy->vacancyTest;

            if (! $vacancyTest) {
                throw new \RuntimeException('Konfigurasi tes kompetensi harus dibuat terlebih dahulu.');
            }

            $snapshot = $vacancyTest->latestSnapshot;

            if (! $snapshot) {
                throw new \RuntimeException('Konfigurasi tes kompetensi harus dibuat terlebih dahulu.');
            }

            $token = Str::uuid()->toString();
            TestSubmission::create([
                'application_id' => $application->id,
                'vacancy_test_snapshot_id' => $snapshot->id,
                'token' => $token,
            ]);

            try {
                $this->emailNotificationService->dispatch('tes_tersedia', $application->candidate->email, [
                    'nama_kandidat' => $application->candidate->nama_lengkap,
                    'judul_lowongan' => $application->vacancy->judul_posisi,
                    'link_tes' => route('tes.show', $token),
                ]);
            } catch (\Throwable $e) {
                report($e);
            }

            return;
        }

        if ($nextStage?->key === 'tes_disc') {
            DiscSubmission::create([
                'application_id' => $application->id,
                'token' => Str::uuid()->toString(),
            ]);

            // Admin HR sends the external test link manually via the pipeline panel.
            return;
        }

        if ($nextStage?->key === 'tes_mbti') {
            MbtiSubmission::create([
                'application_id' => $application->id,
                'token' => Str::uuid()->toString(),
            ]);

            // Admin HR sends the external test link manually via the pipeline panel.
            return;
        }

        if ($nextStage?->key === 'siko_test') {
            SikoSubmission::firstOrCreate(
                ['application_id' => $application->id],
                ['token' => Str::uuid()->toString()],
            );

            // Admin HR sends the external test link manually via the pipeline panel.
            return;
        }

        $wawancaraStages = ['wawancara_user', 'wawancara_manajer_hr', 'wawancara_direktur'];
        $penjadwalanStages = ['penjadwalan_wawancara_user', 'penjadwalan_wawancara_manajer_hr', 'penjadwalan_wawancara_direktur'];
        $silentStages = ['mcu', 'onboarding', ...$wawancaraStages, ...$penjadwalanStages];

        if ($nextStage === null || in_array($nextStage->key, $silentStages, true)) {
            return;
        }

        $currentStage = $application->stages
            ->where('status', ApplicationStageStatus::Selesai)
            ->sortByDesc('position')
            ->first();

        $skriningStages = ['skrining_cv_hr', 'skrining_cv_user'];
        $isFromSkrining = $currentStage && in_array($currentStage->key, $skriningStages, true);
        $nextIsNotSkrining = ! in_array($nextStage->key, $skriningStages, true);

        if ($isFromSkrining && $nextIsNotSkrining) {
            try {
                $this->emailNotificationService->dispatch('lolos_skrining_cv', $application->candidate->email, [
                    'nama_kandidat' => $application->candidate->nama_lengkap,
                    'judul_lowongan' => $application->vacancy->judul_posisi,
                    'link_status' => route('karier.lamaran.konfirmasi', $application->token),
                ]);
            } catch (\Throwable $e) {
                report($e);
            }

            return;
        }

        try {
            $this->emailNotificationService->dispatch('transisi_tahap', $application->candidate->email, [
                'nama_kandidat' => $application->candidate->nama_lengkap,
                'judul_lowongan' => $application->vacancy->judul_posisi,
                'link_status' => route('karier.lamaran.konfirmasi', $application->token),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * External test stages may only advance after the candidate uploads proof.
     */
    private function guardExternalTestProof(Application $application, ApplicationStage $currentStage): void
    {
        $this->guardSchedulingStage($application, $currentStage);

        if (! in_array($currentStage->key, ['tes_disc', 'tes_mbti', 'siko_test'], true)) {
            return;
        }

        $submission = match ($currentStage->key) {
            'tes_disc' => $application->discSubmission()->first(),
            'tes_mbti' => $application->mbtiSubmission()->first(),
            'siko_test' => $application->sikoSubmission()->first(),
            default => null,
        };

        if (! $submission?->proof_uploaded_at || ! $submission->hasProof()) {
            throw new \RuntimeException('Bukti tes wajib diunggah sebelum tahap ini dapat dilanjutkan.');
        }
    }

    /**
     * Scheduling stages are advanced by the scheduling flow, not by manual "Lanjut".
     */
    private function guardSchedulingStage(Application $application, ApplicationStage $currentStage): void
    {
        $targetKey = match ($currentStage->key) {
            'penjadwalan_wawancara_user' => 'wawancara_user',
            'penjadwalan_wawancara_manajer_hr' => 'wawancara_manajer_hr',
            'penjadwalan_wawancara_direktur' => 'wawancara_direktur',
            default => null,
        };

        if (! $targetKey) {
            return;
        }

        $target = $application->stages()->where('key', $targetKey)->first();

        if (! $target?->jadwal) {
            throw new \RuntimeException('Jadwal wawancara harus diisi terlebih dahulu sebelum tahap penjadwalan dapat dilanjutkan.');
        }
    }

    /**
     * Park the application at the current stage (reserved) without advancing or failing.
     *
     * @throws \RuntimeException when no active stage exists
     */
    public function reserve(Application $application): void
    {
        $application->load(['candidate', 'vacancy']);

        DB::transaction(function () use ($application): void {
            $stages = $application->stages()->lockForUpdate()->orderBy('position')->get();

            $currentStage = $stages->first(
                fn ($s) => $s->status === ApplicationStageStatus::Aktif
            );

            if (! $currentStage) {
                throw new \RuntimeException('Tidak ada tahap aktif yang dapat ditangguhkan.');
            }

            $currentStage->update(['status' => ApplicationStageStatus::Reserved]);
        });
    }

    /**
     * Roll a recorded "lulus" decision back to "gagal" or "reserved" and
     * park the application at that stage again. Only safe while the next
     * stage has not been filled.
     */
    public function retract(Application $application, ApplicationStage $stage, string $keputusan): void
    {
        $application->load(['candidate', 'vacancy']);

        DB::transaction(function () use ($application, $stage, $keputusan): void {
            $stages = $application->stages()->lockForUpdate()->orderBy('position')->get();

            $currentStage = $stages->firstWhere('id', $stage->id);
            $nextStage = $stages->first(
                fn ($s) => $s->position > $currentStage->position
            );

            if ($nextStage && $nextStage->status !== ApplicationStageStatus::Pending) {
                $nextStage->update(['status' => ApplicationStageStatus::Pending]);
            }

            $currentStage->update([
                'status' => $keputusan === 'gagal'
                    ? ApplicationStageStatus::Gagal
                    : ApplicationStageStatus::Reserved,
            ]);
        });

        $emailKey = match ($keputusan) {
            'gagal' => 'kandidat_ditolak',
            'reserved' => 'transisi_tahap',
            default => null,
        };

        if (! $emailKey) {
            return;
        }

        try {
            $this->emailNotificationService->dispatch($emailKey, $application->candidate->email, [
                'nama_kandidat' => $application->candidate->nama_lengkap,
                'judul_lowongan' => $application->vacancy->judul_posisi,
                'link_status' => route('karier.lamaran.konfirmasi', $application->token),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Fail/reject the application at the current stage.
     *
     * @throws \RuntimeException when no active stage exists
     */
    public function fail(Application $application): void
    {
        $application->load(['candidate', 'vacancy']);

        DB::transaction(function () use ($application): void {
            $stages = $application->stages()->lockForUpdate()->orderBy('position')->get();

            $currentStage = $stages->first(
                fn ($s) => $s->status->isAdvanceable()
            );

            if (! $currentStage) {
                throw new \RuntimeException('Tidak ada tahap aktif yang dapat digagalkan.');
            }

            $currentStage->update(['status' => ApplicationStageStatus::Gagal]);
        });

        try {
            $this->emailNotificationService->dispatch('kandidat_ditolak', $application->candidate->email, [
                'nama_kandidat' => $application->candidate->nama_lengkap,
                'judul_lowongan' => $application->vacancy->judul_posisi,
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Notify active users holding the given specialized notification
     * permission in the application's unit about a pipeline entry.
     * Recipients without an email address on their account are skipped.
     * Failures never interrupt the pipeline transition itself.
     */
    private function notifyRecruitmentProgress(Application $application, string $permission, string $stageName, string $status): void
    {
        try {
            $application->loadMissing(['candidate', 'vacancy.unit']);

            $recipients = User::query()
                ->withPermission($permission)
                ->where('is_active', true)
                ->whereNotNull('email')
                ->whereHas('employee', fn ($query) => $query->where('unit_id', $application->vacancy->unit_id))
                ->get();

            foreach ($recipients as $recipient) {
                $this->emailNotificationService->dispatch('progress_rekrutmen', $recipient->email, [
                    'nama_penerima' => $recipient->name,
                    'nama_kandidat' => $application->candidate->nama_lengkap,
                    'judul_lowongan' => $application->vacancy->judul_posisi,
                    'nama_unit' => $application->vacancy->unit->nama ?? '-',
                    'tahap' => $stageName,
                    'status_progress' => $status,
                    'link_pipeline' => route('lowongan.pipeline.show', [$application->vacancy, $application]),
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
