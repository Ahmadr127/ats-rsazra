<x-layouts.career
    :active="$active ?? ''"
    :seo-title="$seoTitle ?? 'Karier - RS Azra'"
    :seo-description="$seoDescription ?? ''"
    :canonical="$canonical ?? null"
    :robots="$robots ?? 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1'"
>
<div style="height: 100%;">
  <div class="flex h-full flex-wrap overflow-hidden p-0">
    <div class="h-full w-full bg-white">
      <div class="relative w-screen overflow-hidden bg-azra px-[8%] py-[2.5%] text-white [@media(max-height:36em)]:px-[5%]">
        <h1 class="mb-[0.8rem] text-[1.75rem] leading-[2.813rem] text-white [@media(max-height:36em)]:text-[1.438rem]">
          <span>Lowongan</span>
        </h1>
        <div class="mb-[0.8rem] h-[2px] w-[15%] bg-white">
        </div>
        <p class="[@media(max-height:36em)]:text-[0.875rem]">
          <span>Kami membuka kesempatan yang sama, baik untuk para talenta muda dan juga untuk para profesional. Pilih kategori yang sesuai dengan pengalaman kerjamu!</span>
        </p>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-0 top-[6rem] opacity-20 bg-[url('/images/landing/deco/hexagonal-light.b44b0d17.webp')]">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[9rem] opacity-20 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')]">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[6rem] opacity-[0.07] bg-[url('/images/landing/deco/arrow-light.a3953044.webp')]">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[9rem] opacity-20 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')]" style="top: 3rem; left: 9rem; opacity: 0.07;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[6rem] opacity-[0.07] bg-[url('/images/landing/deco/arrow-light.a3953044.webp')]" style="top: 3rem; left: 6rem; opacity: 0.07;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[9rem] opacity-20 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')]" style="top: 6rem; left: 6rem; opacity: 0.07;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[6rem] opacity-[0.07] bg-[url('/images/landing/deco/arrow-light.a3953044.webp')]" style="top: 0px; left: 9rem; opacity: 0.2;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-0 top-[6rem] opacity-20 bg-[url('/images/landing/deco/hexagonal-light.b44b0d17.webp')]" style="top: 0px; left: 6rem;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-0 top-[6rem] opacity-20 bg-[url('/images/landing/deco/hexagonal-light.b44b0d17.webp')]" style="right: 9rem; left: unset;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[9rem] opacity-20 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')]" style="right: 6rem; left: unset;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[6rem] opacity-[0.07] bg-[url('/images/landing/deco/arrow-light.a3953044.webp')]" style="right: 6rem; left: unset;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[9rem] opacity-20 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')]" style="top: 3rem; right: 0rem; left: unset; opacity: 0.07;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[6rem] opacity-[0.07] bg-[url('/images/landing/deco/arrow-light.a3953044.webp')]" style="top: 3rem; right: 3rem; left: unset; opacity: 0.07;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[9rem] opacity-20 bg-[url('/images/landing/deco/circle-light.f8076a70.webp')]" style="top: 6rem; right: 3rem; left: unset; opacity: 0.07;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-[3rem] top-[6rem] opacity-[0.07] bg-[url('/images/landing/deco/arrow-light.a3953044.webp')]" style="top: 0px; right: 0rem; left: unset; opacity: 0.2;">
        </div>
        <div class="absolute h-[3rem] w-[3rem] bg-contain bg-no-repeat left-0 top-[6rem] opacity-20 bg-[url('/images/landing/deco/hexagonal-light.b44b0d17.webp')]" style="top: 0px; right: 3rem; left: unset;">
        </div>
      </div>
      <div>
        <div from="lowongan" class="border-b-[0.063rem] border-[#e9e9e9] bg-[#f8fafa]">
          <div from="lowongan" class="relative z-[6] max-w-screen">
            <form class="m-[1rem_8%_0.5rem] p-0 text-[14px] leading-[1.5] text-[rgba(0,0,0,0.65)] tabular-nums list-none [@media(max-width:30em)]:m-[1.25rem_5%]" method="GET" action="{{ route('lowongan-kerja.index') }}">
              <div class="flex items-center gap-0 flex-nowrap max-lg:flex-wrap">
                <span class="relative flex h-[2.75rem] min-w-0 flex-[1_1_320px] items-center gap-2 rounded-l-[0.5rem] border border-transparent bg-white py-0 pr-3 pl-[2.25rem] max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem]">
                  <span class="absolute top-1/2 left-3 flex -translate-y-1/2 items-center text-azra-muted">
                    <i aria-label="icon: search" class="inline-block text-center align-[-0.125em] leading-none text-inherit not-italic [&>svg]:inline-block">
                      <svg viewBox="64 64 896 896" focusable="false" data-icon="search" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z"></path></svg>
                    </i>
                  </span>
                  <input class="relative inline-block h-[2.5rem] w-full rounded-none border-0 bg-transparent p-0! text-[0.875rem] leading-[1.5] text-azra-ink outline-none placeholder:italic placeholder:text-azra-muted" placeholder="Cari lowongan yang Anda inginkan..." type="text" id="posisiSearchVacancynormal" name="q" value="{{ request('q') }}" autocomplete="off">
                </span>
                <select name="unit" class="h-[2.75rem] w-auto min-w-[150px] flex-[0_1_210px] cursor-pointer rounded-none border-t-0 border-r-0 border-b-0 border-l border-azra-line bg-white px-3 py-0 text-[0.875rem] text-azra-ink outline-none focus:border-azra-line max-lg:mt-0 max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem] max-lg:border-t max-lg:border-l-0" aria-label="Semua Perusahaan">
                  <option value=""> Semua Perusahaan </option>
                  <option value="IGD"> IGD </option>
                  <option value="ICU"> ICU </option>
                  <option value="Rawat Inap"> Rawat Inap </option>
                  <option value="Rawat Jalan"> Rawat Jalan </option>
                  <option value="Bedah"> Bedah </option>
                  <option value="Kebidanan"> Kebidanan </option>
                  <option value="Radiologi"> Radiologi </option>
                  <option value="Laboratorium"> Laboratorium </option>
                  <option value="Farmasi"> Farmasi </option>
                  <option value="Gizi"> Gizi </option>
                  <option value="Fisioterapi"> Fisioterapi </option>
                  <option value="Administrasi"> Administrasi </option>
                  <option value="Keuangan"> Keuangan </option>
                  <option value="SDM"> SDM </option>
                  <option value="IT"> IT </option>
                  <option value="Laundry"> Laundry </option>
                  <option value="Keamanan"> Keamanan </option>
                  <option value="Kebersihan"> Kebersihan </option>
                </select>
                <select name="fungsi" class="h-[2.75rem] w-auto min-w-[150px] flex-[0_1_210px] cursor-pointer rounded-none border-t-0 border-r-0 border-b-0 border-l border-azra-line bg-white px-3 py-0 text-[0.875rem] text-azra-ink outline-none focus:border-azra-line max-lg:mt-0 max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem] max-lg:border-t max-lg:border-l-0" aria-label="Semua Fungsi">
                  <option value=""> Semua Fungsi </option>
                  <option value="Keperawatan"> Keperawatan </option>
                  <option value="Kedokteran"> Kedokteran </option>
                  <option value="Kebidanan"> Kebidanan </option>
                  <option value="Kesehatan"> Kesehatan </option>
                  <option value="Kefarmasian"> Kefarmasian </option>
                  <option value="Administrasi"> Administrasi </option>
                  <option value="Keuangan"> Keuangan </option>
                  <option value="Teknologi Informasi"> Teknologi Informasi </option>
                  <option value="Sumber Daya Manusia"> Sumber Daya Manusia </option>
                </select>
                <select name="jenjang" class="h-[2.75rem] w-auto min-w-[150px] flex-[0_1_210px] cursor-pointer rounded-none border-t-0 border-r-0 border-b-0 border-l border-azra-line bg-white px-3 py-0 text-[0.875rem] text-azra-ink outline-none focus:border-azra-line max-lg:mt-0 max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem] max-lg:border-t max-lg:border-l-0" aria-label="Semua Jenjang">
                  <option value=""> Semua Jenjang </option>
                  <option value="Mahasiswa"> Mahasiswa </option>
                  <option value="Lulusan Baru"> Lulusan Baru </option>
                  <option value="Profesional"> Profesional </option>
                </select>
                <button type="submit" class="relative inline-flex h-[2.75rem] flex-[0_0_auto] cursor-pointer items-center gap-[0.5rem] overflow-hidden rounded-[0_0.5rem_0.5rem_0] border-2 border-white bg-azra px-[1.25rem] py-0 text-center text-[0.875rem] leading-[1.499] font-bold whitespace-pre-wrap text-white shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] hover:bg-azra-dark focus:bg-azra active:bg-azra max-lg:mt-[0.5rem] max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem]"><span>Cari</span></button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="mx-[8%] my-[2.5%] [@media(max-width:30em)]:m-[1.25rem_5%_1.875rem]">
        <div class="flex justify-between" style="margin: -10px;">
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
            <div class="flex" style="margin: -10px;">
              <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                <h2 class="text-[1.188rem] leading-[1.875rem] font-bold text-azra">
                  ({{ $total }})
                  <span>Pekerjaan tersedia</span>
                </h2>
                <div class="h-[0.125rem] w-[6.25rem] bg-azra">
                </div>
              </div>
              <div class="relative min-h-[1px] shrink-0 flex items-center gap-2" style="padding: 10px;">
                <div>
                  <button type="button" role="switch" aria-checked="false" class="relative inline-block h-[22px] min-w-[44px] cursor-pointer rounded-[100px] border border-transparent bg-[rgba(0,0,0,0.25)] px-0 py-0 align-middle text-[14px] leading-[20px] text-[rgba(0,0,0,0.65)] tabular-nums transition-all duration-300 select-none focus:[outline:0] focus:shadow-[0_0_0_2px_rgba(24,144,255,0.2)] focus:hover:shadow-none after:absolute after:top-[1px] after:left-[1px] after:h-[18px] after:w-[18px] after:cursor-pointer after:rounded-[18px] after:bg-white after:shadow-[0_2px_4px_0_rgba(0,35,11,0.2)] after:content-[''] active:after:w-[24px]"><span class="block mr-[6px] ml-[24px] text-[12px] text-white"></span></button>
                </div>
                <p class="m-0">
                  <span>Hanya lowongan sesuai profil</span>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="mx-[8%] my-[2.5%] [@media(max-width:30em)]:mx-[5%]">
        <div class="flex" style="margin: -10px;">
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Perawat ICU
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit ICU
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Keperawatan
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru & Profesional
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Desember 2026
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'perawat-icu']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'perawat-icu']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Dokter Umum IGD
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit IGD
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Kedokteran
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Profesional
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Desember 2026
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'dokter-umum-igd']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'dokter-umum-igd']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Bidan Rawat Inap
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit Kebidanan
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Kebidanan
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru & Profesional
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 15 Januari 2027
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'bidan-rawat-inap']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'bidan-rawat-inap']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Analis Laboratorium
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit Laboratorium
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Kesehatan
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 20 Januari 2027
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'analis-laboratorium']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'analis-laboratorium']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Apoteker
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit Farmasi
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Kefarmasian
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Profesional
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Desember 2026
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'apoteker']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'apoteker']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Ahli Gizi
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit Gizi
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Kesehatan
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 10 Januari 2027
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'ahli-gizi']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'ahli-gizi']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Fisioterapis
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit Fisioterapi
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Kesehatan
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru & Profesional
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 28 Februari 2027
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'fisioterapis']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'fisioterapis']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Staf Administrasi
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit Administrasi
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Administrasi
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Desember 2026
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'staf-administrasi']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'staf-administrasi']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Staf Keuangan
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit Keuangan
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Keuangan
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Profesional
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Januari 2027
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'staf-keuangan']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'staf-keuangan']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Staf IT Support
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit IT
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Teknologi Informasi
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru & Profesional
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Januari 2027
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'staf-it-support']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'staf-it-support']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Radiografer
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit Radiologi
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Kesehatan
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 15 Februari 2027
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'radiografer']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'radiografer']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[50%] md:w-[50%] lg:w-[33.333333%]" style="padding: 10px;">
            <div class="flex h-full flex-col justify-between rounded-[1rem] border-[0.125rem] border-azra-line bg-white p-[1.5rem] [@media(max-width:30em)]:p-[1.25rem]">
              <div class="mb-[1rem]">
                <div class="flex justify-between items-center" style="margin: -10px;">
                  <div class="relative min-h-[1px] shrink-0 w-[25%]" style="padding: 10px;">
                    <img class="aspect-[1/1] h-full w-full object-contain" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="relative min-h-[1px] shrink-0" style="padding: 10px;">
                    <div class="flex justify-end items-center [@media(max-width:48em)]:justify-start!" style="margin: -3px;">
                      <div class="relative min-h-[1px] shrink-0" style="padding: 3px;">
                        <div>
                          <button class="float-right w-full cursor-pointer border-0 bg-inherit p-0 [&>img]:select-none" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class="m-0 line-clamp-2 text-[1rem] leading-[1.625rem] font-bold whitespace-normal">
                Staf SDM
              </h3>
              <p class="text-[0.875rem] leading-[1.375rem] text-azra">
                RS Azra · Unit SDM
              </p>
              <div class="flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                    &nbsp;Sumber Daya Manusia
                  </p>
                </div>
                <div class="relative min-h-[1px] shrink-0" style="padding-left: 5px; padding-right: 5px;">
                  <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="inline-block h-[1em] w-[1em] overflow-visible align-[-0.125em] text-[0.5rem] leading-[1.188rem] mb-[0.063rem] text-[#c4e2e0] select-none" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Profesional
                  </p>
                </div>
              </div>
              <p class="mb-[0.5rem] text-[0.75rem] leading-[1.188rem]">
                <img src="/images/landing/035-img-icon.webp" class="select-none" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 28 Februari 2027
              </p>
              <div class="clear-both my-[1rem] block h-[1px] w-full min-w-full bg-azra-line" role="separator">
              </div>
              <div class="flex" style="margin: -10px;">
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'staf-sdm']) }}">
                    <button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-white text-azra hover:bg-[#eef7f6] hover:text-azra focus:bg-white active:bg-white"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="relative min-h-[1px] shrink-0 w-[100%] sm:w-[100%] md:w-[50%] lg:w-[50%]" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'staf-sdm']) }}"><button type="button" class="relative inline-block h-[32px] cursor-pointer px-[15px] py-0 text-center text-[14px] leading-[1.499] font-normal whitespace-nowrap shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-all duration-300 ease-[cubic-bezier(0.645,0.045,0.355,1)] select-none [touch-action:manipulation] [outline:0] w-full rounded-[0.5rem] border-0 bg-azra text-white hover:bg-azra hover:text-white focus:bg-white active:bg-white"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="my-[4%] text-center">
        <div class="flex justify-between">
          <div class="relative min-h-[1px] shrink-0 max-sm:w-full">
            <p>
              <span>Menampilkan</span>
              1-{{ $shown }}
              <span>dari</span>
              {{ $total }} data
            </p>
          </div>
          <div class="relative min-h-[1px] shrink-0 max-sm:w-full">
            <ul class="m-0 list-none p-0 text-[14px] leading-[1.5] text-[rgba(0,0,0,0.65)] tabular-nums after:block after:h-0 after:clear-both after:overflow-hidden after:invisible after:content-['_']" unselectable="unselectable">
              <li title="Previous Page" class="mb-[0.25rem] inline-block h-[32px] min-w-[32px] align-middle text-center leading-[32px] text-[#dfe2e6]! [font-family:Arial] list-none rounded-[4px] cursor-not-allowed transition-all duration-300" aria-disabled="true">
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="angle-left" class="inline-block h-[1em] w-[0.5em] overflow-visible align-[-0.125em]" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 512"><path fill="currentColor" d="M31.7 239l136-136c9.4-9.4 24.6-9.4 33.9 0l22.6 22.6c9.4 9.4 9.4 24.6 0 33.9L127.9 256l96.4 96.4c9.4 9.4 9.4 24.6 0 33.9L201.7 409c-9.4 9.4-24.6 9.4-33.9 0l-136-136c-9.5-9.4-9.5-24.6-.1-34z"></path></svg>
              </li>
              <li title="1" class="mr-0 inline-block h-[32px] min-w-[32px] align-middle text-center leading-[30px] [font-family:Arial] list-none rounded-[4px] border-0 bg-inherit cursor-pointer select-none [outline:0] transition-all duration-300 hover:border-[#0d9488] focus:border-[#0d9488] font-medium" tabindex="0">
                <a class="block px-[6px] text-azra focus:text-[#14b8a6]" href="#">1</a>
              </li>
              <li title="2" class="mr-0 inline-block h-[32px] min-w-[32px] align-middle text-center leading-[30px] [font-family:Arial] list-none rounded-[4px] border-0 bg-inherit cursor-pointer select-none [outline:0] transition-all duration-300 hover:border-[#0d9488] focus:border-[#0d9488]" tabindex="0">
                <a class="block px-[6px] text-[rgba(0,0,0,0.65)] hover:text-azra focus:text-[#0d9488]" href="#">2</a>
              </li>
              <li title="3" class="mr-0 inline-block h-[32px] min-w-[32px] align-middle text-center leading-[30px] [font-family:Arial] list-none rounded-[4px] border-0 bg-inherit cursor-pointer select-none [outline:0] transition-all duration-300 hover:border-[#0d9488] focus:border-[#0d9488]" tabindex="0">
                <a class="block px-[6px] text-[rgba(0,0,0,0.65)] hover:text-azra focus:text-[#0d9488]" href="#">3</a>
              </li>
              <li title="Next Page" tabindex="0" class="mb-[0.25rem] inline-block h-[32px] min-w-[32px] align-middle text-center leading-[32px] text-azra [font-family:Arial] list-none rounded-[4px] cursor-pointer transition-all duration-300" aria-disabled="false">
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="angle-right" class="inline-block h-[1em] w-[0.5em] overflow-visible align-[-0.125em]" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 512"><path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path></svg>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</x-layouts.career>
