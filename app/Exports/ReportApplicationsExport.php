<?php

namespace App\Exports;

use App\Enums\ApplicationStageStatus;
use App\Models\Application;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportApplicationsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    /**
     * @param  array<int, int|string>  $ids
     */
    public function __construct(private readonly array $ids)
    {
    }

    public function collection(): Collection
    {
        return Application::with(['candidate', 'vacancy.unit', 'stages'])
            ->whereIn('id', $this->ids)
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * @return array<string>
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Kandidat',
            'Email',
            'No. Telepon',
            'Jenis Kelamin',
            'Lowongan',
            'Unit',
            'Tanggal Lamaran',
            'Sumber Informasi',
            'Tahap Saat Ini',
            'Progress',
            'Status',
        ];
    }

    /**
     * @param  Application  $application
     * @return array<mixed>
     */
    public function map($application): array
    {
        static $no = 0;
        $no++;

        $failedStage = $application->stages->firstWhere('status', ApplicationStageStatus::Gagal);
        $reservedStage = $application->stages->firstWhere('status', ApplicationStageStatus::Reserved);
        $currentStage = $application->stages->firstWhere('status', ApplicationStageStatus::Aktif);
        $allCompleted = $application->stages->isNotEmpty() && $application->stages->every(fn ($s) => $s->status === ApplicationStageStatus::Selesai);

        if ($allCompleted) {
            $statusLabel = 'Selesai';
        } elseif ($failedStage) {
            $statusLabel = 'Tidak Lolos';
        } elseif ($reservedStage) {
            $statusLabel = 'Ditangguhkan';
        } else {
            $statusLabel = 'Aktif';
        }

        $stageName = $currentStage?->nama
            ?? $reservedStage?->nama
            ?? $failedStage?->nama
            ?? ($allCompleted ? 'Selesai' : '-');

        $doneCount = $application->stages->where('status', ApplicationStageStatus::Selesai)->count();
        $totalStages = $application->stages->count();

        return [
            $no,
            $application->candidate->nama_lengkap ?? '-',
            $application->candidate->email ?? '-',
            $application->candidate->no_telepon ?? '-',
            $application->candidate->jenis_kelamin?->value ?? $application->candidate->jenis_kelamin ?? '-',
            $application->vacancy->judul_posisi ?? '-',
            $application->vacancy->unit->nama ?? '-',
            $application->created_at?->format('d/m/Y H:i') ?? '-',
            $application->sumber_informasi ?: '-',
            $stageName,
            $doneCount.'/'.$totalStages,
            $statusLabel,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
