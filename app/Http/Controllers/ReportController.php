<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStageStatus;
use App\Exports\ReportApplicationsExport;
use App\Models\Application;
use App\Models\Unit;
use App\Models\Vacancy;
use App\Support\Permissions;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $user->requirePermission(Permissions::REPORT_VIEW);

        $query = Application::query()
            ->with(['candidate', 'vacancy.unit', 'stages'])
            ->withCount('stages');

        // Search: nama kandidat / email / telepon / posisi
        $query->when($request->q, function ($q, $search) {
            $needle = '%'.strtolower(str_replace(['%', '_'], ['\%', '\_'], $search)).'%';
            $q->where(function ($qq) use ($needle) {
                $qq->whereHas('candidate', function ($c) use ($needle) {
                    $c->whereRaw('LOWER(nama_lengkap) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(no_telepon) LIKE ?', [$needle]);
                })->orWhereHas('vacancy', function ($v) use ($needle) {
                    $v->whereRaw('LOWER(judul_posisi) LIKE ?', [$needle]);
                });
            });
        });

        $query->when($request->vacancy_id, fn ($q, $vacancyId) => $q->where('vacancy_id', $vacancyId));
        $query->when($request->unit_id, fn ($q, $unitId) => $q->whereHas('vacancy', fn ($v) => $v->where('unit_id', $unitId)));

        $query->when($request->date_from, fn ($q, $date) => $q->whereDate('created_at', '>=', $date));
        $query->when($request->date_to, fn ($q, $date) => $q->whereDate('created_at', '<=', $date));

        // Status filter (derived from stages)
        $query->when($request->status, function ($q, $status) {
            switch ($status) {
                case 'gagal':
                    $q->whereHas('stages', fn ($s) => $s->where('status', ApplicationStageStatus::Gagal->value));
                    break;
                case 'ditangguhkan':
                    $q->whereHas('stages', fn ($s) => $s->where('status', ApplicationStageStatus::Reserved->value))
                        ->whereDoesntHave('stages', fn ($s) => $s->where('status', ApplicationStageStatus::Gagal->value));
                    break;
                case 'selesai':
                    $q->whereDoesntHave('stages', fn ($s) => $s->where('status', '!=', ApplicationStageStatus::Selesai->value));
                    break;
                case 'aktif':
                    $q->whereHas('stages', fn ($s) => $s->where('status', ApplicationStageStatus::Aktif->value))
                        ->whereDoesntHave('stages', fn ($s) => $s->where('status', ApplicationStageStatus::Gagal->value))
                        ->whereDoesntHave('stages', fn ($s) => $s->where('status', ApplicationStageStatus::Reserved->value));
                    break;
            }
        });

        $perPage = (int) $request->input('per_page', 20);
        if (! in_array($perPage, [10, 20, 50, 100], true)) {
            $perPage = 20;
        }

        $applications = $query
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        $units = Unit::orderBy('nama')->get(['id', 'nama']);
        $vacancies = Vacancy::with('unit')->orderByDesc('created_at')->get(['id', 'judul_posisi', 'unit_id']);

        return view('reports.index', compact('applications', 'units', 'vacancies'));
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $request->user()->requirePermission(Permissions::REPORT_VIEW);

        $ids = $this->selectedIds($request);
        $export = new ReportApplicationsExport($ids);
        $date = now()->format('d-m-Y');

        return Excel::download($export, "laporan-rekrutmen-{$date}.xlsx");
    }

    public function exportPdf(Request $request): Response
    {
        $request->user()->requirePermission(Permissions::REPORT_VIEW);

        $ids = $this->selectedIds($request);
        $applications = Application::with(['candidate', 'vacancy.unit', 'stages'])
            ->whereIn('id', $ids)
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView('exports.report-applications', compact('applications'));
        $pdf->setPaper('a4', 'landscape');

        $date = now()->format('d-m-Y');

        return $pdf->download("laporan-rekrutmen-{$date}.pdf");
    }

    /**
     * @return array<int, int>
     */
    private function selectedIds(Request $request): array
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        return array_values(array_unique($validated['ids']));
    }
}
