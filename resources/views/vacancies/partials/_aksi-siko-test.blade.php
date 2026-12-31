{{-- Aksi Tahap: Psikotes --}}
{{-- Variables: $application, $lowongan, $currentStage --}}

@php
    $submission = $application->sikoSubmission;
    $advanceable = $currentStage?->status->isAdvanceable() ?? false;
    $hasProof = $submission?->proof_uploaded_at !== null;
    $proofs1 = $submission?->proof_paths_1 ?? [];
    $proofs2 = $submission?->proof_paths_2 ?? [];
    $canEdit = $advanceable && ! $hasProof;
    $sentAt = $submission?->sent_at;
@endphp

<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 p-5">
        <div class="flex items-start justify-between gap-3 mb-3">
            <div>
                <h2 class="text-sm font-semibold text-gray-800">Psikotes</h2>
                <p class="text-xs text-gray-500 mt-0.5">Kirim dua link tes, lalu kandidat mengunggah bukti untuk tiap link. Tahap berlanjut otomatis setelah kedua bukti diunggah.</p>
            </div>
            @if ($advanceable)
                @if ($hasProof)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-green-100 text-green-700 shrink-0">Bukti diterima</span>
                @elseif ($sentAt)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-blue-100 text-blue-700 shrink-0">Link terkirim</span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-amber-100 text-amber-700 shrink-0">Link belum dikirim</span>
                @endif
            @elseif ($currentStage?->status === \App\Enums\ApplicationStageStatus::Selesai)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-green-100 text-green-700 shrink-0">Diloloskan</span>
            @elseif ($currentStage?->status === \App\Enums\ApplicationStageStatus::Gagal)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-red-100 text-red-600 shrink-0">Ditolak</span>
            @endif
        </div>

        @if ($canEdit)
            <form method="POST" action="{{ route('lowongan.lamaran.siko-test.kirim', [$lowongan, $application]) }}" enctype="multipart/form-data" class="space-y-3">
                @csrf

                <div>
                    <label for="link_1-siko" class="block text-[10px] font-medium text-gray-400 uppercase tracking-wide mb-1">Link 1</label>
                    <input
                        id="link_1-siko"
                        type="url"
                        name="link_1"
                        value="{{ old('link_1', $submission?->link_1) }}"
                        required
                        maxlength="2048"
                        placeholder="https://..."
                        class="w-full px-3 py-2 text-xs border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('link_1') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-white' }}"
                    >
                    @error('link_1')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="link_2-siko" class="block text-[10px] font-medium text-gray-400 uppercase tracking-wide mb-1">Link 2</label>
                    <input
                        id="link_2-siko"
                        type="url"
                        name="link_2"
                        value="{{ old('link_2', $submission?->link_2) }}"
                        required
                        maxlength="2048"
                        placeholder="https://..."
                        class="w-full px-3 py-2 text-xs border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('link_2') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-white' }}"
                    >
                    @error('link_2')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="catatan-siko" class="block text-[10px] font-medium text-gray-400 uppercase tracking-wide mb-1">Catatan untuk Kandidat <span class="normal-case text-gray-400">(opsional)</span></label>
                    <textarea
                        id="catatan-siko"
                        name="catatan"
                        rows="3"
                        maxlength="2000"
                        placeholder="Catatan ini akan tampil di email kandidat."
                        class="w-full px-3 py-2 text-xs border border-gray-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
                    >{{ old('catatan', $submission?->catatan) }}</textarea>
                    @error('catatan')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="panduan-siko" class="block text-[10px] font-medium text-gray-400 uppercase tracking-wide mb-1">Gambar Panduan Bukti <span class="normal-case text-gray-400">(opsional)</span></label>
                    <input
                        id="panduan-siko"
                        type="file"
                        name="panduan"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full px-3 py-2 text-xs border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('panduan') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-white' }}"
                    >
                    <p class="mt-1 text-[10px] text-gray-400">Contoh gambar bukti yang benar. Akan ditampilkan ke kandidat dan dilampirkan ke email. JPG, PNG, atau WEBP, maks. 5 MB.</p>
                    @error('panduan')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                    @if ($submission?->panduan_path)
                        <div class="mt-2">
                            <p class="text-[10px] font-medium text-gray-400 uppercase tracking-wide mb-1">Panduan Saat Ini</p>
                            <a href="{{ $submission->panduanUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-block overflow-hidden rounded-lg border border-gray-200">
                                <img src="{{ $submission->panduanUrl() }}" alt="Gambar panduan bukti psikotes" class="h-24 w-auto object-contain bg-gray-50">
                            </a>
                        </div>
                    @endif
                </div>

                @error('email')
                    <p class="text-[11px] text-red-600">{{ $message }}</p>
                @enderror

                <button type="submit" class="px-3 py-1.5 text-xs font-medium text-white bg-primary rounded-lg hover:bg-primary-dark transition-colors cursor-pointer">
                    {{ $sentAt ? 'Simpan & Kirim Ulang' : 'Simpan & Kirim Email' }}
                </button>
                <p class="text-[10px] text-gray-400">Kandidat akan menerima email berisi kedua link tes dan tautan halaman upload bukti.</p>
            </form>
        @endif

        @if ($hasProof)
            <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-[11px] text-green-700">
                Kandidat sudah mengunggah bukti pada {{ $submission->proof_uploaded_at->translatedFormat('d M Y, H:i') }}. Pipeline otomatis dilanjutkan.
            </div>
        @elseif ($advanceable && ! $sentAt)
            <p class="mt-2 text-[11px] text-amber-600">Kandidat belum dapat mengerjakan tes sampai link dikirim.</p>
        @endif

        @if ($advanceable)
            <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                <p class="text-[11px] text-gray-400">Tidak ada tombol Lanjutkan manual. Tahap berlanjut otomatis setelah kedua bukti diunggah.</p>
                @permission('application.fail')
                    <form method="POST" action="{{ route('lowongan.lamaran.gagal', [$lowongan, $application]) }}"
                          onsubmit="return confirm('Tolak kandidat ini? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors cursor-pointer">
                            Tolak
                        </button>
                    </form>
                @endpermission
            </div>
        @endif
    </div>

    @if ($submission)
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Informasi Tes</h3>
            <dl class="divide-y divide-gray-100">
                <div class="flex gap-3 py-2">
                    <dt class="w-32 shrink-0 text-[10px] font-medium text-gray-400 uppercase tracking-wide pt-0.5">Link 1</dt>
                    <dd class="text-xs text-gray-800 min-w-0 break-all">
                        @if ($submission->link_1)
                            <a href="{{ $submission->link_1 }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:text-primary-dark underline underline-offset-2">{{ $submission->link_1 }}</a>
                        @else
                            <span class="text-gray-400">Belum dikirim</span>
                        @endif
                    </dd>
                </div>
                <div class="flex gap-3 py-2">
                    <dt class="w-32 shrink-0 text-[10px] font-medium text-gray-400 uppercase tracking-wide pt-0.5">Link 2</dt>
                    <dd class="text-xs text-gray-800 min-w-0 break-all">
                        @if ($submission->link_2)
                            <a href="{{ $submission->link_2 }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:text-primary-dark underline underline-offset-2">{{ $submission->link_2 }}</a>
                        @else
                            <span class="text-gray-400">Belum dikirim</span>
                        @endif
                    </dd>
                </div>
                <div class="flex gap-3 py-2">
                    <dt class="w-32 shrink-0 text-[10px] font-medium text-gray-400 uppercase tracking-wide pt-0.5">Catatan</dt>
                    <dd class="text-xs text-gray-800 whitespace-pre-line">{{ $submission->catatan ?: '—' }}</dd>
                </div>
                <div class="flex gap-3 py-2">
                    <dt class="w-32 shrink-0 text-[10px] font-medium text-gray-400 uppercase tracking-wide pt-0.5">Dikirim</dt>
                    <dd class="text-xs text-gray-800">{{ $sentAt?->translatedFormat('d M Y, H:i') ?? '—' }}</dd>
                </div>
                <div class="flex gap-3 py-2">
                    <dt class="w-32 shrink-0 text-[10px] font-medium text-gray-400 uppercase tracking-wide pt-0.5">Gambar Panduan</dt>
                    <dd class="text-xs text-gray-800">
                        @if ($submission->panduan_path)
                            <a href="{{ $submission->panduanUrl() }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:text-primary-dark underline underline-offset-2">Lihat gambar panduan</a>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </dd>
                </div>
                <div class="flex gap-3 py-2">
                    <dt class="w-32 shrink-0 text-[10px] font-medium text-gray-400 uppercase tracking-wide pt-0.5">Status Bukti</dt>
                    <dd class="text-xs text-gray-800">
                        @if ($hasProof)
                            Diterima {{ $submission->proof_uploaded_at->translatedFormat('d M Y, H:i') }}
                        @else
                            <span class="text-amber-600">Belum diunggah</span>
                        @endif
                    </dd>
                </div>
            </dl>

            @if ($proofs1 !== [])
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <p class="text-[10px] font-medium text-gray-400 uppercase tracking-wide mb-2">Bukti Link 1</p>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($proofs1 as $path)
                            <a href="{{ Storage::url($path) }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden rounded-lg border border-gray-200">
                                <img src="{{ Storage::url($path) }}" alt="Bukti Link 1 {{ $loop->iteration }}" class="h-20 w-full object-cover">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($proofs2 !== [])
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <p class="text-[10px] font-medium text-gray-400 uppercase tracking-wide mb-2">Bukti Link 2</p>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($proofs2 as $path)
                            <a href="{{ Storage::url($path) }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden rounded-lg border border-gray-200">
                                <img src="{{ Storage::url($path) }}" alt="Bukti Link 2 {{ $loop->iteration }}" class="h-20 w-full object-cover">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
