@php
    $application = $submission->application;
    $vacancy = $application->vacancy;
    $proofs1 = $submission->proof_paths_1 ?? [];
    $proofs2 = $submission->proof_paths_2 ?? [];
    $isCompleted = $stage->status === \App\Enums\ApplicationStageStatus::Selesai;
    $isFailed = $stage->status === \App\Enums\ApplicationStageStatus::Gagal;
    $linksReady = $submission->link_1 && $submission->link_2;
@endphp

<x-layouts.test
    title="Psikotes - {{ $vacancy->judul_posisi }}"
    heading="Psikotes"
    position="{{ $vacancy->judul_posisi }}"
    meta="Tes Eksternal"
>
    <div class="mx-auto w-full max-w-2xl space-y-4">

        @if (session('success'))
            <x-ui.alert tone="success" title="Berhasil">{{ session('success') }}</x-ui.alert>
        @endif

        @if ($errors->any())
            <x-ui.alert tone="danger" title="Periksa kembali">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        @if ($isFailed)
            <x-ui.card class="text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-[20px] font-bold text-red-500">×</span>
                <h1 class="ui-section-title mt-4">Tahap Tes Tidak Diloloskan</h1>
                <p class="ui-help mx-auto mt-2 max-w-md">Terima kasih atas waktu Anda. Berdasarkan hasil proses rekrutmen, Anda tidak dapat kami lanjutkan pada tahap ini.</p>
                <p class="mt-6 text-[12px] text-ink-4">Halaman ini dapat ditutup.</p>
            </x-ui.card>
        @elseif ($isCompleted)
            <x-ui.card class="text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#f0f7e6] text-[20px] font-bold text-secondary-dark">✓</span>
                <h1 class="ui-section-title mt-4">Bukti Psikotes Sudah Diterima</h1>
                <p class="ui-help mx-auto mt-2 max-w-md">Terima kasih. Bukti tes Anda telah kami terima dan proses seleksi dilanjutkan otomatis.</p>
                @if ($submission->proof_uploaded_at)
                    <div class="mt-6 rounded-xl bg-paper p-4 text-left">
                        <div class="flex justify-between gap-4 py-1 text-[14px]">
                            <span class="text-ink-3">Posisi</span>
                            <span class="text-right font-medium text-ink">{{ $vacancy->judul_posisi }}</span>
                        </div>
                        <div class="flex justify-between gap-4 py-1 text-[14px]">
                            <span class="text-ink-3">Waktu Pengiriman</span>
                            <span class="font-medium text-ink">{{ $submission->proof_uploaded_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                    </div>
                @endif
                <p class="mt-6 text-[12px] text-ink-4">Halaman ini dapat ditutup.</p>
            </x-ui.card>
        @elseif (! $linksReady)
            <x-ui.alert tone="warning" title="Link tes belum tersedia">Link tes eksternal belum lengkap dikirim oleh tim HR. Silakan hubungi tim HR RS Azra untuk informasi lebih lanjut.</x-ui.alert>
        @else
            <x-ui.card>
                <p class="ui-eyebrow">Tahap Psikotes</p>
                <h1 class="ui-title mt-3">Kerjakan Kedua Tes, Lalu Unggah Buktinya</h1>
                <p class="ui-help mt-2 max-w-xl">
                    Halo <span class="font-medium text-ink">{{ $application->candidate->nama_lengkap }}</span>,
                    psikotes untuk posisi <span class="font-medium text-ink">{{ $vacancy->judul_posisi }}</span> terdiri dari dua tes.
                    Kerjakan masing-masing tes, lalu unggah screenshot atau foto buktinya pada bagian yang sesuai di bawah ini.
                </p>

                <ol class="mt-7 flex" aria-label="Langkah pengerjaan psikotes">
                    <li class="relative flex-1 text-center">
                        <span class="absolute left-[calc(50%+18px)] right-[calc(-50%+18px)] top-4 h-px bg-line" aria-hidden="true"></span>
                        <span class="relative z-10 mx-auto flex h-8 w-8 items-center justify-center rounded-full bg-primary text-[13px] font-bold text-white shadow-sm">1</span>
                        <p class="mt-2 text-[12px] font-semibold text-ink-2">Kerjakan tes</p>
                        <p class="mt-0.5 text-[11px] text-ink-3">Link 1 &amp; Link 2</p>
                    </li>
                    <li class="relative flex-1 text-center">
                        <span class="absolute left-[calc(50%+18px)] right-[calc(-50%+18px)] top-4 h-px bg-line" aria-hidden="true"></span>
                        <span class="relative z-10 mx-auto flex h-8 w-8 items-center justify-center rounded-full bg-primary-50 text-[13px] font-bold text-primary ring-1 ring-primary/20">2</span>
                        <p class="mt-2 text-[12px] font-semibold text-ink-2">Unggah bukti</p>
                        <p class="mt-0.5 text-[11px] text-ink-3">Tiap link</p>
                    </li>
                    <li class="relative flex-1 text-center">
                        <span class="relative z-10 mx-auto flex h-8 w-8 items-center justify-center rounded-full bg-primary-50 text-[13px] font-bold text-primary ring-1 ring-primary/20">3</span>
                        <p class="mt-2 text-[12px] font-semibold text-ink-2">Seleksi berlanjut</p>
                        <p class="mt-0.5 text-[11px] text-ink-3">Otomatis</p>
                    </li>
                </ol>

            </x-ui.card>

            @if (! empty($proofs1) || ! empty($proofs2))
                <x-ui.card>
                    <h2 class="text-[14px] font-semibold text-ink">Bukti yang Sudah Diunggah</h2>
                    <p class="ui-help mt-1">Tahap belum selesai. Anda dapat mengunggah ulang bukti jika diperlukan.</p>
                    @if (! empty($proofs1))
                        <p class="mt-3 text-[12px] font-medium text-ink-3">Bukti Link 1</p>
                        <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-3">
                            @foreach ($proofs1 as $path)
                                <a href="{{ Storage::url($path) }}" target="_blank" rel="noopener noreferrer" class="overflow-hidden rounded-lg border border-line-2">
                                    <img src="{{ Storage::url($path) }}" alt="Bukti Link 1 {{ $loop->iteration }}" class="h-28 w-full object-cover">
                                </a>
                            @endforeach
                        </div>
                    @endif
                    @if (! empty($proofs2))
                        <p class="mt-3 text-[12px] font-medium text-ink-3">Bukti Link 2</p>
                        <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-3">
                            @foreach ($proofs2 as $path)
                                <a href="{{ Storage::url($path) }}" target="_blank" rel="noopener noreferrer" class="overflow-hidden rounded-lg border border-line-2">
                                    <img src="{{ Storage::url($path) }}" alt="Bukti Link 2 {{ $loop->iteration }}" class="h-28 w-full object-cover">
                                </a>
                            @endforeach
                        </div>
                    @endif
                </x-ui.card>
            @endif

            <x-ui.card>
                <h2 class="text-[14px] font-semibold text-ink">Tes &amp; Unggah Bukti</h2>
                <p class="ui-help mt-1">Buka tes pada tiap bagian, kerjakan, lalu unggah buktinya di bagian yang sama. Masing-masing 1–5 gambar (JPG, JPEG, PNG, atau WEBP), maksimal 5 MB per gambar.</p>

                @if ($submission->panduanUrl())
                    <div class="mt-4 rounded-xl border border-line-2 bg-paper/70 p-4">
                        <p class="text-[13px] font-semibold text-ink-2">Contoh gambar bukti yang benar</p>
                        <a href="{{ $submission->panduanUrl() }}" target="_blank" rel="noopener noreferrer" class="mt-3 block overflow-hidden rounded-lg border border-line-2">
                            <img src="{{ $submission->panduanUrl() }}" alt="Contoh gambar panduan bukti psikotes yang benar" class="w-full">
                        </a>
                    </div>
                @endif

                <form method="POST" action="{{ route('tes-siko.submit', $submission->token) }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <div class="rounded-2xl border border-line-2 bg-white p-4 shadow-[0_1px_2px_rgba(13,22,20,0.04),0_10px_24px_-16px_rgba(13,22,20,0.12)] transition focus-within:border-primary/40 focus-within:ring-4 focus-within:ring-primary/10 sm:p-5">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-[13px] font-bold text-white shadow-sm">1</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-[15px] font-semibold leading-snug text-ink">Tes Link 1</p>
                                <p class="mt-0.5 flex items-center gap-1 text-[12px] text-ink-3" title="{{ $submission->link_1 }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253"/></svg>
                                    <span class="truncate">{{ parse_url($submission->link_1, PHP_URL_HOST) }}</span>
                                </p>
                            </div>
                            <x-ui.button href="{{ $submission->link_1 }}" variant="secondary" class="order-3 w-full shrink-0 focus:outline-none focus-visible:ring-4 focus-visible:ring-primary/25 sm:order-none sm:w-auto" target="_blank" rel="noopener noreferrer">
                                Buka Link 1
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                            </x-ui.button>
                        </div>

                        <label for="proofs_1" class="group mt-5 flex cursor-pointer flex-col items-center gap-1.5 rounded-xl border-2 border-dashed border-line bg-paper/80 px-4 py-6 text-center transition hover:border-primary/60 hover:bg-primary-50/60 focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/15">
                            <span class="mb-1 flex h-11 w-11 items-center justify-center rounded-full bg-primary-50 text-primary" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </span>
                            <span class="text-[13px] font-semibold text-ink-2">Unggah bukti Link 1 <span class="text-red-500">*</span></span>
                            <span class="text-[12px] leading-relaxed text-ink-3">JPG, JPEG, PNG, atau WEBP &bull; Maks. 5 MB per gambar &bull; 1&ndash;5 gambar</span>
                            <span class="pointer-events-none mt-2 inline-flex items-center rounded-lg border border-line bg-white px-3 py-1.5 text-[12px] font-semibold text-primary shadow-sm">Pilih Gambar</span>
                        </label>
                        <input
                            id="proofs_1"
                            type="file"
                            name="proofs_1[]"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            multiple
                            required
                            class="sr-only"
                        >
                        <div id="preview-proofs_1" class="mt-3 hidden space-y-2 text-[12px] text-ink-3"></div>
                        @if (! empty($proofs1))
                            <p class="mt-1 text-[12px] text-amber-600">Sudah ada bukti terunggah untuk link ini. Mengunggah baru akan menggantikan bukti lama.</p>
                        @endif
                        @error('proofs_1')
                            <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
                        @enderror
                        @error('proofs_1.*')
                            <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-2xl border border-line-2 bg-white p-4 shadow-[0_1px_2px_rgba(13,22,20,0.04),0_10px_24px_-16px_rgba(13,22,20,0.12)] transition focus-within:border-primary/40 focus-within:ring-4 focus-within:ring-primary/10 sm:p-5">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-[13px] font-bold text-white shadow-sm">2</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-[15px] font-semibold leading-snug text-ink">Tes Link 2</p>
                                <p class="mt-0.5 flex items-center gap-1 text-[12px] text-ink-3" title="{{ $submission->link_2 }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253"/></svg>
                                    <span class="truncate">{{ parse_url($submission->link_2, PHP_URL_HOST) }}</span>
                                </p>
                            </div>
                            <x-ui.button href="{{ $submission->link_2 }}" variant="secondary" class="order-3 w-full shrink-0 focus:outline-none focus-visible:ring-4 focus-visible:ring-primary/25 sm:order-none sm:w-auto" target="_blank" rel="noopener noreferrer">
                                Buka Link 2
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                            </x-ui.button>
                        </div>

                        <label for="proofs_2" class="group mt-5 flex cursor-pointer flex-col items-center gap-1.5 rounded-xl border-2 border-dashed border-line bg-paper/80 px-4 py-6 text-center transition hover:border-primary/60 hover:bg-primary-50/60 focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/15">
                            <span class="mb-1 flex h-11 w-11 items-center justify-center rounded-full bg-primary-50 text-primary" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </span>
                            <span class="text-[13px] font-semibold text-ink-2">Unggah bukti Link 2 <span class="text-red-500">*</span></span>
                            <span class="text-[12px] leading-relaxed text-ink-3">JPG, JPEG, PNG, atau WEBP &bull; Maks. 5 MB per gambar &bull; 1&ndash;5 gambar</span>
                            <span class="pointer-events-none mt-2 inline-flex items-center rounded-lg border border-line bg-white px-3 py-1.5 text-[12px] font-semibold text-primary shadow-sm">Pilih Gambar</span>
                        </label>
                        <input
                            id="proofs_2"
                            type="file"
                            name="proofs_2[]"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            multiple
                            required
                            class="sr-only"
                        >
                        <div id="preview-proofs_2" class="mt-3 hidden space-y-2 text-[12px] text-ink-3"></div>
                        @if (! empty($proofs2))
                            <p class="mt-1 text-[12px] text-amber-600">Sudah ada bukti terunggah untuk link ini. Mengunggah baru akan menggantikan bukti lama.</p>
                        @endif
                        @error('proofs_2')
                            <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
                        @enderror
                        @error('proofs_2.*')
                            <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-ui.button type="submit" class="w-full focus:outline-none focus-visible:ring-4 focus-visible:ring-primary/25 active:bg-primary-dark disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto sm:px-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.125A59.769 59.769 0 0121.485 12 59.768 59.768 0 013.27 20.875L5.999 12zm0 0h7.5"/></svg>
                        Kirim Bukti &amp; Lanjut
                    </x-ui.button>
                </form>

                <script>
                    document.querySelectorAll('input[type="file"][id^="proofs_"]').forEach(function (input) {
                        var preview = document.getElementById('preview-' + input.id);
                        if (!preview) return;

                        input.addEventListener('change', function () {
                            preview.innerHTML = '';
                            preview.classList.toggle('hidden', input.files.length === 0);

                            Array.from(input.files).forEach(function (file) {
                                var row = document.createElement('div');
                                row.className = 'flex items-center gap-3 rounded-lg border border-line-2 bg-paper/70 px-3 py-2';

                                if (file.type.startsWith('image/')) {
                                    var thumb = document.createElement('img');
                                    thumb.src = URL.createObjectURL(file);
                                    thumb.alt = '';
                                    thumb.className = 'h-11 w-11 shrink-0 rounded-lg border border-line-2 object-cover';
                                    thumb.addEventListener('load', function () { URL.revokeObjectURL(thumb.src); });
                                    row.appendChild(thumb);
                                }

                                var label = document.createElement('span');
                                label.className = 'min-w-0 flex-1 truncate font-medium text-ink-2';
                                label.textContent = file.name;
                                row.appendChild(label);

                                var size = document.createElement('span');
                                size.className = 'shrink-0 text-ink-4';
                                size.textContent = file.size >= 1048576
                                    ? (file.size / 1048576).toFixed(1) + ' MB'
                                    : Math.max(1, Math.round(file.size / 1024)) + ' KB';
                                row.appendChild(size);

                                preview.appendChild(row);
                            });
                        });
                    });
                </script>
            </x-ui.card>

            <p class="px-1 text-center text-[11px] text-ink-4">Setelah bukti berhasil dikirim, halaman ini tidak dapat digunakan lagi untuk mengunggah bukti tambahan.</p>
        @endif
    </div>
</x-layouts.test>
