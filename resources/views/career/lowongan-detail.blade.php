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
@endphp
<div style="height: 100%;">
  <div class="flex h-full flex-wrap overflow-hidden p-0">
    <div class="h-full w-full bg-white">
      <div class="border-b border-[#e9e9e9] bg-[#f8fafa] px-[8%] py-6 [@media(max-width:30em)]:px-[5%]">
        <a href="{{ route('lowongan-kerja.index') }}" class="inline-flex items-center gap-1 text-sm text-azra hover:underline">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
          Kembali ke daftar lowongan
        </a>

        <div class="mt-5 flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
          <div class="flex min-w-0 items-start gap-4">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-[0.75rem] border border-azra-line bg-white p-2">
              <img src="{{ $logo }}" alt="{{ $vacancy->unit?->nama ?? 'RS Azra' }}" class="h-full w-full object-contain">
            </div>
            <div class="min-w-0">
              <p class="text-sm font-medium text-azra">{{ $vacancy->unit?->nama ?? 'RS Azra' }}</p>
              <h1 class="mt-1 text-[1.75rem] font-bold leading-tight text-azra-ink [@media(max-width:30em)]:text-[1.4rem]">{{ $vacancy->judul_posisi }}</h1>
              <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-sm text-azra-muted">
                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>{{ $vacancy->jenis_pekerjaan?->label() ?? '-' }}</span>
                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>{{ $vacancy->lulusan?->label() ?? '-' }}</span>
                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>{{ $vacancy->lokasi_penempatan ?? 'RS Azra' }}</span>
                <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Batas lamaran: {{ optional($vacancy->tenggat_lamaran)->translatedFormat('d F Y') ?? '-' }}</span>
              </div>
            </div>
          </div>
          <div class="flex shrink-0 gap-3">
            <a href="{{ $applyUrl }}" class="inline-flex h-11 items-center justify-center rounded-[0.375rem] bg-azra px-6 text-sm font-semibold text-white hover:bg-azra-dark">Lamar Sekarang</a>
            <button type="button" onclick="navigator.share ? navigator.share({title: @js($vacancy->judul_posisi), url: @js($shareUrl)}) : (navigator.clipboard && navigator.clipboard.writeText(@js($shareUrl)))" class="inline-flex h-11 items-center justify-center rounded-[0.375rem] border border-azra px-5 text-sm font-medium text-azra hover:bg-[#f0fbfa]">Bagikan</button>
          </div>
        </div>
      </div>

      <div class="px-[8%] py-8 [@media(max-width:30em)]:px-[5%]">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_320px]">
          <div class="min-w-0">
            <section class="mb-8">
              <h2 class="mb-4 text-[1.25rem] font-semibold text-azra-ink">Deskripsi Pekerjaan</h2>
              <div class="prose prose-sm max-w-none text-azra-muted [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:mb-3 [&_li]:mb-1">
                {!! nl2br(e((string) $vacancy->deskripsi_pekerjaan)) !!}
              </div>
            </section>

            <section>
              <h2 class="mb-4 text-[1.25rem] font-semibold text-azra-ink">Kualifikasi</h2>
              <div class="prose prose-sm max-w-none text-azra-muted [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:mb-3 [&_li]:mb-1">
                {!! nl2br(e((string) $vacancy->kualifikasi)) !!}
              </div>
            </section>
          </div>

          <aside class="space-y-5">
            <div class="rounded-[0.75rem] border border-[#e9e9e9] bg-white p-5">
              <h3 class="mb-4 text-base font-semibold text-azra-ink">Ringkasan Lowongan</h3>
              <dl class="space-y-3 text-sm">
                <div><dt class="text-azra-muted">Unit</dt><dd class="font-medium text-azra-ink">{{ $vacancy->unit?->nama ?? '-' }}</dd></div>
                <div><dt class="text-azra-muted">Jenis Pekerjaan</dt><dd class="font-medium text-azra-ink">{{ $vacancy->jenis_pekerjaan?->label() ?? '-' }}</dd></div>
                <div><dt class="text-azra-muted">Pendidikan</dt><dd class="font-medium text-azra-ink">{{ $vacancy->lulusan?->label() ?? '-' }}</dd></div>
                <div><dt class="text-azra-muted">Jumlah Posisi</dt><dd class="font-medium text-azra-ink">{{ $vacancy->jumlah_posisi ?? '-' }}</dd></div>
                <div><dt class="text-azra-muted">Batas Lamaran</dt><dd class="font-medium text-azra-ink">{{ optional($vacancy->tenggat_lamaran)->translatedFormat('d F Y') ?? '-' }}</dd></div>
              </dl>
              <a href="{{ $applyUrl }}" class="mt-5 inline-flex h-11 w-full items-center justify-center rounded-[0.375rem] bg-azra px-6 text-sm font-semibold text-white hover:bg-azra-dark">Lamar Sekarang</a>
            </div>

            <div class="rounded-[0.75rem] border border-[#e9e9e9] bg-[#f8fafa] p-5">
              <h3 class="mb-3 text-base font-semibold text-azra-ink">Tentang RS Azra</h3>
              <p class="text-sm leading-relaxed text-azra-muted">{{ \App\Models\SiteSetting::get('kontak_alamat', 'RS Azra Bogor') }}</p>
              <p class="mt-3 text-sm text-azra-muted">{{ \App\Models\SiteSetting::get('kontak_email', '') }}</p>
              <p class="mt-1 text-sm text-azra-muted">{{ \App\Models\SiteSetting::get('kontak_telepon', '') }}</p>
            </div>
          </aside>
        </div>

        @if(($relatedVacancies ?? collect())->isNotEmpty())
          <section class="mt-10 border-t border-[#e9e9e9] pt-8">
            <h2 class="mb-5 text-[1.25rem] font-semibold text-azra-ink">Pekerjaan Terkait</h2>
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
              @foreach($relatedVacancies as $related)
                @php $rDetail = route('lowongan-kerja.show', ['slug' => $related->slug]); $rLogo = $related->unit?->logo_path ? asset('storage/'.$related->unit->logo_path) : asset('images/logo.png'); @endphp
                <article class="rounded-[0.75rem] border border-[#e9e9e9] bg-white p-5">
                  <div class="mb-3 flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-[#e9e9e9] bg-white p-1"><img src="{{ $rLogo }}" alt="" class="h-full w-full object-contain"></div>
                    <div>
                      <p class="text-xs text-azra-muted">{{ $related->unit?->nama ?? 'RS Azra' }}</p>
                      <h3 class="text-[15px] font-semibold text-azra-ink"><a href="{{ $rDetail }}" class="hover:text-azra">{{ $related->judul_posisi }}</a></h3>
                    </div>
                  </div>
                  <p class="mb-4 text-[13px] text-azra-muted">{{ $related->jenis_pekerjaan?->label() ?? '-' }} · {{ $related->lulusan?->label() ?? '-' }}</p>
                  <a href="{{ $rDetail }}" class="inline-flex h-9 items-center justify-center rounded-[0.375rem] border border-azra px-4 text-sm font-medium text-azra hover:bg-[#f0fbfa]">Lihat Detail</a>
                </article>
              @endforeach
            </div>
          </section>
        @endif
      </div>
    </div>
  </div>
</div>

<x-career.sticky-search :action="route('lowongan-kerja.index')" :options="($units ?? collect())->pluck('nama', 'id')" />
</x-layouts.career>
