<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 4px 0; }
        .meta { font-size: 10px; color: #666; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; vertical-align: top; }
        th { background: #f3f4f6; font-size: 9px; text-transform: uppercase; }
    </style>
</head>
<body>
    <h1>Laporan Rekrutmen</h1>
    <div class="meta">Dicetak: {{ now()->format('d M Y, H:i') }} | Total: {{ $applications->count() }} data</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kandidat</th>
                <th>Email</th>
                <th>No. Telepon</th>
                <th>Jenis Kelamin</th>
                <th>Lowongan</th>
                <th>Unit</th>
                <th>Tgl Lamaran</th>
                <th>Sumber</th>
                <th>Tahap Saat Ini</th>
                <th>Progress</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($applications as $application)
                @php
                    $failedStage = $application->stages->firstWhere('status', \App\Enums\ApplicationStageStatus::Gagal);
                    $reservedStage = $application->stages->firstWhere('status', \App\Enums\ApplicationStageStatus::Reserved);
                    $currentStage = $application->stages->firstWhere('status', \App\Enums\ApplicationStageStatus::Aktif);
                    $allCompleted = $application->stages->isNotEmpty() && $application->stages->every(fn ($s) => $s->status === \App\Enums\ApplicationStageStatus::Selesai);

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
                    $doneCount = $application->stages->where('status', \App\Enums\ApplicationStageStatus::Selesai)->count();
                    $totalStages = $application->stages->count();
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $application->candidate->nama_lengkap ?? '-' }}</td>
                    <td>{{ $application->candidate->email ?? '-' }}</td>
                    <td>{{ $application->candidate->no_telepon ?? '-' }}</td>
                    <td>{{ $application->candidate->jenis_kelamin?->value ?? $application->candidate->jenis_kelamin ?? '-' }}</td>
                    <td>{{ $application->vacancy->judul_posisi ?? '-' }}</td>
                    <td>{{ $application->vacancy->unit->nama ?? '-' }}</td>
                    <td>{{ $application->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $application->sumber_informasi ?: '-' }}</td>
                    <td>{{ $stageName }}</td>
                    <td>{{ $doneCount }}/{{ $totalStages }}</td>
                    <td>{{ $statusLabel }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
