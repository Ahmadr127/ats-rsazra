<?php

namespace App\Notifications;

use App\Models\Application;
use App\Models\ApplicationStage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class WawancaraDijadwalkan extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Application $application,
        public readonly ApplicationStage $stage,
        public readonly bool $pengingatHariH = false,
    ) {}

    /**
     * Database channel only; the matching email is sent separately through
     * the editable DB email templates (wawancara_dijadwalkan_pic /
     * pengingat_hari_h_wawancara) via EmailNotificationService, like every
     * other email in this system.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        $this->application->loadMissing(['vacancy', 'candidate']);

        return [
            'application_id' => $this->application->id,
            'stage_id' => $this->stage->id,
            'vacancy_id' => $this->application->vacancy_id,
            'judul_posisi' => $this->application->vacancy->judul_posisi,
            'nama_kandidat' => $this->application->candidate->nama_lengkap,
            'jadwal_interview' => $this->stage->jadwal->toDateTimeString(),
            'lokasi_interview' => $this->stage->lokasi,
            'pengingat_hari_h' => $this->pengingatHariH,
        ];
    }
}
