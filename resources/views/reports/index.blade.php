<x-layouts.app title="Laporan Rekrutmen">

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Laporan Rekrutmen</h1>
    <p class="text-sm text-gray-500 mt-1">Ringkasan dan detail lamaran kandidat berdasarkan filter.</p>
</div>

{{-- Filters --}}
<div class="bg-white rounded-xl border border-gray-100 p-4 mb-6">
    @php
        $statusOptions = [
            ['id' => 'aktif', 'label' => 'Aktif'],
            ['id' => 'ditangguhkan', 'label' => 'Ditangguhkan'],
            ['id' => 'gagal', 'label' => 'Tidak Lolos'],
            ['id' => 'selesai', 'label' => 'Selesai'],
        ];
        $unitOptions = $units->map(fn ($u) => ['id' => (string) $u->id, 'label' => $u->nama])->values()->all();
        $vacancyOptions = $vacancies->map(fn ($v) => [
            'id' => (string) $v->id,
            'label' => $v->judul_posisi.($v->unit ? ' — '.$v->unit->nama : ''),
        ])->values()->all();
        $perPageOptions = collect([10, 20, 50, 100])->map(fn ($n) => ['id' => (string) $n, 'label' => $n.' / halaman'])->values()->all();
    @endphp
    <form method="GET" action="{{ route('laporan.index') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">
        <div>
            <label class="block text-[11px] font-medium text-gray-500 uppercase tracking-wide mb-1">Pencarian</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama / email / telepon / posisi"
                   class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/40">
        </div>
        <div>
            <x-autocomplete-select
                name="status"
                label="Status"
                :options="$statusOptions"
                :value="request('status')"
                placeholder="Semua status"
                labelClass="block text-[11px] font-medium text-gray-500 uppercase tracking-wide mb-1"
            />
        </div>
        <div>
            <x-autocomplete-select
                name="unit_id"
                label="Unit"
                :options="$unitOptions"
                :value="request('unit_id')"
                placeholder="Semua unit"
                labelClass="block text-[11px] font-medium text-gray-500 uppercase tracking-wide mb-1"
            />
        </div>
        <div>
            <x-autocomplete-select
                name="vacancy_id"
                label="Lowongan"
                :options="$vacancyOptions"
                :value="request('vacancy_id')"
                placeholder="Semua lowongan"
                labelClass="block text-[11px] font-medium text-gray-500 uppercase tracking-wide mb-1"
            />
        </div>
        <div>
            <label class="block text-[11px] font-medium text-gray-500 uppercase tracking-wide mb-1">Tanggal Dari</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/40">
        </div>
        <div>
            <label class="block text-[11px] font-medium text-gray-500 uppercase tracking-wide mb-1">Tanggal Sampai</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/40">
        </div>
        <div>
            <x-autocomplete-select
                name="per_page"
                label="Data per Halaman"
                :options="$perPageOptions"
                :value="(string) request('per_page', 20)"
                placeholder="20 / halaman"
                labelClass="block text-[11px] font-medium text-gray-500 uppercase tracking-wide mb-1"
            />
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-dark transition-colors cursor-pointer">
                Terapkan Filter
            </button>
            <a href="{{ route('laporan.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-sm font-medium text-gray-700">Data Lamaran</p>
            <p class="text-xs text-gray-500">Menampilkan {{ $applications->firstItem() ?? 0 }}–{{ $applications->lastItem() ?? 0 }} dari {{ $applications->total() }} data</p>
        </div>
        <div class="flex items-center gap-2">
            <form id="report-export-form" method="POST" class="flex items-center gap-2">
                @csrf
                <div id="report-export-ids"></div>
                <button type="submit" formaction="{{ route('laporan.export.excel') }}"
                        class="px-3 py-2 text-xs font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors cursor-pointer"
                        onclick="return submitReportExport(event)">
                    Export Excel
                </button>
                <button type="submit" formaction="{{ route('laporan.export.pdf') }}"
                        class="px-3 py-2 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors cursor-pointer"
                        onclick="return submitReportExport(event)">
                    Export PDF
                </button>
            </form>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">
                        <input type="checkbox" id="report-check-all" class="rounded border-gray-300 text-primary focus:ring-primary/30 cursor-pointer">
                    </th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">No</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Kandidat</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Email</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">No. Telepon</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Jenis Kelamin</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Lowongan</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Unit</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Tgl Lamaran</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Sumber</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Tahap Saat Ini</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Progress</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Status</th>
                    <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($applications as $application)
                    @php
                        $failedStage = $application->stages->firstWhere('status', \App\Enums\ApplicationStageStatus::Gagal);
                        $reservedStage = $application->stages->firstWhere('status', \App\Enums\ApplicationStageStatus::Reserved);
                        $currentStage = $application->stages->firstWhere('status', \App\Enums\ApplicationStageStatus::Aktif);
                        $allCompleted = $application->stages->isNotEmpty() && $application->stages->every(fn ($s) => $s->status === \App\Enums\ApplicationStageStatus::Selesai);

                        if ($allCompleted) {
                            $statusLabel = 'Selesai';
                            $statusClass = 'bg-green-100 text-green-700';
                        } elseif ($failedStage) {
                            $statusLabel = 'Tidak Lolos';
                            $statusClass = 'bg-red-100 text-red-700';
                        } elseif ($reservedStage) {
                            $statusLabel = 'Ditangguhkan';
                            $statusClass = 'bg-amber-100 text-amber-800';
                        } else {
                            $statusLabel = 'Aktif';
                            $statusClass = 'bg-blue-100 text-blue-700';
                        }

                        $stageName = $currentStage?->nama
                            ?? $reservedStage?->nama
                            ?? $failedStage?->nama
                            ?? ($allCompleted ? 'Selesai' : '—');
                        $doneCount = $application->stages->where('status', \App\Enums\ApplicationStageStatus::Selesai)->count();
                        $totalStages = $application->stages->count();
                    @endphp
                    <tr class="hover:bg-gray-50/60">
                        <td class="px-4 py-3">
                            <input type="checkbox" name="ids[]" value="{{ $application->id }}" class="report-row-check rounded border-gray-300 text-primary focus:ring-primary/30 cursor-pointer">
                        </td>
                        <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ ($applications->firstItem() ?? 0) + $loop->index }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ $application->candidate->nama_lengkap ?? '—' }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $application->candidate->email ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $application->candidate->no_telepon ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $application->candidate->jenis_kelamin?->value ?? $application->candidate->jenis_kelamin ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $application->vacancy->judul_posisi ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $application->vacancy->unit->nama ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $application->created_at?->format('d M Y, H:i') ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $application->sumber_informasi ?: '—' }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $stageName }}</td>
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $doneCount }}/{{ $totalStages }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                @permission('vacancy.candidate-detail')
                                    @if ($application->vacancy)
                                        <a href="{{ route('lowongan.pipeline.show', [$application->vacancy, $application]) }}"
                                           class="text-xs font-medium text-primary hover:text-primary-dark underline underline-offset-2">Pipeline</a>
                                    @endif
                                @endpermission
                                <a href="{{ route('karier.lamaran.status', $application->token) }}" target="_blank" rel="noopener"
                                   class="text-xs font-medium text-gray-600 hover:text-gray-800 underline underline-offset-2">Status Publik</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="px-4 py-10 text-center text-sm text-gray-500">Tidak ada data lamaran untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($applications->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $applications->links() }}
        </div>
    @endif
</div>

<script>
    (function () {
        var checkAll = document.getElementById('report-check-all');
        var rowChecks = function () { return Array.prototype.slice.call(document.querySelectorAll('.report-row-check')); };

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                rowChecks().forEach(function (cb) { cb.checked = checkAll.checked; });
            });
        }

        document.addEventListener('change', function (e) {
            if (!e.target.classList || !e.target.classList.contains('report-row-check') || !checkAll) return;
            var boxes = rowChecks();
            checkAll.checked = boxes.length > 0 && boxes.every(function (cb) { return cb.checked; });
            checkAll.indeterminate = !checkAll.checked && boxes.some(function (cb) { return cb.checked; });
        });

        window.submitReportExport = function () {
            var selected = rowChecks().filter(function (cb) { return cb.checked; });
            if (selected.length === 0) {
                alert('Pilih minimal satu data untuk diekspor.');
                return false;
            }
            var container = document.getElementById('report-export-ids');
            container.innerHTML = '';
            selected.forEach(function (cb) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                container.appendChild(input);
            });
            return true;
        };
    })();
</script>

</x-layouts.app>
