<?php

namespace App\Http\Controllers;

use App\Enums\InterviewTemplateType;
use App\Logging\LogContext;
use App\Models\Application;
use App\Models\ApplicationStage;
use App\Models\Permission;
use App\Models\User;
use App\Models\Vacancy;
use App\Support\InterviewStageMap;
use App\Support\Permissions;
use Barryvdh\DomPDF\Facade\Pdf;
use iio\libmergepdf\Merger;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VacancyPipelineController extends Controller
{
    private static function authorizeCandidateDetail(User $user, Vacancy $lowongan): void
    {
        $user->requirePermission(Permissions::VACANCY_CANDIDATE_DETAIL);

        if (! $user->hasPermission(Permissions::VACANCY_VIEW_ORG)) {
            abort_unless($user->isInUnit($lowongan->unit_id), 403);
        }
    }

    public function index(Request $request, Vacancy $lowongan): View
    {
        self::authorizeCandidateDetail($request->user(), $lowongan);

        $lowongan->load(['unit', 'workflowTemplateSnapshot.stages']);

        $snapshotStages = $lowongan->workflowTemplateSnapshot->stages->sortBy('position')->values();

        $query = Application::with(['candidate', 'stages'])
            ->where('vacancy_id', $lowongan->id);

        if ($search = $request->query('search')) {
            $query->whereHas('candidate', fn ($q) => $q->where('nama_lengkap', 'ilike', "%{$search}%"));
        }

        if ($stageFilter = $request->query('stage')) {
            $query->whereHas('stages', fn ($q) => $q
                ->where('key', $stageFilter)
                ->where('status', '!=', 'pending')
            );
        }

        $statusFilter = $request->query('status');
        if ($statusFilter === 'gagal') {
            $query->whereHas('stages', fn ($q) => $q->where('status', 'gagal'));
        } elseif ($statusFilter === 'aktif') {
            $query->whereHas('stages', fn ($q) => $q->where('status', 'aktif'));
        } elseif ($statusFilter === 'ditangguhkan') {
            $query->whereHas('stages', fn ($q) => $q->where('status', 'reserved'));
        } elseif ($statusFilter === 'selesai') {
            $query->whereDoesntHave('stages', fn ($q) => $q->whereIn('status', ['pending', 'aktif', 'reserved', 'gagal']));
        } elseif ($statusFilter === 'menunggu') {
            $query->whereDoesntHave('stages', fn ($q) => $q->whereIn('status', ['aktif', 'reserved', 'selesai', 'gagal']));
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('vacancies.pipeline', compact('lowongan', 'applications', 'snapshotStages', 'stageFilter', 'statusFilter'));
    }

    public function showApplication(Request $request, Vacancy $lowongan, Application $application): View
    {
        self::authorizeCandidateDetail($request->user(), $lowongan);

        abort_if($application->vacancy_id !== $lowongan->id, 404);

        $lowongan->load(['unit', 'workflowTemplateSnapshot.stages']);

        $application->load([
            'candidate.formalEducations',
            'candidate.informalEducations',
            'candidate.workExperiences',
            'candidate.organizationExperiences',
            'candidate.siblings',
            'candidate.spouses',
            'candidate.children',
            'candidate.languageSkills',
            'candidate.achievements',
            'candidate.applications.vacancy.unit',
            'stages.interviewResult.ratings.interviewTemplate',
            'stages.interviewResult.readinessAnswers.interviewTemplate',
            'stages.activeInterviewResult.ratings.interviewTemplate',
            'stages.activeInterviewResult.readinessAnswers.interviewTemplate',
            'stages.interviewer',
            'stages.mcuResult',
            'testSubmission.answers.question.options',
            'testSubmission.answers.selectedOption',
            'testSubmission.snapshot',
            'discSubmission',
            'mbtiSubmission',
            'sikoSubmission',
            'offeringLetter',
            'mcuResult',
            'onboardingResult',
        ]);

        $snapshotStages = $lowongan->workflowTemplateSnapshot->stages->sortBy('position')->values();
        $currentStage = $application->currentStage();

        // Templates are keyed per interview stage so prior-stage forms keep the
        // criteria that belong to them.
        $interviewTemplatesByStage = collect(InterviewStageMap::keys())
            ->mapWithKeys(fn (string $key) => [$key => [
                'ratings' => $lowongan->interviewTemplates()
                    ->wherePivot('stage_key', $key)
                    ->where('tipe', InterviewTemplateType::KriteriaPenilaian)
                    ->with('items')
                    ->get(),
                'readiness' => $lowongan->interviewTemplates()
                    ->wherePivot('stage_key', $key)
                    ->where('tipe', InterviewTemplateType::Kesiapan)
                    ->with('items')
                    ->get(),
            ]]);

        $currentTemplates = $currentStage
            ? $interviewTemplatesByStage->get($currentStage->key)
            : null;

        $assignedTemplates = $currentTemplates['ratings'] ?? collect();
        $assignedReadinessTemplates = $currentTemplates['readiness'] ?? collect();

        // Prior interview stages still inside the edit window: the next stage
        // has not recorded a decision yet.
        $interviewStages = $application->stages
            ->filter(fn (ApplicationStage $stage) => $stage->isInterviewStage()
                && $stage->id !== $currentStage?->id
                && $stage->hasInterviewResult()
                && ($currentStage?->isInterviewStage() || $stage->isInterviewEditable()))
            ->values();

        $testAllReviewed = false;
        if ($application->testSubmission?->submitted_at) {
            $testAllReviewed = $application->testSubmission->answers->every(fn ($a) => $a->is_reviewed);
        }

        $user = $request->user();
        $isUserPic = true;
        $picLabel = null;

        if ($currentStage) {
            [$isUserPic, $picLabel] = match (true) {
                $currentStage->key === 'skrining_cv_hr' => [$user->hasPermission(Permissions::SCREENING_DECIDE_HR), 'Admin HR'],
                $currentStage->key === 'skrining_cv_user' => [
                    $user->hasPermission(Permissions::SCREENING_DECIDE_USER) && ($user->isInUnit($lowongan->unit_id) || $user->hasPermission(Permissions::VACANCY_VIEW_ORG)),
                    'Tim Unit '.$lowongan->unit->nama,
                ],
                $currentStage->key === 'tes_kompetensi' => [$user->hasPermission(Permissions::TEST_DECIDE), 'Admin HR'],
                $currentStage->key === 'tes_disc', $currentStage->key === 'tes_mbti', $currentStage->key === 'siko_test' => [$user->hasPermission(Permissions::TEST_SEND_LINK), 'Admin HR'],
                $currentStage->key === InterviewStageMap::SCHEDULE_USER => [$user->hasPermission(Permissions::INTERVIEW_SCHEDULE_USER), 'Admin HR / Manajer HR'],
                $currentStage->key === InterviewStageMap::SCHEDULE_MANAGER => [$user->hasPermission(Permissions::INTERVIEW_SCHEDULE_MANAGER), 'Admin HR / Manajer HR'],
                $currentStage->key === InterviewStageMap::SCHEDULE_DIRECTOR => [$user->hasPermission(Permissions::INTERVIEW_SCHEDULE_DIRECTOR), 'Admin HR / Manajer HR'],
                $currentStage->key === 'wawancara_user' => [
                    ($currentStage->interviewer_id !== null && $currentStage->interviewer_id === $user->id)
                        || $user->hasPermission(Permissions::INTERVIEW_RESCHEDULE)
                        || $user->hasPermission(Permissions::INTERVIEW_DECIDE_USER),
                    $currentStage->interviewer_id ? ($currentStage->interviewer?->name ?? 'Pewawancara') : 'Pewawancara (Kepala Unit)',
                ],
                $currentStage->key === InterviewStageMap::MANAGER => [
                    $user->hasPermission(Permissions::INTERVIEW_DECIDE_MANAGER) || $user->hasPermission(Permissions::INTERVIEW_RESCHEDULE),
                    'Manajer HR',
                ],
                $currentStage->key === InterviewStageMap::DIRECTOR => [
                    $user->hasPermission(Permissions::INTERVIEW_DECIDE_DIRECTOR) || $user->hasPermission(Permissions::INTERVIEW_RESCHEDULE),
                    'Direktur',
                ],
                $currentStage->key === 'surat_penawaran' => [$user->hasPermission(Permissions::OFFERING_MANAGE), 'Admin HR'],
                $currentStage->key === 'mcu' => [$user->hasAnyPermission([Permissions::MCU_SCHEDULE, Permissions::MCU_DECIDE]), 'Admin HR'],
                $currentStage->key === 'onboarding' => [$user->hasAnyPermission([Permissions::ONBOARDING_INVITE, Permissions::ONBOARDING_COMPLETE]), 'Admin HR'],
                default => [true, null],
            };
        }

        $eligibleInterviewers = collect();
        if (in_array($currentStage?->key, [InterviewStageMap::SCHEDULE_USER, 'wawancara_user'], true)) {
            $deciderRoleIds = Permission::roleIdsWith(Permissions::INTERVIEW_DECIDE_USER);
            $eligibleInterviewers = User::where('is_active', true)
                ->whereIn('role_id', $deciderRoleIds === [] ? [-1] : $deciderRoleIds)
                ->whereHas('employee', fn ($q) => $q->where('unit_id', $lowongan->unit_id))
                ->get();
        }

        return view('vacancies.pipeline-show', compact(
            'lowongan',
            'application',
            'snapshotStages',
            'currentStage',
            'assignedTemplates',
            'assignedReadinessTemplates',
            'interviewTemplatesByStage',
            'interviewStages',
            'testAllReviewed',
            'isUserPic',
            'picLabel',
            'eligibleInterviewers',
        ));
    }

    /**
     * Render the read-only decision detail for a single pipeline stage.
     * Powers the general stage-detail modal on the candidate pipeline page.
     */
    public function stageDetail(Vacancy $lowongan, Application $application, ApplicationStage $stage): View
    {
        self::authorizeCandidateDetail(auth()->user(), $lowongan);

        abort_if($application->vacancy_id !== $lowongan->id, 404);
        abort_if($stage->application_id !== $application->id, 404);

        $application->load([
            'candidate',
            'testSubmission.answers.question.options',
            'testSubmission.answers.selectedOption',
            'testSubmission.snapshot',
            'discSubmission',
            'mbtiSubmission',
            'sikoSubmission',
            'offeringLetter',
            'mcuResult.reviewer',
            'onboardingResult',
        ]);

        $stage->load([
            'reviewedBy',
            'interviewer',
            'interviewResult.interviewer',
            'interviewResult.ratings.interviewTemplate',
            'interviewResult.readinessAnswers.interviewTemplate',
            'mcuResult.reviewer',
        ]);

        return view('vacancies.partials._detail-tahap', compact('lowongan', 'application', 'stage'));
    }

    public function exportPdf(Vacancy $lowongan, Application $application): Response
    {
        self::authorizeCandidateDetail(auth()->user(), $lowongan);
        abort_if($application->vacancy_id !== $lowongan->id, 404);

        Log::info('Candidate pipeline PDF exported', array_merge(LogContext::make(), [
            'vacancy_id' => $lowongan->id,
            'application_id' => $application->id,
        ]));

        $lowongan->load(['unit']);
        $application->load([
            'candidate.formalEducations',
            'candidate.informalEducations',
            'candidate.workExperiences',
            'candidate.organizationExperiences',
            'candidate.siblings',
            'candidate.spouses',
            'candidate.children',
            'candidate.languageSkills',
            'candidate.achievements',
            'socialMediaAccounts',
            'references',
        ]);

        $dataPdf = Pdf::loadView('vacancies.pdf.kandidat', compact('application', 'lowongan'))
            ->setPaper('a4')
            ->output();

        $pdfsToMerge = [$dataPdf];

        foreach ([$application->cv_path, $application->str_sip_path] as $path) {
            if (! $path) {
                continue;
            }

            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if ($ext !== 'pdf') {
                continue;
            }

            $contents = Storage::get($path);
            if ($contents) {
                $pdfsToMerge[] = $contents;
            }
        }

        if (count($pdfsToMerge) > 1) {
            try {
                $merger = new Merger;
                foreach ($pdfsToMerge as $pdf) {
                    $merger->addRaw($pdf);
                }
                $output = $merger->merge();
            } catch (\Exception) {
                $output = $dataPdf;
            }
        } else {
            $output = $dataPdf;
        }

        $candidate = $application->candidate;
        $filename = 'Kandidat_'.Str::slug($candidate->nama_lengkap).'_'.Str::slug($lowongan->judul_posisi).'_'.now()->format('Ymd').'.pdf';

        return response($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
