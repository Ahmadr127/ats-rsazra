<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStageStatus;
use App\Http\Requests\StoreInterviewScheduleRequest;
use App\Http\Requests\UpdateInterviewScheduleRequest;
use App\Logging\LogContext;
use App\Models\Application;
use App\Models\ApplicationStage;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\WawancaraDijadwalkan;
use App\Services\EmailNotificationService;
use App\Support\InterviewStageMap;
use App\Support\Permissions;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class InterviewScheduleController extends Controller
{
    public function __construct(private readonly EmailNotificationService $emailNotificationService) {}

    public function store(StoreInterviewScheduleRequest $request, Vacancy $lowongan, Application $application): RedirectResponse
    {
        abort_if($application->vacancy_id !== $lowongan->id, 404);

        $application->load(['candidate', 'vacancy.unit', 'stages']);

        $stage = $application->stages
            ->whereIn('key', InterviewStageMap::scheduleKeys())
            ->where('status', ApplicationStageStatus::Aktif)
            ->first();

        if (! $stage) {
            return back()->withErrors(['jadwal' => 'Tidak ada tahap penjadwalan wawancara aktif untuk kandidat ini.']);
        }

        $schedulePermission = InterviewStageMap::schedulePermissionForStage($stage->key);
        abort_if(! $schedulePermission || ! $request->user()->hasPermission($schedulePermission), 403);

        $targetKey = InterviewStageMap::targetInterviewStageForSchedule($stage->key);
        $targetStage = $application->stages->firstWhere('key', $targetKey);

        if (! $targetStage) {
            return back()->withErrors(['jadwal' => 'Tahap wawancara tujuan tidak ditemukan pada pipeline kandidat ini.']);
        }

        if ($targetStage->jadwal) {
            return back()->withErrors(['jadwal' => 'Wawancara sudah dijadwalkan sebelumnya. Gunakan fitur ubah jadwal.']);
        }

        $updateData = [
            'jadwal' => $request->input('jadwal'),
            'lokasi' => $request->input('lokasi'),
        ];

        $interviewer = null;
        if ($stage->key === InterviewStageMap::SCHEDULE_USER) {
            $interviewer = User::find($request->interviewer_id);

            if (! $interviewer || $interviewer->employee?->unit_id !== $application->vacancy->unit_id) {
                return back()->withErrors(['interviewer_id' => 'Pewawancara harus berasal dari unit yang sama dengan lowongan.']);
            }

            $updateData['interviewer_id'] = $interviewer->id;
        }

        $targetStage->update($updateData);
        $targetStage->refresh();

        $stage->update(['status' => ApplicationStageStatus::Selesai]);
        $targetStage->update(['status' => ApplicationStageStatus::Aktif]);

        Log::notice('Interview scheduled', array_merge(LogContext::make(), [
            'application_id' => $application->id,
            'schedule_stage_key' => $stage->key,
            'stage_key' => $targetStage->key,
            'stage_id' => $targetStage->id,
            'jadwal' => $targetStage->jadwal?->toIso8601String(),
            'lokasi' => $targetStage->lokasi,
            'interviewer_id' => $targetStage->interviewer_id,
        ]));

        $this->notifyCandidateScheduled($application, $targetStage);
        $this->notifyInterviewPic($application, $targetStage);

        return redirect()
            ->route('lowongan.pipeline', $lowongan)
            ->with('success', 'Wawancara berhasil dijadwalkan dan notifikasi terkirim.');
    }

    public function update(UpdateInterviewScheduleRequest $request, Vacancy $lowongan, Application $application): RedirectResponse
    {
        $request->user()->requirePermission(Permissions::INTERVIEW_RESCHEDULE);

        abort_if($application->vacancy_id !== $lowongan->id, 404);

        $application->load(['candidate', 'vacancy.unit', 'stages']);

        $stage = $application->stages
            ->where('key', 'wawancara_user')
            ->where('status', ApplicationStageStatus::Aktif)
            ->first();

        if (! $stage || ! $stage->jadwal) {
            return back()->withErrors(['jadwal' => 'Belum ada jadwal wawancara yang dapat diubah.']);
        }

        $oldLokasi = $stage->lokasi;
        $oldInterviewerId = $stage->interviewer_id;

        $newJadwal = $request->input('jadwal');
        $newLokasi = $request->input('lokasi');
        $newInterviewerId = $request->integer('interviewer_id') ?: $oldInterviewerId;

        if ($newInterviewerId !== $oldInterviewerId) {
            $newInterviewer = User::find($newInterviewerId);

            if (! $newInterviewer || $newInterviewer->employee?->unit_id !== $application->vacancy->unit_id) {
                return back()->withErrors(['interviewer_id' => 'Pewawancara harus berasal dari unit yang sama dengan lowongan.']);
            }
        }

        $scheduleChanged = ! Carbon::parse($newJadwal)->eq($stage->jadwal) || $newLokasi !== $oldLokasi;
        $interviewerChanged = $newInterviewerId !== $oldInterviewerId;

        $stage->update([
            'jadwal' => $newJadwal,
            'lokasi' => $newLokasi,
            'interviewer_id' => $newInterviewerId,
        ]);

        $stage->refresh();

        Log::notice('Interview schedule updated', array_merge(LogContext::make(), [
            'application_id' => $application->id,
            'stage_id' => $stage->id,
            'schedule_changed' => $scheduleChanged,
            'interviewer_changed' => $interviewerChanged,
            'jadwal' => $stage->jadwal?->toIso8601String(),
            'lokasi' => $stage->lokasi,
            'interviewer_id' => $newInterviewerId,
        ]));

        if ($scheduleChanged) {
            $this->notifyCandidateScheduled($application, $stage);
        }

        if ($interviewerChanged || $scheduleChanged) {
            $this->notifyInterviewPic($application, $stage);
        }

        return redirect()
            ->route('lowongan.pipeline', $lowongan)
            ->with('success', 'Jadwal wawancara berhasil diperbarui.');
    }

    /**
     * Re-send the schedule email to the candidate for the currently active
     * interview stage (user, HR manager, or director). The payload is built
     * from the stage's current jadwal/lokasi, so it always reflects the
     * latest (possibly rescheduled) values.
     */
    public function resendEmail(Request $request, Vacancy $lowongan, Application $application): RedirectResponse
    {
        abort_if($application->vacancy_id !== $lowongan->id, 404);

        $application->load(['candidate', 'vacancy.unit', 'stages']);

        $stage = $application->stages
            ->whereIn('key', InterviewStageMap::keys())
            ->where('status', ApplicationStageStatus::Aktif)
            ->first();

        $schedulePermission = $stage
            ? InterviewStageMap::schedulePermissionForStage($stage->key)
            : null;

        abort_if(
            ! $schedulePermission
            || (! $request->user()->hasPermission($schedulePermission)
                && ! $request->user()->hasPermission(Permissions::INTERVIEW_RESCHEDULE)),
            403,
        );

        if (! $stage->jadwal || $stage->hasInterviewResult()) {
            return back()->withErrors(['jadwal' => 'Belum ada jadwal wawancara yang dapat dikirim ulang.']);
        }

        if (! $this->notifyCandidateScheduled($application, $stage)) {
            return back()->withErrors(['jadwal' => 'Email jadwal wawancara gagal dikirim. Silakan coba lagi.']);
        }

        Log::notice('Interview schedule email resent', array_merge(LogContext::make(), [
            'application_id' => $application->id,
            'stage_id' => $stage->id,
            'stage_key' => $stage->key,
        ]));

        return back()->with('success', 'Email jadwal wawancara berhasil dikirim ulang ke kandidat.');
    }

    /**
     * Notify the stage's PIC(s) about a schedule input/change: database
     * notification plus an email through the editable DB template
     * (wawancara_dijadwalkan_pic), like every other email in this system.
     */
    private function notifyInterviewPic(Application $application, ApplicationStage $stage): void
    {
        $recipients = InterviewStageMap::scheduleNotificationRecipients($stage);

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send($recipients, new WawancaraDijadwalkan($application, $stage));

        $application->loadMissing(['candidate', 'vacancy']);

        foreach ($recipients as $recipient) {
            if (! $recipient->email) {
                continue;
            }

            $this->emailNotificationService->dispatch('wawancara_dijadwalkan_pic', $recipient->email, [
                'nama_penerima' => $recipient->name,
                'nama_kandidat' => $application->candidate->nama_lengkap,
                'judul_lowongan' => $application->vacancy->judul_posisi,
                'tanggal_interview' => $stage->jadwal?->translatedFormat('l, d F Y H:i') ?? '-',
                'lokasi_interview' => $stage->lokasi ?? '-',
                'link_pipeline' => route('lowongan.pipeline.show', [$application->vacancy, $application]),
            ]);
        }
    }

    private function notifyCandidateScheduled(Application $application, ApplicationStage $stage): bool
    {
        try {
            $this->emailNotificationService->dispatch('wawancara_dijadwalkan', $application->candidate->email, [
                'nama_kandidat' => $application->candidate->nama_lengkap,
                'judul_lowongan' => $application->vacancy->judul_posisi,
                'tanggal_interview' => $stage->jadwal->translatedFormat('l, d F Y H:i'),
                'lokasi_interview' => $stage->lokasi,
            ]);

            Log::info('Interview schedule email sent to candidate', array_merge(LogContext::make(), [
                'application_id' => $application->id,
                'candidate_id' => $application->candidate->id,
                'stage_key' => $stage->key,
            ]));

            return true;
        } catch (\Throwable $e) {
            Log::error('Failed to send interview schedule email', array_merge(LogContext::make(), [
                'application_id' => $application->id,
                'candidate_id' => $application->candidate->id,
                'error' => $e->getMessage(),
            ]));

            report($e);

            return false;
        }
    }
}
