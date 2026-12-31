<x-layouts.career
    :active="$active ?? 'lowongan'"
    :seo-title="$seoTitle ?? ($vacancy->judul_posisi.' - RS Azra')"
    :seo-description="$seoDescription ?? ''"
    :canonical="$canonical ?? null"
    :robots="$robots ?? 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1'"
>
@php
  $logo = $vacancy->unit?->logo_path ? asset('storage/'.$vacancy->unit->logo_path) : asset('images/logo.png');
  $applyUrl = route('karier.lamar', $vacancy);
  $shareUrl = route('lowongan-kerja.show', ['slug' => $vacancy->slug]);
  $companyAddress = \App\Models\SiteSetting::get('kontak_alamat', 'RS Azra Bogor');
  $companyEmail = \App\Models\SiteSetting::get('kontak_email', '');
  $companyPhone = \App\Models\SiteSetting::get('kontak_telepon', '');
@endphp

<div class="w-full bg-white">
  {{-- Banner --}}
  <div class="relative overflow-hidden bg-azra px-[8%] py-10 text-white [@media(max-width:30em)]:px-[5%] [@media(max-width:30em)]:py-8">
    <div class="relative z-[2]">
      <a href="{{ route('lowongan-kerja.index') }}" class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-[13px] font-medium text-white/95 backdrop-blur-sm transition hover:bg-white/15">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Lowongan
      </a>
      <p class="mt-5 text-[13px] font-semibold uppercase tracking-[0.18em] text-white/75">Detail Lowongan</p>
      <h1 class="mt-3 max-w-3xl text-[2rem] font-bold leading-tight tracking-[-0.01em] text-white [@media(max-width:48em)]:text-[1.6rem]">{{ $vacancy->judul_posisi }}</h1>
    </div>

    {{-- Dekorasi banner --}}
    <img src="{{ asset('images/landing/172-banner-decor-left.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute bottom-0 left-0 h-full w-auto max-w-[28%] object-contain object-left-bottom opacity-90">
    <img src="{{ asset('images/landing/173-banner-decor-right.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute bottom-0 right-0 h-full w-auto max-w-[28%] object-contain object-right-bottom opacity-90">
    <div class="pointer-events-none absolute left-0 top-[6rem] h-12 w-12 bg-[url('/images/landing/deco/hexagonal-light.b44b0d17.webp')] bg-contain bg-no-repeat opacity-20"></div>
    <div class="pointer-events-none absolute left-[3rem] top-[9rem] h-12 w-12 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')] bg-contain bg-no-repeat opacity-20"></div>
    <div class="pointer-events-none absolute left-[3rem] top-[6rem] h-12 w-12 bg-[url('/images/landing/deco/arrow-light.a3953044.webp')] bg-contain bg-no-repeat opacity-[0.07]"></div>
    <div class="pointer-events-none absolute left-[9rem] top-[3rem] h-12 w-12 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')] bg-contain bg-no-repeat opacity-[0.07]"></div>
    <div class="pointer-events-none absolute left-[6rem] top-[3rem] h-12 w-12 bg-[url('/images/landing/deco/arrow-light.a3953044.webp')] bg-contain bg-no-repeat opacity-[0.07]"></div>
    <div class="pointer-events-none absolute left-[6rem] top-[6rem] h-12 w-12 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')] bg-contain bg-no-repeat opacity-[0.07]"></div>
    <div class="pointer-events-none absolute left-[9rem] top-0 h-12 w-12 bg-[url('/images/landing/deco/arrow-light.a3953044.webp')] bg-contain bg-no-repeat opacity-20"></div>
    <div class="pointer-events-none absolute left-[6rem] top-0 h-12 w-12 bg-[url('/images/landing/deco/hexagonal-light.b44b0d17.webp')] bg-contain bg-no-repeat opacity-20"></div>
    <div class="pointer-events-none absolute right-[9rem] top-[6rem] h-12 w-12 bg-[url('/images/landing/deco/hexagonal-light.b44b0d17.webp')] bg-contain bg-no-repeat opacity-20"></div>
    <div class="pointer-events-none absolute right-[6rem] top-[9rem] h-12 w-12 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')] bg-contain bg-no-repeat opacity-20"></div>
    <div class="pointer-events-none absolute right-[6rem] top-[6rem] h-12 w-12 bg-[url('/images/landing/deco/arrow-light.a3953044.webp')] bg-contain bg-no-repeat opacity-[0.07]"></div>
    <div class="pointer-events-none absolute right-0 top-[3rem] h-12 w-12 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')] bg-contain bg-no-repeat opacity-[0.07]"></div>
    <div class="pointer-events-none absolute right-[3rem] top-[3rem] h-12 w-12 bg-[url('/images/landing/deco/arrow-light.a3953044.webp')] bg-contain bg-no-repeat opacity-[0.07]"></div>
    <div class="pointer-events-none absolute right-[3rem] top-[6rem] h-12 w-12 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')] bg-contain bg-no-repeat opacity-[0.07]"></div>
    <div class="pointer-events-none absolute right-0 top-0 h-12 w-12 bg-[url('/images/landing/deco/arrow-light.a3953044.webp')] bg-contain bg-no-repeat opacity-20"></div>
    <div class="pointer-events-none absolute right-[3rem] top-0 h-12 w-12 bg-[url('/images/landing/deco/hexagonal-light.b44b0d17.webp')] bg-contain bg-no-repeat opacity-20"></div>
  </div>

  {{-- Content --}}
  <div class="bg-[#f7fbfb] px-[8%] py-8 [@media(max-width:30em)]:px-[5%] [@media(max-width:30em)]:py-6">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
      <div class="min-w-0 space-y-6">
        {{-- Job summary card --}}
        <div class="rounded-2xl border border-[#e3eeee] bg-white p-6 shadow-[0_1px_2px_rgba(16,24,40,0.04)] [@media(max-width:30em)]:p-5">
          <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex min-w-0 items-start gap-4">
              <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-[#e6efee] bg-[#fbfefe] p-2.5 shadow-sm">
                <img src="{{ $logo }}" alt="{{ $vacancy->unit?->nama ?? 'RS Azra' }}" class="h-full w-full object-contain">
              </div>
              <div class="min-w-0">
                <p class="text-sm font-medium text-azra">{{ $vacancy->unit?->nama ?? 'RS Azra' }}</p>
                <h2 class="mt-1 text-[1.35rem] font-semibold leading-snug text-azra-ink">{{ $vacancy->judul_posisi }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-azra-muted">Bergabunglah bersama tim RS Azra dan berkontribusi memberikan layanan kesehatan terbaik.</p>
              </div>
            </div>
            <div class="hidden shrink-0 sm:block">
              <span class="inline-flex items-center rounded-full bg-[#eaf7f6] px-3 py-1 text-xs font-semibold text-azra">Lowongan Aktif</span>
            </div>
          </div>

          <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#edf3f3] bg-[#fbfdfd] px-4 py-3">
              <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-azra-muted">Jenis Pekerjaan</p>
              <p class="mt-1.5 text-sm font-semibold text-azra-ink">{{ $vacancy->jenis_pekerjaan?->label() ?? '-' }}</p>
            </div>
            <div class="rounded-xl border border-[#edf3f3] bg-[#fbfdfd] px-4 py-3">
              <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-azra-muted">Pendidikan</p>
              <p class="mt-1.5 text-sm font-semibold text-azra-ink">{{ $vacancy->lulusan?->label() ?? '-' }}</p>
            </div>
            <div class="rounded-xl border border-[#edf3f3] bg-[#fbfdfd] px-4 py-3">
              <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-azra-muted">Jumlah Posisi</p>
              <p class="mt-1.5 text-sm font-semibold text-azra-ink">{{ $vacancy->jumlah_posisi ?? '-' }} Orang</p>
            </div>
            <div class="rounded-xl border border-[#edf3f3] bg-[#fbfdfd] px-4 py-3">
              <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-azra-muted">Batas Lamaran</p>
              <p class="mt-1.5 text-sm font-semibold text-azra-ink">{{ optional($vacancy->tenggat_lamaran)->translatedFormat('d M Y') ?? '-' }}</p>
            </div>
          </div>
        </div>

        {{-- Description --}}
        <section class="rounded-2xl border border-[#e3eeee] bg-white p-6 shadow-[0_1px_2px_rgba(16,24,40,0.04)] [@media(max-width:30em)]:p-5">
          <div class="mb-5 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#eef8f7] text-azra">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
            </div>
            <div>
              <h2 class="text-[1.15rem] font-semibold text-azra-ink">Deskripsi Pekerjaan</h2>
              <p class="text-sm text-azra-muted">Tanggung jawab dan gambaran peran.</p>
            </div>
          </div>
          <div class="prose prose-sm max-w-none text-[15px] leading-7 text-[#4b5b5a] [&_ul]:my-3 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:my-3 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:mb-3 [&_li]:mb-1.5">
            {!! nl2br(e((string) $vacancy->deskripsi_pekerjaan)) !!}
          </div>
        </section>

        {{-- Qualification --}}
        <section class="rounded-2xl border border-[#e3eeee] bg-white p-6 shadow-[0_1px_2px_rgba(16,24,40,0.04)] [@media(max-width:30em)]:p-5">
          <div class="mb-5 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#eef8f7] text-azra">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.745 3.745 0 011.043 3.296A3.745 3.745 0 0121 12z"/></svg>
            </div>
            <div>
              <h2 class="text-[1.15rem] font-semibold text-azra-ink">Kualifikasi</h2>
              <p class="text-sm text-azra-muted">Persyaratan yang dibutuhkan untuk posisi ini.</p>
            </div>
          </div>
          <div class="prose prose-sm max-w-none text-[15px] leading-7 text-[#4b5b5a] [&_ul]:my-3 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:my-3 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:mb-3 [&_li]:mb-1.5">
            {!! nl2br(e((string) $vacancy->kualifikasi)) !!}
          </div>
        </section>
      </div>

      {{-- Sidebar --}}
      <aside class="space-y-5">
        <div class="sticky top-[5.5rem] space-y-5">
          <div class="overflow-hidden rounded-2xl border border-[#e3eeee] bg-white shadow-[0_1px_2px_rgba(16,24,40,0.04)]">
            @if(!empty($vacancy->flyer_path))
              <div class="flex items-center justify-between border-b border-[#edf3f3] px-5 py-4">
                <div>
                  <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-azra-muted">Poster Lowongan</p>
                  <p class="mt-1 text-sm text-azra-muted">Klik gambar untuk memperbesar</p>
                </div>
              </div>
              <button type="button" class="group block w-full bg-[#f7fbfb] p-3 text-left" onclick="document.getElementById('flyerModal').showModal()">
                <div class="overflow-hidden rounded-xl border border-[#e8efef] bg-white">
                  <img src="{{ $vacancy->flyerUrl() }}" alt="Poster lowongan {{ $vacancy->judul_posisi }}" class="aspect-[4/5] w-full object-contain transition duration-300 group-hover:scale-[1.01]" loading="lazy">
                </div>
              </button>

              <dialog id="flyerModal" class="m-auto w-[min(92vw,720px)] rounded-2xl border-0 bg-transparent p-0 backdrop:bg-black/70" onclick="if(event.target===this)this.close()">
                <div class="overflow-hidden rounded-2xl bg-white shadow-2xl">
                  <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                    <p class="text-sm font-semibold text-azra-ink">Poster Lowongan</p>
                    <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-800" onclick="document.getElementById('flyerModal').close()" aria-label="Tutup">
                      <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                  </div>
                  <div class="max-h-[82vh] overflow-auto bg-[#f7fbfb] p-3">
                    <img src="{{ $vacancy->flyerUrl() }}" alt="Poster lowongan {{ $vacancy->judul_posisi }}" class="mx-auto h-auto w-full rounded-lg object-contain">
                  </div>
                </div>
              </dialog>
            @endif

            <div class="space-y-3 p-4">
              <a href="{{ $applyUrl }}" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-azra px-6 text-sm font-semibold text-white shadow-[0_1px_2px_rgba(0,119,116,0.2)] transition hover:bg-azra-dark">Lamar Sekarang</a>
              <button type="button" onclick="navigator.share ? navigator.share({title: @js($vacancy->judul_posisi), url: @js($shareUrl)}) : (navigator.clipboard && navigator.clipboard.writeText(@js($shareUrl)).then(()=>alert('Link lowongan disalin.')))" class="inline-flex h-11 w-full items-center justify-center rounded-xl border border-[#cfe3e2] bg-white px-6 text-sm font-semibold text-azra transition hover:bg-[#f4fbfa]">
                Bagikan Lowongan
              </button>
            </div>
          </div>

          <div class="rounded-2xl border border-[#e3eeee] bg-white p-6 shadow-[0_1px_2px_rgba(16,24,40,0.04)]">
            <h3 class="text-base font-semibold text-azra-ink">Tentang RS Azra</h3>
            <p class="mt-3 text-sm leading-relaxed text-azra-muted">RS Azra Bogor berkomitmen memberikan pelayanan kesehatan yang aman, ramah, dan berkualitas.</p>
            <div class="mt-4 space-y-3 text-sm text-azra-muted">
              @if($companyAddress)
                <div class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg><span>{{ $companyAddress }}</span></div>
              @endif
              @if($companyEmail)
                <div class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg><span>{{ $companyEmail }}</span></div>
              @endif
              @if($companyPhone)
                <div class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg><span>{{ $companyPhone }}</span></div>
              @endif
            </div>
          </div>
        </div>
      </aside>
    </div>

    @if(($relatedVacancies ?? collect())->isNotEmpty())
      <section class="mt-8">
        <div class="mb-5 flex items-end justify-between gap-4">
          <div>
            <p class="text-[12px] font-semibold uppercase tracking-[0.12em] text-azra">Lowongan Lainnya</p>
            <h2 class="mt-2 text-[1.5rem] font-semibold text-azra-ink">Pekerjaan Terkait</h2>
          </div>
          <a href="{{ route('lowongan-kerja.index') }}" class="hidden text-sm font-medium text-azra hover:underline sm:inline-flex">Lihat semua</a>
        </div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
          @foreach($relatedVacancies as $related)
            @php
              $rDetail = route('lowongan-kerja.show', ['slug' => $related->slug]);
              $rLogo = $related->unit?->logo_path ? asset('storage/'.$related->unit->logo_path) : asset('images/logo.png');
            @endphp
            <article class="group rounded-2xl border border-[#e3eeee] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,40,0.04)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_10px_24px_rgba(16,24,40,0.08)]">
              <div class="flex items-start gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#e8efef] bg-[#fbfefe] p-1.5">
                  <img src="{{ $rLogo }}" alt="{{ $related->unit?->nama ?? 'RS Azra' }}" class="h-full w-full object-contain">
                </div>
                <div class="min-w-0">
                  <p class="text-xs font-medium text-azra-muted">{{ $related->unit?->nama ?? 'RS Azra' }}</p>
                  <h3 class="mt-1 text-[1rem] font-semibold leading-snug text-azra-ink group-hover:text-azra">
                    <a href="{{ $rDetail }}">{{ $related->judul_posisi }}</a>
                  </h3>
                </div>
              </div>
              <div class="mt-4 flex flex-wrap gap-2 text-[12px] text-azra-muted">
                <span class="rounded-full bg-[#f3f8f8] px-2.5 py-1">{{ $related->jenis_pekerjaan?->label() ?? '-' }}</span>
                <span class="rounded-full bg-[#f3f8f8] px-2.5 py-1">{{ $related->lulusan?->label() ?? '-' }}</span>
              </div>
              <div class="mt-5 flex items-center justify-between gap-3">
                <span class="text-xs text-azra-muted">Batas {{ optional($related->tenggat_lamaran)->translatedFormat('d M Y') ?? '-' }}</span>
                <a href="{{ $rDetail }}" class="inline-flex items-center gap-1 text-sm font-semibold text-azra hover:underline">
                  Lihat detail
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
              </div>
            </article>
          @endforeach
        </div>
      </section>
    @endif
  </div>
</div>

<x-career.sticky-search :action="route('lowongan-kerja.index')" />
</x-layouts.career>
