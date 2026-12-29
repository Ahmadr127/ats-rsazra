<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMcuScheduleRequest;
use App\Models\Application;
use App\Models\Vacancy;
use App\Services\EmailNotificationService;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;

class McuScheduleController extends Controller
{
    public function __construct(private readonly EmailNotificationService $emailNotificationService) {}

    public function store(StoreMcuScheduleRequest $request, Vacancy $lowongan, Application $application): RedirectResponse
    {
        $request->user()->requirePermission(Permissions::MCU_SCHEDULE);

        abort_if($application->vacancy_id !== $lowongan->id, 404);

        $application->load(['candidate', 'vacancy', 'stages']);

        $mcuStage = $application->stages->firstWhere('key', 'mcu');

        if (! $mcuStage || ! $mcuStage->status->isAdvanceable()) {
            return back()->withErrors(['jadwal' => 'Tidak ada tahap MCU aktif untuk kandidat ini.']);
        }

        if ($mcuStage->jadwal) {
            return back()->withErrors(['jadwal' => 'MCU sudah dijadwalkan sebelumnya.']);
        }

        $suratPengantarPath = $request->file('surat_pengantar')->store("mcu-surat-pengantar/{$application->id}", 'public');

        $mcuStage->update([
            'jadwal' => $request->validated('jadwal'),
            'lokasi' => $request->validated('lokasi'),
            'keterangan_mcu' => $request->validated('keterangan_mcu'),
            'surat_pengantar_path' => $suratPengantarPath,
        ]);

        $mcuStage->refresh();

        try {
            $this->emailNotificationService->dispatch(
                'instruksi_mcu',
                $application->candidate->email,
                [
                    'nama_kandidat' => $application->candidate->nama_lengkap,
                    'judul_lowongan' => $application->vacancy->judul_posisi,
                    'jadwal_mcu' => $mcuStage->jadwal->translatedFormat('l, d F Y H:i'),
                    'lokasi_mcu' => $mcuStage->lokasi,
                    'keterangan_mcu' => $mcuStage->keterangan_mcu ?? '',
                    'link_status' => route('karier.lamaran.status', $application->token),
                ],
                [
                    [
                        'disk' => 'public',
                        'path' => $suratPengantarPath,
                        'name' => 'Surat Pengantar MCU.pdf',
                        'mime' => 'application/pdf',
                    ],
                ],
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return back()
            ->with('success', 'MCU berhasil dijadwalkan dan notifikasi terkirim.');
    }
}
