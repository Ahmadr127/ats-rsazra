{{-- Aksi Tahap: Penjadwalan Wawancara --}}
{{-- Variables: $application, $lowongan, $currentStage, $eligibleInterviewers --}}

@php
    $isPenjadwalanUser = $currentStage?->key === \App\Support\InterviewStageMap::SCHEDULE_USER;
    $schedulePermission = \App\Support\InterviewStageMap::schedulePermissionForStage($currentStage?->key ?? '');
    $canSchedule = $schedulePermission && auth()->user()->hasPermission($schedulePermission);
    $targetKey = \App\Support\InterviewStageMap::targetInterviewStageForSchedule($currentStage?->key ?? '');
    $targetNama = match ($targetKey) {
        \App\Support\InterviewStageMap::USER => 'Wawancara User',
        \App\Support\InterviewStageMap::MANAGER => 'Wawancara Manajer HR',
        \App\Support\InterviewStageMap::DIRECTOR => 'Wawancara Direktur',
        default => 'Wawancara',
    };
@endphp

@if ($errors->any())
    <div class="mb-4 px-4 py-2.5 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
        {{ $errors->first() }}
    </div>
@endif

<div class="bg-white rounded-xl border border-gray-100 p-5">
    <div class="flex items-start justify-between gap-3 mb-4">
        <div>
            <h2 class="text-sm font-semibold text-gray-800">Jadwalkan {{ $targetNama }}</h2>
            <p class="text-xs text-gray-500 mt-0.5">Isi jadwal untuk melanjutkan kandidat ke tahap {{ $targetNama }}.</p>
        </div>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-amber-100 text-amber-700 shrink-0">Menunggu jadwal</span>
    </div>

    @if ($canSchedule)
        <form action="{{ route('lowongan.wawancara.jadwal', [$lowongan, $application]) }}" method="POST">
            @csrf
            <div class="space-y-3 mb-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal & Waktu <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="jadwal" required value="{{ old('jadwal') }}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/40">
                    @error('jadwal')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Lokasi <span class="text-red-500">*</span></label>
                    <input type="text" name="lokasi" required value="{{ old('lokasi') }}" placeholder="Ruang Meeting Lt. 2 / Google Meet"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/40">
                    @error('lokasi')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @if ($isPenjadwalanUser)
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Pewawancara (Kepala Unit) <span class="text-red-500">*</span></label>
                        <select name="interviewer_id" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/40 bg-white">
                            <option value="">Pilih pewawancara...</option>
                            @foreach ($eligibleInterviewers as $u)
                                <option value="{{ $u->id }}" @selected(old('interviewer_id') == $u->id)>{{ $u->name }}</option>
                            @endforeach
                        </select>
                        @error('interviewer_id')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                        @if ($eligibleInterviewers->isEmpty())
                            <p class="text-[11px] text-amber-600 mt-1">Belum ada Kepala Unit aktif dengan akun di unit {{ $lowongan->unit->nama }}.</p>
                        @endif
                    </div>
                @endif
            </div>
            <button type="submit"
                class="w-full px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors ease-out duration-150 cursor-pointer">
                Simpan Jadwal & Lanjutkan
            </button>
        </form>
    @else
        <p class="text-sm text-gray-500">Anda tidak memiliki izin untuk menjadwalkan tahap ini.</p>
    @endif
</div>
