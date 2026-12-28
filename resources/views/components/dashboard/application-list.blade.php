@props(['applications', 'filters' => [], 'units' => collect(), 'vacancies' => collect(), 'scope' => 'none'])

<div class="bg-white rounded-xl p-5 mb-5">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
        <div class="flex items-baseline gap-2">
            <h2 class="text-sm font-semibold text-gray-800">Daftar Pengajuan</h2>
            <span class="text-[11px] text-gray-400">
                @if ($applications->isEmpty())
                    Menampilkan 0 pengajuan
                @else
                    Menampilkan {{ $applications->firstItem() }}–{{ $applications->lastItem() }} dari {{ number_format($applications->total()) }} pengajuan
                @endif
            </span>
        </div>
    </div>

    <div class="mb-3 pb-3 border-b border-gray-100">
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-2">
            <div class="min-w-[130px]">
                <label class="block text-[11px] font-medium text-gray-500 mb-1">Dari Tanggal</label>
                <input
                    type="date"
                    name="date_from"
                    value="{{ $filters['date_from'] ?? '' }}"
                    class="w-full text-xs border border-gray-200 rounded-md px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
            </div>
            <div class="min-w-[130px]">
                <label class="block text-[11px] font-medium text-gray-500 mb-1">Sampai Tanggal</label>
                <input
                    type="date"
                    name="date_to"
                    value="{{ $filters['date_to'] ?? '' }}"
                    class="w-full text-xs border border-gray-200 rounded-md px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
            </div>
            @if($scope !== 'unit')
                <div class="min-w-[170px]">
                    <label class="block text-[11px] font-medium text-gray-500 mb-1">Unit / Departemen</label>
                    <x-ui.searchable-select
                        name="unit_id"
                        :options="$units->map(fn ($unit) => ['id' => $unit->id, 'label' => $unit->nama])->values()"
                        :selected="$filters['unit_id'] ?? ''"
                        placeholder="Cari unit..."
                        all-label="Semua Unit"
                    />
                </div>
            @endif
            <div class="min-w-[190px] flex-1">
                <label class="block text-[11px] font-medium text-gray-500 mb-1">Lowongan</label>
                <x-ui.searchable-select
                    name="vacancy_id"
                    :options="$vacancies->map(fn ($vacancy) => ['id' => $vacancy->id, 'label' => $vacancy->judul_posisi])->values()"
                    :selected="$filters['vacancy_id'] ?? ''"
                    placeholder="Cari lowongan..."
                    all-label="Semua Lowongan"
                />
            </div>
            <div class="min-w-[180px]">
                <label class="block text-[11px] font-medium text-gray-500 mb-1">Cari</label>
                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Nama, posisi, atau unit..."
                    class="w-full text-xs border border-gray-200 rounded-md px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
            </div>
            <div class="w-[88px]">
                <label class="block text-[11px] font-medium text-gray-500 mb-1">Tampil</label>
                <select
                    name="per_page"
                    class="w-full text-xs border border-gray-200 rounded-md px-2 py-1.5 bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                    title="Jumlah data per halaman"
                >
                    @foreach ([10, 15, 25, 50] as $option)
                        <option value="{{ $option }}" @selected((int) ($filters['per_page'] ?? 15) === $option)>{{ $option }}/hal</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-3 py-1.5 rounded-md bg-primary text-white text-xs font-medium hover:bg-primary/90 transition-colors">Terapkan</button>
                @if(array_filter($filters, fn ($v) => $v !== null && $v !== ''))
                    <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-md border border-gray-200 text-gray-600 text-xs font-medium hover:bg-gray-50 transition-colors">Reset</a>
                @endif
            </div>
        </form>
    </div>

    @if ($applications->isEmpty())
        <p class="text-sm text-gray-400 text-center py-6">Belum ada data lamaran.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-xs border-collapse border border-gray-200">
                <thead>
                    <tr>
                        <th class="text-left font-semibold text-white bg-primary border border-gray-200 px-3 py-2">Tanggal Lamaran</th>
                        <th class="text-left font-semibold text-white bg-primary border border-gray-200 px-3 py-2">Nama</th>
                        <th class="text-left font-semibold text-white bg-primary border border-gray-200 px-3 py-2">Posisi</th>
                        <th class="text-left font-semibold text-white bg-primary border border-gray-200 px-3 py-2">Unit</th>
                        <th class="text-left font-semibold text-white bg-primary border border-gray-200 px-3 py-2">Pipeline Progress</th>
                        <th class="text-left font-semibold text-white bg-primary border border-gray-200 px-3 py-2">Tanggal Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $application)
                        @php
                            $stages = $application->stages;
                            $current = $application->currentStage();
                            $totalStages = $stages->count();
                            $completed = $stages->where('status', \App\Enums\ApplicationStageStatus::Selesai)->count();
                            $percent = $totalStages > 0 ? (int) round(($completed / $totalStages) * 100) : 0;
                            $tone = match ($current?->status) {
                                \App\Enums\ApplicationStageStatus::Gagal => 'bg-red-50 text-red-600',
                                \App\Enums\ApplicationStageStatus::Reserved => 'bg-amber-50 text-amber-700',
                                \App\Enums\ApplicationStageStatus::Aktif => 'bg-primary/10 text-primary',
                                \App\Enums\ApplicationStageStatus::Selesai => 'bg-green-50 text-green-700',
                                default => 'bg-gray-100 text-gray-500',
                            };
                            $pipelineUrl = route('lowongan.pipeline.show', [$application->vacancy, $application]);
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors cursor-pointer" onclick="if (!event.target.closest('a')) window.location = @js($pipelineUrl)">
                            <td class="border border-gray-200 px-3 py-2.5 text-gray-500 whitespace-nowrap">
                                {{ $application->created_at?->format('d M Y') ?? '—' }}
                            </td>
                            <td class="border border-gray-200 px-3 py-2.5 font-medium text-gray-800 whitespace-nowrap">
                                <a href="{{ $pipelineUrl }}" class="text-primary hover:underline">
                                    {{ $application->candidate?->nama_lengkap ?? '—' }}
                                </a>
                            </td>
                            <td class="border border-gray-200 px-3 py-2.5 text-gray-600 max-w-[180px] truncate" title="{{ $application->vacancy?->judul_posisi ?? '' }}">
                                {{ $application->vacancy?->judul_posisi ?? '—' }}
                            </td>
                            <td class="border border-gray-200 px-3 py-2.5 text-gray-500 max-w-[140px] truncate">
                                {{ $application->vacancy?->unit?->nama ?? '—' }}
                            </td>
                            <td class="border border-gray-200 px-3 py-2.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-24 shrink-0 bg-gray-100 rounded-full h-2 overflow-hidden">
                                        <div class="h-full bg-primary/80 rounded-full" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full {{ $tone }} font-medium">
                                        {{ $current?->nama ?? '—' }}
                                    </span>
                                    <span class="text-gray-400 shrink-0">{{ $completed }}/{{ $totalStages }}</span>
                                </div>
                            </td>
                            <td class="border border-gray-200 px-3 py-2.5 text-gray-500 whitespace-nowrap">
                                {{ $application->onboardingResult?->tanggal_bergabung?->format('d M Y') ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($applications->hasPages())
            <div class="mt-4 border-t border-gray-100 pt-3">
                {{ $applications->links() }}
            </div>
        @endif
    @endif
</div>
