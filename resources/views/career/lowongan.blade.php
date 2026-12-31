<x-layouts.career
    :active="$active ?? 'lowongan'"
    :seo-title="$seoTitle ?? 'Karier - RS Azra'"
    :seo-description="$seoDescription ?? ''"
    :canonical="$canonical ?? null"
    :robots="$robots ?? 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1'"
>
@php
  $unitFilter = $unitFilter ?? [];
  $typeFilter = $typeFilter ?? [];
  $q = $q ?? request('q', '');
@endphp
<div style="height: 100%;">
  <div class="flex h-full flex-wrap overflow-hidden p-0">
    <div class="h-full w-full bg-white">
      <div class="relative w-screen overflow-hidden bg-azra px-[8%] py-[2.5%] text-white [@media(max-height:36em)]:px-[5%]">
        <h1 class="mb-[0.8rem] text-[1.75rem] leading-[2.813rem] text-white [@media(max-height:36em)]:text-[1.438rem]">
          <span>{{ $bannerTitle ?? 'Lowongan' }}</span>
        </h1>
        <div class="mb-[0.8rem] h-[2px] w-[15%] bg-white"></div>
        <p class="[@media(max-height:36em)]:text-[0.875rem]">
          <span>{{ $bannerDescription ?? 'Kami membuka kesempatan yang sama, baik untuk para talenta muda dan juga untuk para profesional. Pilih kategori yang sesuai dengan pengalaman kerjamu!' }}</span>
        </p>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-0 top-[6rem] opacity-20 bg-[url('/images/landing/deco/hexagonal-light.b44b0d17.webp')]"></div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[9rem] opacity-20 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')]"></div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[6rem] opacity-[0.07] bg-[url('/images/landing/deco/arrow-light.a3953044.webp')]"></div>
      </div>

      <div>
        <div class="border-b-[0.063rem] border-[#e9e9e9] bg-[#f8fafa]">
          <div class="relative z-[6] max-w-screen">
            <form class="m-[1rem_8%_0.5rem] p-0 text-[14px] leading-[1.5] text-[rgba(0,0,0,0.65)] tabular-nums [@media(max-width:30em)]:m-[1.25rem_5%]" method="GET" action="{{ route('lowongan-kerja.index') }}">
              <div class="flex items-center gap-0 flex-nowrap max-lg:flex-wrap">
                <span class="relative flex h-[2.75rem] min-w-0 flex-[1_1_320px] items-center gap-2 rounded-l-[0.5rem] border border-transparent bg-white py-0 pr-3 pl-[2.25rem] max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem]">
                  <span class="absolute top-1/2 left-3 flex -translate-y-1/2 items-center text-azra-muted">
                    <svg viewBox="64 64 896 896" focusable="false" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z"></path></svg>
                  </span>
                  <input class="relative inline-block h-[2.5rem] w-full rounded-none border-0 bg-transparent p-0! text-[0.875rem] leading-[1.5] text-azra-ink outline-none placeholder:italic placeholder:text-azra-muted" placeholder="Cari lowongan yang Anda inginkan..." type="text" name="q" value="{{ $q }}" autocomplete="off">
                </span>

                <select name="unit" class="h-[2.75rem] w-auto min-w-[180px] flex-[0_1_220px] cursor-pointer rounded-none border-t-0 border-r-0 border-b-0 border-l border-azra-line bg-white px-3 py-0 text-[0.875rem] text-azra-ink outline-none max-lg:mt-2 max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem] max-lg:border-t max-lg:border-l-0" aria-label="Semua Unit">
                  <option value="">Semua Unit</option>
                  @foreach(($units ?? collect()) as $unit)
                    <option value="{{ $unit->id }}" @selected(in_array((int) $unit->id, array_map('intval', (array) $unitFilter)))>{{ $unit->nama }}</option>
                  @endforeach
                </select>

                <select name="type" class="h-[2.75rem] w-auto min-w-[180px] flex-[0_1_220px] cursor-pointer rounded-none border-t-0 border-r-0 border-b-0 border-l border-azra-line bg-white px-3 py-0 text-[0.875rem] text-azra-ink outline-none max-lg:mt-2 max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem] max-lg:border-t max-lg:border-l-0" aria-label="Semua Jenis">
                  <option value="">Semua Jenis Pekerjaan</option>
                  @foreach(($employmentTypes ?? []) as $type)
                    <option value="{{ $type->value }}" @selected(in_array($type->value, (array) $typeFilter))>{{ $type->label() }}</option>
                  @endforeach
                </select>

                <button type="submit" class="h-[2.75rem] rounded-r-[0.5rem] border border-azra bg-azra px-5 text-[0.875rem] font-medium text-white hover:bg-azra-dark max-lg:mt-2 max-lg:w-full max-lg:rounded-[0.5rem]">Cari</button>
              </div>
            </form>
          </div>
        </div>

        <div class="px-[8%] py-6 [@media(max-width:30em)]:px-[5%]">
          <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-azra-muted">Menampilkan <span class="font-semibold text-azra-ink">{{ $shown ?? 0 }}</span> dari <span class="font-semibold text-azra-ink">{{ $total ?? 0 }}</span> lowongan</p>
            @if($q || !empty($unitFilter) || !empty($typeFilter))
              <a href="{{ route('lowongan-kerja.index') }}" class="text-sm text-azra hover:underline">Reset filter</a>
            @endif
          </div>

          <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse(($vacancies ?? collect()) as $vacancy)
              @php
                $detailUrl = route('lowongan-kerja.show', ['slug' => $vacancy->slug]);
                $applyUrl = route('karier.lamar', $vacancy);
                $logo = $vacancy->unit?->logo_path ? asset('storage/'.$vacancy->unit->logo_path) : asset('images/logo.png');
              @endphp
              <article class="flex h-full flex-col rounded-[0.75rem] border border-[#e9e9e9] bg-white p-5 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition duration-150 hover:-translate-y-[2px] hover:shadow-[0_8px_20px_rgba(0,0,0,0.08)]">
                <div class="mb-4 flex items-start gap-3">
                  <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-[#e9e9e9] bg-white p-1.5">
                    <img src="{{ $logo }}" alt="{{ $vacancy->unit?->nama ?? 'RS Azra' }}" class="h-full w-full object-contain">
                  </div>
                  <div class="min-w-0">
                    <p class="text-[13px] font-medium text-azra-muted">{{ $vacancy->unit?->nama ?? 'RS Azra' }}</p>
                    <h2 class="mt-1 text-[1.05rem] font-semibold leading-snug text-azra-ink">
                      <a href="{{ $detailUrl }}" class="hover:text-azra">{{ $vacancy->judul_posisi }}</a>
                    </h2>
                  </div>
                </div>

                <div class="mb-4 space-y-2 text-[13px] text-azra-muted">
                  <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                    <span>{{ $vacancy->jenis_pekerjaan?->label() ?? '-' }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                    <span>{{ $vacancy->lulusan?->label() ?? '-' }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0 text-azra" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Batas: {{ optional($vacancy->tenggat_lamaran)->translatedFormat('d M Y') ?? '-' }}</span>
                  </div>
                </div>

                <p class="mb-5 line-clamp-3 text-[13px] leading-relaxed text-azra-muted">{{ \Illuminate\Support\Str::limit(strip_tags((string) $vacancy->deskripsi_pekerjaan), 140) }}</p>

                <div class="mt-auto flex items-center gap-2">
                  <a href="{{ $detailUrl }}" class="inline-flex h-10 flex-1 items-center justify-center rounded-[0.375rem] border border-azra px-3 text-sm font-medium text-azra hover:bg-[#f0fbfa]">Lihat Detail</a>
                  <a href="{{ $applyUrl }}" class="inline-flex h-10 flex-1 items-center justify-center rounded-[0.375rem] bg-azra px-3 text-sm font-medium text-white hover:bg-azra-dark">Lamar</a>
                </div>
              </article>
            @empty
              <div class="col-span-full rounded-[0.75rem] border border-dashed border-[#d7e7e6] bg-[#fbfefe] px-6 py-12 text-center">
                <p class="text-base font-medium text-azra-ink">Belum ada lowongan yang tersedia.</p>
                <p class="mt-2 text-sm text-azra-muted">Coba ubah kata kunci atau filter pencarian.</p>
              </div>
            @endforelse
          </div>

          @if(($vacancies ?? null) && $vacancies->hasPages())
            <div class="mt-8">
              {{ $vacancies->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<x-career.sticky-search :action="route('lowongan-kerja.index')" :options="($units ?? collect())->pluck('nama', 'id')" />
</x-layouts.career>
