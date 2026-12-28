<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStageStatus;
use App\Http\Requests\UploadSikoTestProofRequest;
use App\Logging\LogContext;
use App\Models\SikoSubmission;
use App\Services\ApplicationPipelineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SikoTestController extends Controller
{
    public function __construct(private readonly ApplicationPipelineService $pipelineService) {}

    public function show(string $token): View
    {
        $submission = SikoSubmission::with([
            'application.stages',
            'application.vacancy',
        ])->where('token', $token)->firstOrFail();

        $stage = $submission->application->stages->firstWhere('key', 'siko_test');
        abort_if(! $stage, 404);

        return view('external-tests.show-siko', [
            'submission' => $submission,
            'stage' => $stage,
        ]);
    }

    public function submit(UploadSikoTestProofRequest $request, string $token): RedirectResponse
    {
        $submission = SikoSubmission::with([
            'application.stages',
            'application.candidate',
            'application.vacancy',
        ])->where('token', $token)->firstOrFail();

        $stage = $submission->application->stages->firstWhere('key', 'siko_test');
        abort_if(! $stage, 404);

        if ($stage->status === ApplicationStageStatus::Selesai) {
            return redirect()->route('tes-siko.show', $token);
        }

        if ($stage->status === ApplicationStageStatus::Gagal) {
            return back()->withErrors(['proofs_1' => 'Tahap tes ini sudah ditolak dan tidak dapat dilanjutkan.']);
        }

        if (! $stage->status->isAdvanceable()) {
            return back()->withErrors(['proofs_1' => 'Tahap tes ini sedang tidak aktif.']);
        }

        if (! $submission->link_1 || ! $submission->link_2) {
            return back()->withErrors(['proofs_1' => 'Link tes belum lengkap. Hubungi tim HR.']);
        }

        $newPaths1 = [];
        foreach ($request->file('proofs_1', []) as $file) {
            $newPaths1[] = $file->store("test-proofs/{$submission->application_id}", 'public');
        }

        $newPaths2 = [];
        foreach ($request->file('proofs_2', []) as $file) {
            $newPaths2[] = $file->store("test-proofs/{$submission->application_id}", 'public');
        }

        $oldPaths1 = $submission->proof_paths_1 ?? [];
        $oldPaths2 = $submission->proof_paths_2 ?? [];

        $submission->update([
            'proof_paths_1' => $newPaths1,
            'proof_paths_2' => $newPaths2,
            'proof_uploaded_at' => now(),
        ]);

        Storage::disk('public')->delete(array_merge($oldPaths1, $oldPaths2));

        try {
            $this->pipelineService->advance($submission->application);
        } catch (\RuntimeException $e) {
            return back()->withErrors(['proofs_1' => 'Bukti tes tersimpan, tetapi pipeline gagal dilanjutkan: '.$e->getMessage()]);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['proofs_1' => 'Bukti tes tersimpan, tetapi pipeline gagal dilanjutkan. Silakan unggah ulang bukti.']);
        }

        Log::info('Siko test proof uploaded', array_merge(LogContext::make(), [
            'submission_id' => $submission->id,
            'application_id' => $submission->application_id,
            'proof_count_1' => count($newPaths1),
            'proof_count_2' => count($newPaths2),
        ]));

        return redirect()
            ->route('tes-siko.show', $token)
            ->with('success', 'Bukti Siko Test berhasil dikirim. Tahap pipeline otomatis dilanjutkan.');
    }
}
