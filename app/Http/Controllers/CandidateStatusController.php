<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\View\View;

class CandidateStatusController extends Controller
{
    public function show(string $token): View
    {
        $application = Application::where('token', $token)
            ->with(['candidate', 'vacancy.unit', 'stages', 'onboardingResult', 'offeringLetter', 'mcuResult'])
            ->firstOrFail();

        $currentStage = $application->currentStage();
        $failedStage = $application->stages->firstWhere('status', \App\Enums\ApplicationStageStatus::Gagal);
        $reservedStage = $application->stages->firstWhere('status', \App\Enums\ApplicationStageStatus::Reserved);
        $allCompleted = $application->stages->isNotEmpty()
            && $application->stages->every(fn ($stage) => $stage->status === \App\Enums\ApplicationStageStatus::Selesai);

        return view('career.status', compact('application', 'currentStage', 'failedStage', 'reservedStage', 'allCompleted'));
    }
}
