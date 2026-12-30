<?php

namespace App\Console\Commands;

use App\Enums\ApplicationStageStatus;
use App\Models\ApplicationStage;
use App\Notifications\WawancaraDijadwalkan;
use App\Services\EmailNotificationService;
use App\Support\InterviewStageMap;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class PengingatWawancaraHariIni extends Command
{
    protected $signature = 'notifikasi:pengingat-wawancara-hari-ini';

    protected $description = 'Kirim pengingat hari-H wawancara ke PIC tahap wawancara yang terjadwal hari ini';

    public function __construct(private readonly EmailNotificationService $emailNotificationService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $stages = ApplicationStage::query()
            ->whereIn('key', InterviewStageMap::keys())
            ->where('status', ApplicationStageStatus::Aktif)
            ->whereDate('jadwal', now()->toDateString())
            ->with(['application.candidate', 'application.vacancy', 'activeInterviewResult'])
            ->get()
            ->reject(fn (ApplicationStage $stage) => $stage->hasInterviewResult());

        if ($stages->isEmpty()) {
            $this->info('Tidak ada wawancara yang terjadwal hari ini.');

            return Command::SUCCESS;
        }

        $terkirim = 0;

        foreach ($stages as $stage) {
            try {
                $application = $stage->application;

                foreach (InterviewStageMap::scheduleNotificationRecipients($stage) as $recipient) {
                    $sudahDikirim = DB::table('notifications')
                        ->where('notifiable_type', $recipient->getMorphClass())
                        ->where('notifiable_id', $recipient->id)
                        ->where('type', WawancaraDijadwalkan::class)
                        ->where('data->pengingat_hari_h', true)
                        ->where('data->stage_id', $stage->id)
                        ->where('data->jadwal_interview', $stage->jadwal->toDateTimeString())
                        ->exists();

                    if ($sudahDikirim) {
                        continue;
                    }

                    Notification::send([$recipient], new WawancaraDijadwalkan($application, $stage, pengingatHariH: true));

                    if ($recipient->email) {
                        $this->emailNotificationService->dispatch('pengingat_hari_h_wawancara', $recipient->email, [
                            'nama_penerima' => $recipient->name,
                            'nama_kandidat' => $application->candidate->nama_lengkap,
                            'judul_lowongan' => $application->vacancy->judul_posisi,
                            'tanggal_interview' => $stage->jadwal->translatedFormat('l, d F Y H:i'),
                            'lokasi_interview' => $stage->lokasi ?? '-',
                            'link_pipeline' => route('lowongan.pipeline.show', [$application->vacancy, $application]),
                        ]);
                    }

                    $terkirim++;
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->info("Pengingat hari-H wawancara terkirim: {$terkirim} notifikasi.");

        return Command::SUCCESS;
    }
}
