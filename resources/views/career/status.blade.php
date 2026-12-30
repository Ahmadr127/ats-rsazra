<x-layouts.public title="Status Lamaran - RS Azra" main-class="w-full bg-paper">

<x-ui.page-hero
    eyebrow="Status Lamaran"
    title="{{ $application->vacancy->judul_posisi }}"
    lede="{{ $application->vacancy->unit->nama }}"
/>

@php
    $status = 'Aktif';
    $statusTone = 'info';
    $statusDesc = 'Lamaran Anda sedang diproses. Pantau halaman ini untuk pembaruan status.';

    if ($allCompleted) {
        $status = 'Selesai';
        $statusTone = 'success';
        $statusDesc = 'Selamat, seluruh tahapan seleksi Anda telah selesai.';
        if ($application->onboardingResult?->tanggal_bergabung) {
            $statusDesc .= ' Tanggal bergabung: '.$application->onboardingResult->tanggal_bergabung->translatedFormat('d F Y, H:i').'.';
        }
    } elseif ($failedStage) {
        $status = 'Tidak Lolos';
        $statusTone = 'danger';
        $statusDesc = 'Proses seleksi Anda berakhir pada tahap "'.$failedStage->nama.'". Terima kasih atas partisipasi Anda.';
    } elseif ($reservedStage) {
        $status = 'Ditangguhkan';
        $statusTone = 'warning';
        $statusDesc = 'Lamaran Anda ditangguhkan pada tahap "'.$reservedStage->nama.'". Tim HR dapat menghubungi Anda kembali untuk melanjutkan proses seleksi jika ada kesempatan yang sesuai.';
    } elseif ($currentStage) {
        $statusDesc = 'Lamaran Anda sedang berada pada tahap "'.$currentStage->nama.'".';
    }
@endphp

<div class="ui-shell grid w-full items-start gap-5 py-6 lg:grid-cols-2">
    <div class="space-y-5">
        <x-ui.card>
            <h2 class="ui-section-title">Status Lamaran</h2>
            <div class="mt-4">
                @if ($statusTone === 'success')
                    <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3">
                        <p class="text-sm font-semibold text-green-800">{{ $status }}</p>
                        <p class="mt-1 text-[13px] text-green-700">{{ $statusDesc }}</p>
                    </div>
                @elseif ($statusTone === 'danger')
                    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                        <p class="text-sm font-semibold text-red-800">{{ $status }}</p>
                        <p class="mt-1 text-[13px] text-red-700">{{ $statusDesc }}</p>
                    </div>
                @elseif ($statusTone === 'warning')
                    <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3">
                        <p class="text-sm font-semibold text-amber-800">{{ $status }}</p>
                        <p class="mt-1 text-[13px] text-amber-700">{{ $statusDesc }}</p>
                    </div>
                @else
                    <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3">
                        <p class="text-sm font-semibold text-blue-800">{{ $status }}</p>
                        <p class="mt-1 text-[13px] text-blue-700">{{ $statusDesc }}</p>
                    </div>
                @endif
            </div>
        </x-ui.card>

        <x-ui.card>
            <h2 class="ui-section-title">Informasi Pelamar</h2>
            <dl class="mt-4 divide-y divide-line-2">
                <div class="flex gap-4 py-2.5">
                    <dt class="ui-label w-32 shrink-0 pt-0.5">Nama</dt>
                    <dd class="text-[14px] font-medium text-ink">{{ $application->candidate->nama_lengkap }}</dd>
                </div>
                <div class="flex gap-4 py-2.5">
                    <dt class="ui-label w-32 shrink-0 pt-0.5">Email</dt>
                    <dd class="text-[14px] text-ink break-all">{{ $application->candidate->email ?? '—' }}</dd>
                </div>
                <div class="flex gap-4 py-2.5">
                    <dt class="ui-label w-32 shrink-0 pt-0.5">No. Telepon</dt>
                    <dd class="text-[14px] text-ink">{{ $application->candidate->no_telepon ?? '—' }}</dd>
                </div>
                <div class="flex gap-4 py-2.5">
                    <dt class="ui-label w-32 shrink-0 pt-0.5">Tanggal Lamaran</dt>
                    <dd class="text-[14px] text-ink">{{ $application->created_at?->translatedFormat('d F Y, H:i') ?? '—' }}</dd>
                </div>
            </dl>
        </x-ui.card>

        <x-ui.card>
            <h2 class="ui-section-title">Informasi Lowongan</h2>
            <dl class="mt-4 divide-y divide-line-2">
                <div class="flex gap-4 py-2.5">
                    <dt class="ui-label w-32 shrink-0 pt-0.5">Posisi</dt>
                    <dd class="text-[14px] font-medium text-ink">{{ $application->vacancy->judul_posisi }}</dd>
                </div>
                <div class="flex gap-4 py-2.5">
                    <dt class="ui-label w-32 shrink-0 pt-0.5">Unit</dt>
                    <dd class="text-[14px] text-ink">{{ $application->vacancy->unit->nama }}</dd>
                </div>
                <div class="flex gap-4 py-2.5">
                    <dt class="ui-label w-32 shrink-0 pt-0.5">Tipe Pekerjaan</dt>
                    <dd class="text-[14px] text-ink">{{ $application->vacancy->tipe_pekerjaan?->label() ?? '—' }}</dd>
                </div>
                <div class="flex gap-4 py-2.5">
                    <dt class="ui-label w-32 shrink-0 pt-0.5">Lokasi</dt>
                    <dd class="text-[14px] text-ink">{{ $application->vacancy->lokasi ?? '—' }}</dd>
                </div>
            </dl>
        </x-ui.card>

    </div>

    <x-ui.card>
        <h2 class="ui-section-title">Tahapan Seleksi</h2>
        <p class="mt-1 text-[12px] text-ink-4">Total {{ $application->stages->count() }} tahap.</p>
        @php
            $gagalPosition = $failedStage?->position;
        @endphp
        <ol class="mt-4">
            @foreach ($application->stages as $stage)
                @php
                    $isAfterGagal = $gagalPosition !== null && $stage->position > $gagalPosition;
                    $isCurrent = $stage->status === \App\Enums\ApplicationStageStatus::Aktif;
                @endphp
                <li class="flex gap-3 {{ $isAfterGagal ? 'opacity-40' : '' }}">
                    <div class="flex w-7 shrink-0 flex-col items-center">
                        @if ($stage->status === \App\Enums\ApplicationStageStatus::Selesai)
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-secondary text-[12px] font-bold text-white">✓</span>
                        @elseif ($stage->status === \App\Enums\ApplicationStageStatus::Aktif)
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary"><span class="h-2 w-2 rounded-full bg-white"></span></span>
                        @elseif ($stage->status === \App\Enums\ApplicationStageStatus::Reserved)
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-amber-500 text-[12px] font-bold text-white">!</span>
                        @elseif ($stage->status === \App\Enums\ApplicationStageStatus::Gagal)
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-red-600 text-[12px] font-bold text-white">×</span>
                        @else
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-paper-2 text-[12px] font-semibold text-ink-4">{{ $loop->iteration }}</span>
                        @endif
                        @unless ($loop->last)
                            <span class="my-1 w-px flex-1 bg-line-2"></span>
                        @endunless
                    </div>
                    <div class="min-w-0 flex-1 pb-5">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-[14px] font-medium {{ $isCurrent ? 'text-primary' : 'text-ink' }}">{{ $stage->nama }}</p>
                            <span class="shrink-0 text-[11px] uppercase tracking-wide
                                @if($stage->status === \App\Enums\ApplicationStageStatus::Selesai) text-green-700
                                @elseif($stage->status === \App\Enums\ApplicationStageStatus::Aktif) text-primary
                                @elseif($stage->status === \App\Enums\ApplicationStageStatus::Reserved) text-amber-700
                                @elseif($stage->status === \App\Enums\ApplicationStageStatus::Gagal) text-red-700
                                @else text-ink-4 @endif">
                                @if ($stage->status === \App\Enums\ApplicationStageStatus::Selesai)
                                    Selesai
                                @elseif ($stage->status === \App\Enums\ApplicationStageStatus::Aktif)
                                    Sedang berlangsung
                                @elseif ($stage->status === \App\Enums\ApplicationStageStatus::Reserved)
                                    Ditangguhkan
                                @elseif ($stage->status === \App\Enums\ApplicationStageStatus::Gagal)
                                    Tidak lolos
                                @else
                                    Menunggu
                                @endif
                            </span>
                        </div>

                        <div class="mt-1 space-y-0.5 text-[12px] text-ink-4">
                            @if ($stage->started_at)
                                <p>Mulai: {{ $stage->started_at->translatedFormat('d M Y, H:i') }}</p>
                            @endif
                            @if ($stage->completed_at)
                                <p>Selesai: {{ $stage->completed_at->translatedFormat('d M Y, H:i') }}</p>
                            @endif
                            @if (! $stage->started_at && ! $stage->completed_at && $stage->updated_at && $stage->status !== \App\Enums\ApplicationStageStatus::Pending)
                                <p>Diperbarui: {{ $stage->updated_at->translatedFormat('d M Y, H:i') }}</p>
                            @endif
                            @if ($stage->jadwal)
                                <p>Jadwal: {{ $stage->jadwal->translatedFormat('d M Y, H:i') }}</p>
                            @endif
                            @if ($stage->lokasi)
                                <p>Lokasi: {{ $stage->lokasi }}</p>
                            @endif
                        </div>

                        @if ($stage->status === \App\Enums\ApplicationStageStatus::Reserved)
                            <p class="mt-2 text-[12px] text-amber-700">Tahap ini sedang ditangguhkan. Tim HR dapat menghubungi Anda jika proses akan dilanjutkan.</p>
                        @elseif ($stage->status === \App\Enums\ApplicationStageStatus::Gagal)
                            <p class="mt-2 text-[12px] text-red-700">Anda belum dapat melanjutkan ke tahap berikutnya.</p>
                        @elseif ($stage->status === \App\Enums\ApplicationStageStatus::Aktif)
                            <p class="mt-2 text-[12px] text-primary">Tahap ini sedang diproses. Mohon menunggu informasi selanjutnya.</p>
                        @endif

                        @if ($stage->key === 'surat_penawaran' && $application->offeringLetter)
                            <button type="button" data-modal-open="modal-offering" class="mt-2 inline-flex items-center px-3 py-1.5 text-[12px] font-semibold text-primary border border-primary/30 rounded-lg hover:bg-primary/5 transition-colors cursor-pointer">
                                Lihat Detail Surat Penawaran
                            </button>
                        @endif
                        @if ($stage->key === 'mcu' && ($stage->jadwal || $stage->lokasi || $stage->keterangan_mcu || $stage->surat_pengantar_path || $application->mcuResult))
                            <button type="button" data-modal-open="modal-mcu" class="mt-2 inline-flex items-center px-3 py-1.5 text-[12px] font-semibold text-primary border border-primary/30 rounded-lg hover:bg-primary/5 transition-colors cursor-pointer">
                                Lihat Detail MCU
                            </button>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </x-ui.card>
</div>

<div class="ui-shell w-full pb-8">
    <div class="border-t border-line pt-5 flex items-center justify-between gap-4 flex-wrap">
        <a href="{{ route('home') }}" class="text-[13px] font-semibold text-primary hover:text-primary-dark">&larr; Lihat lowongan lainnya</a>
        <p class="text-[12px] text-ink-4">Simpan tautan halaman ini untuk memantau status lamaran Anda.</p>
    </div>
</div>

<script>
(function () {
    function openM(id) {
        var m = document.getElementById(id);
        if (m) { m.classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
    }
    function closeM(id) {
        var m = document.getElementById(id);
        if (m) { m.classList.add('hidden'); if (!document.querySelector('[id^="modal-"]:not(.hidden)')) document.body.style.overflow = ''; }
    }
    document.addEventListener('click', function (e) {
        var o = e.target.closest('[data-modal-open]');
        if (o) { openM(o.getAttribute('data-modal-open')); return; }
        var c = e.target.closest('[data-modal-close]');
        if (c) { closeM(c.getAttribute('data-modal-close')); }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id^="modal-"]').forEach(function (m) {
                if (!m.classList.contains('hidden')) m.classList.add('hidden');
            });
            document.body.style.overflow = '';
        }
    });
})();
</script>

@if ($application->offeringLetter)
    @php $offer = $application->offeringLetter; @endphp
    <div id="modal-offering" class="fixed inset-0 z-50 hidden" aria-hidden="true">
                <div class="absolute inset-0 bg-black/40" data-modal-close="modal-offering"></div>
                <div class="relative mx-auto my-8 w-[calc(100%-2rem)] max-w-2xl max-h-[calc(100vh-4rem)] overflow-y-auto rounded-2xl bg-white shadow-xl border border-line-2">
                    <div class="flex items-start justify-between gap-4 border-b border-line-2 px-5 py-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-wide text-ink-4">Detail</p>
                            <h3 class="text-lg font-semibold text-ink">Surat Penawaran</h3>
                        </div>
                        <button type="button" data-modal-close="modal-offering" class="rounded-lg px-2 py-1 text-[13px] text-ink-4 hover:bg-paper-2 hover:text-ink cursor-pointer">Tutup</button>
                    </div>
                    <div class="px-5 py-4">
                        <dl class="divide-y divide-line-2">
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Posisi Ditawarkan</dt><dd class="text-[14px] font-medium text-ink">{{ $offer->jabatan_ditawarkan }}</dd></div>
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Gaji</dt><dd class="text-[14px] text-ink">{{ $offer->gaji ? (is_numeric($offer->gaji) ? 'Rp '.number_format((float) $offer->gaji, 0, ',', '.') : $offer->gaji) : '—' }}</dd></div>
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Mulai Kerja</dt><dd class="text-[14px] text-ink">{{ $offer->tanggal_mulai?->translatedFormat('d F Y') ?? '—' }}</dd></div>
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Catatan</dt><dd class="text-[14px] text-ink whitespace-pre-line">{{ $offer->catatan ?: '—' }}</dd></div>
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Surat Penawaran</dt><dd class="text-[14px] text-ink">@if ($offer->suratUrl())<a href="{{ $offer->suratUrl() }}" target="_blank" rel="noopener" class="font-medium text-primary hover:text-primary-dark underline underline-offset-2">Lihat surat penawaran</a>@else<span class="text-ink-4">—</span>@endif</dd></div>
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Surat Bertanda Tangan</dt><dd class="text-[14px] text-ink">@if ($offer->suratTtdUrl())<a href="{{ $offer->suratTtdUrl() }}" target="_blank" rel="noopener" class="font-medium text-primary hover:text-primary-dark underline underline-offset-2">Lihat surat bertanda tangan</a>@elseif ($offer->status->value === 'accepted')<span class="text-amber-700">Belum diunggah</span>@else<span class="text-ink-4">—</span>@endif</dd></div>
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Dikirim</dt><dd class="text-[14px] text-ink">{{ $offer->sent_at?->translatedFormat('d F Y, H:i') ?? '—' }}</dd></div>
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Jawaban Anda</dt><dd class="text-[14px]">@php $offerBadge = match ($offer->status->value) { 'pending' => 'bg-amber-100 text-amber-800', 'accepted' => 'bg-green-100 text-green-700', 'rejected' => 'bg-red-100 text-red-600', default => 'bg-gray-100 text-gray-500' }; $answerLabel = match ($offer->status->value) { 'pending' => 'Belum menjawab', 'accepted' => 'Setuju / Menerima', 'rejected' => 'Tidak setuju / Menolak', default => $offer->status->label() }; @endphp <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-medium {{ $offerBadge }}">{{ $answerLabel }}</span></dd></div>
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Direspon</dt><dd class="text-[14px] text-ink">{{ $offer->responded_at?->translatedFormat('d F Y, H:i') ?? '—' }}</dd></div>
                            @if ($offer->rejection_reason)
                                <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Alasan Penolakan</dt><dd class="text-[14px] text-red-700 whitespace-pre-line">{{ $offer->rejection_reason }}</dd></div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        @endif

@php
    $mcuStage = $application->stages->firstWhere('key', 'mcu');
    $mcu = $application->mcuResult;
@endphp
@if ($mcuStage && ($mcuStage->jadwal || $mcuStage->lokasi || $mcuStage->keterangan_mcu || $mcuStage->surat_pengantar_path || $mcu))
    <div id="modal-mcu" class="fixed inset-0 z-50 hidden" aria-hidden="true">
                <div class="absolute inset-0 bg-black/40" data-modal-close="modal-mcu"></div>
                <div class="relative mx-auto my-8 w-[calc(100%-2rem)] max-w-2xl max-h-[calc(100vh-4rem)] overflow-y-auto rounded-2xl bg-white shadow-xl border border-line-2">
                    <div class="flex items-start justify-between gap-4 border-b border-line-2 px-5 py-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-wide text-ink-4">Detail</p>
                            <h3 class="text-lg font-semibold text-ink">Medical Check-Up (MCU)</h3>
                        </div>
                        <button type="button" data-modal-close="modal-mcu" class="rounded-lg px-2 py-1 text-[13px] text-ink-4 hover:bg-paper-2 hover:text-ink cursor-pointer">Tutup</button>
                    </div>
                    <div class="px-5 py-4">
                        <dl class="divide-y divide-line-2">
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Jadwal</dt><dd class="text-[14px] text-ink">{{ $mcuStage->jadwal?->translatedFormat('d F Y, H:i') ?? '—' }}</dd></div>
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Lokasi</dt><dd class="text-[14px] text-ink">{{ $mcuStage->lokasi ?: '—' }}</dd></div>
                            @if ($mcuStage->keterangan_mcu)
                                <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Keterangan</dt><dd class="text-[14px] text-ink whitespace-pre-line">{{ $mcuStage->keterangan_mcu }}</dd></div>
                            @endif
                            <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Surat Pengantar</dt><dd class="text-[14px] text-ink">@if ($mcuStage->surat_pengantar_path)<a href="{{ Storage::url($mcuStage->surat_pengantar_path) }}" target="_blank" rel="noopener" class="font-medium text-primary hover:text-primary-dark underline underline-offset-2">Lihat surat pengantar MCU</a>@else<span class="text-ink-4">—</span>@endif</dd></div>
                            @if ($mcu)
                                <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Hasil</dt><dd class="text-[14px] font-medium text-ink">{{ $mcu->keputusan->label() }}</dd></div>
                                <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Catatan Hasil</dt><dd class="text-[14px] text-ink whitespace-pre-line">{{ $mcu->catatan ?: '—' }}</dd></div>
                                <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Tanggal Hasil</dt><dd class="text-[14px] text-ink">{{ $mcu->submitted_at?->translatedFormat('d F Y, H:i') ?? '—' }}</dd></div>
                                <div class="flex gap-4 py-2.5"><dt class="ui-label w-36 shrink-0 pt-0.5">Dokumen MCU</dt><dd class="text-[14px] text-ink">@if ($mcu->dokumen_path)<a href="{{ Storage::url($mcu->dokumen_path) }}" target="_blank" rel="noopener" class="font-medium text-primary hover:text-primary-dark underline underline-offset-2">Lihat dokumen MCU</a>@else<span class="text-ink-4">—</span>@endif</dd></div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
@endif

</x-layouts.public>
