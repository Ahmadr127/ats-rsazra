<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkflowTemplateRequest;
use App\Http\Requests\UpdateWorkflowTemplateRequest;
use App\Models\Stage;
use App\Models\WorkflowTemplate;
use App\Support\Permissions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WorkflowTemplateController extends Controller
{
    public function index(Request $request): View
    {
        $request->user()->requirePermission(Permissions::WORKFLOW_VIEW);

        $templates = WorkflowTemplate::with('stages')
            ->when(
                $request->q,
                fn ($q, $search) => $q->whereRaw('LOWER(nama) LIKE ?', ['%'.strtolower($search).'%']),
            )
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('workflow-templates.index', compact('templates'));
    }

    public function search(Request $request): JsonResponse
    {
        $request->user()->requirePermission(Permissions::WORKFLOW_VIEW);

        $q = strtolower(str_replace(['%', '_'], ['\\%', '\\_'], $request->string('q')));
        $query = WorkflowTemplate::when($q, fn ($query) => $query->whereRaw('LOWER(nama) LIKE ?', ["%{$q}%"]))
            ->orderBy('nama');

        $results = $query->limit(11)->get();
        $hasMore = $results->count() > 10;
        $results = $results->take(10)->map(fn ($t) => ['id' => $t->id, 'label' => $t->nama]);

        return response()->json(['results' => $results, 'has_more' => $hasMore]);
    }

    public function create(): View
    {
        auth()->user()->requirePermission(Permissions::WORKFLOW_CREATE);

        $stages = Stage::orderByDesc('is_locked_first')->orderBy('is_locked_last')->orderBy('nama')->get();

        return view('workflow-templates.create', compact('stages'));
    }

    public function store(StoreWorkflowTemplateRequest $request): RedirectResponse|Response
    {
        $stageIds = $request->validated()['stages'];

        $this->validateStageConstraints($stageIds);

        $template = WorkflowTemplate::create(['nama' => $request->validated()['nama']]);

        $this->syncStages($template, $stageIds);

        if ($request->boolean('popup')) {
            return response('<script>window.close()</script>');
        }

        return redirect()->route('template-alur.index')
            ->with('status', 'Template alur kerja berhasil dibuat.');
    }

    public function edit(WorkflowTemplate $templateAlur): View
    {
        auth()->user()->requirePermission(Permissions::WORKFLOW_UPDATE);

        $stages = Stage::orderByDesc('is_locked_first')->orderBy('is_locked_last')->orderBy('nama')->get();

        return view('workflow-templates.edit', compact('templateAlur', 'stages'));
    }

    public function update(UpdateWorkflowTemplateRequest $request, WorkflowTemplate $templateAlur): RedirectResponse
    {
        $request->user()->requirePermission(Permissions::WORKFLOW_UPDATE);

        $stageIds = $request->validated()['stages'];

        $this->validateStageConstraints($stageIds);

        $templateAlur->update(['nama' => $request->validated()['nama']]);

        $this->syncStages($templateAlur, $stageIds);

        return redirect()->route('template-alur.index')
            ->with('status', 'Template alur kerja berhasil diperbarui.');
    }

    public function destroy(WorkflowTemplate $templateAlur): RedirectResponse
    {
        auth()->user()->requirePermission(Permissions::WORKFLOW_DELETE);

        $templateAlur->delete();

        return redirect()->route('template-alur.index')
            ->with('status', 'Template alur kerja berhasil dihapus.');
    }

    private function syncStages(WorkflowTemplate $template, array $stageIds): void
    {
        $pivot = [];
        foreach ($stageIds as $position => $stageId) {
            $pivot[(int) $stageId] = ['position' => $position + 1];
        }
        $template->stages()->sync($pivot);
    }

    private function validateStageConstraints(array $stageIds): void
    {
        $stages = Stage::whereIn('id', $stageIds)->get()->keyBy('id');

        $firstId = (int) $stageIds[0];
        $lastId = (int) $stageIds[array_key_last($stageIds)];

        $firstStage = $stages[$firstId] ?? null;
        $lastStage = $stages[$lastId] ?? null;

        if (! $firstStage || ! $firstStage->is_locked_first) {
            throw ValidationException::withMessages([
                'stages' => 'Tahap pertama harus berupa "Lamaran".',
            ]);
        }

        if (! $lastStage || ! $lastStage->is_locked_last) {
            throw ValidationException::withMessages([
                'stages' => 'Tahap terakhir harus berupa "Onboarding".',
            ]);
        }

        foreach ($stages as $stage) {
            if ($stage->is_locked_first && $firstId !== $stage->id) {
                throw ValidationException::withMessages([
                    'stages' => 'Tahap "Lamaran" harus selalu berada di posisi pertama.',
                ]);
            }
            if ($stage->is_locked_last && $lastId !== $stage->id) {
                throw ValidationException::withMessages([
                    'stages' => 'Tahap "Onboarding" harus selalu berada di posisi terakhir.',
                ]);
            }
        }

        $orderedKeys = collect($stageIds)
            ->map(fn ($id) => $stages->get((int) $id)?->key)
            ->filter()
            ->values()
            ->all();

        $pairs = [
            'penjadwalan_wawancara_user' => 'wawancara_user',
            'penjadwalan_wawancara_manajer_hr' => 'wawancara_manajer_hr',
            'penjadwalan_wawancara_direktur' => 'wawancara_direktur',
        ];

        foreach ($pairs as $scheduleKey => $interviewKey) {
            $hasSchedule = in_array($scheduleKey, $orderedKeys, true);
            $hasInterview = in_array($interviewKey, $orderedKeys, true);

            if ($hasSchedule xor $hasInterview) {
                throw ValidationException::withMessages([
                    'stages' => 'Tahap penjadwalan wawancara harus berpasangan dengan tahap wawancaranya.',
                ]);
            }

            if ($hasSchedule && $hasInterview) {
                $schedulePos = array_search($scheduleKey, $orderedKeys, true);
                $interviewPos = array_search($interviewKey, $orderedKeys, true);

                if ($schedulePos > $interviewPos) {
                    throw ValidationException::withMessages([
                        'stages' => 'Tahap penjadwalan wawancara harus berada sebelum tahap wawancaranya.',
                    ]);
                }
            }
        }
    }
}
