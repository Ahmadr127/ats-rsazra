<x-layouts.career
    :active="$active ?? ''"
    :seo-title="$seoTitle ?? 'Karier - RS Azra'"
    :seo-description="$seoDescription ?? ''"
    :canonical="$canonical ?? null"
    :robots="$robots ?? 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1'"
    search-section="azra-search-section"
>
<div style="height: 100%;">
  <div class="flex h-full flex-wrap overflow-hidden p-0">
    <div class="h-full w-full bg-white">
      <div>
        <div class="relative h-[82vh] w-full overflow-hidden bg-black max-[64em]:h-[70vh] max-[64em]:z-[6] max-[30em]:h-auto max-[30em]:min-h-[30vh]">
          <img class="h-full w-full object-cover opacity-50 select-none max-[64em]:w-[200vw] max-[64em]:max-w-none" src="/images/placeholder.svg" alt="Banner photo" width="1366" height="549" draggable="false">
          <div class="absolute bottom-[4.5rem] left-1/2 -translate-x-1/2 -translate-y-1/2 max-[64em]:bottom-[1.25rem] max-[64em]:flex max-[64em]:w-full max-[64em]:justify-center">
            <div class="hidden relative mr-[0.25rem] max-[64em]:w-[30%]">
              <div class="absolute h-[0.219rem] w-full bg-white">
              </div>
              <div class="h-[0.219rem] w-[5vw] bg-white opacity-30 max-[64em]:w-full">
              </div>
            </div>
          </div>
          <div class="absolute right-[10%] top-1/2 w-[35%] -translate-y-1/2 text-left text-white max-[64em]:right-auto max-[64em]:top-auto max-[64em]:bottom-[2rem] max-[64em]:mx-[5%] max-[64em]:w-[90%] max-[64em]:translate-y-0">
            <span class="text-[2.563rem] font-bold leading-[4.125rem] max-[64em]:text-[1.75rem] max-[64em]:leading-[2.813rem]">Mari Membangun Masa Depan Bersama</span>
            <div class="mb-[5%] text-[1.188rem] leading-[1.875rem] max-[64em]:text-[0.875rem] max-[64em]:leading-[1.375rem]">
              <span>
                <p>
                  Bersama Azra Untuk Hari Ini dan Masa Depan Indonesia
                </p>
              </span>
            </div>
          </div>
        </div>
        <div class="relative mb-[67px] max-[64em]:mb-0">
          <div class="absolute bottom-[-67px] mx-[5%] w-[90%] rounded-[0.5rem] border-b-0 bg-azra px-[5.5%] pb-[1.875rem] pt-[1.375rem] max-[64em]:relative max-[64em]:bottom-0 max-[64em]:mx-0 max-[64em]:w-full max-[64em]:rounded-none" id="azra-search-section">
            <div class="mb-[0.875rem]">
              <div class="flex max-[64em]:justify-between" style="margin: -5px;">
                <div class="relative min-h-px shrink-0" style="padding: 5px;">
                  <h2 class="mb-0 mr-[1.125rem] w-fit text-[1.188rem] leading-[1.875rem] text-white max-[30em]:text-[1rem]">
                    ({{ $totalRoles }})
                    <span>Pekerjaan tersedia</span>
                  </h2>
                </div>
                <div class="relative min-h-px shrink-0" style="padding: 5px;">
                  <div class="flex h-full items-center">
                    <a class="text-[0.875rem] text-white no-underline hover:text-white" href="{{ route('lowongan-kerja.index') }}">
                      <span>Lihat Semua</span>
                      <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right" class="inline-block h-[1em] overflow-visible align-[-0.125em] w-[0.875em]" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div from="homepage" class="border-b-0 bg-inherit">
              <div from="homepage" class="relative z-[6] max-w-[100vw]">
                <form class="m-0 p-0 text-[14px] leading-[1.5] text-[rgba(0,0,0,0.65)]" method="GET" action="{{ route('lowongan-kerja.index') }}">
                  <div class="flex flex-nowrap items-center gap-0 max-lg:flex-wrap">
                    <span class="relative flex h-[2.75rem] min-w-0 flex-[1_1_320px] items-center rounded-[0.5rem_0_0_0.5rem] border border-solid border-transparent bg-white py-0 pl-[2.25rem] pr-[0.75rem] max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem]">
                      <span class="absolute left-[0.75rem] top-1/2 flex -translate-y-1/2 items-center text-azra-muted">
                        <i aria-label="icon: search" class="inline-block align-[-0.125em] text-center leading-[0] not-italic">
                          <svg viewBox="64 64 896 896" focusable="false" data-icon="search" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z"></path></svg>
                        </i>
                      </span>
                      <input class="h-[2.5rem] w-full rounded-none border-0 bg-transparent p-0 text-[0.875rem] text-azra-ink outline-none placeholder:text-azra-muted placeholder:italic" placeholder="Cari lowongan yang Anda inginkan..." type="text" id="posisiSearchVacancynormal" name="q" value="{{ request('q') }}" autocomplete="off">
                    </span>
                    <select name="unit" class="h-[2.75rem] min-w-[160px] flex-[0_1_220px] cursor-pointer rounded-none border-0 border-l border-solid border-[#e8f5f4] bg-white px-[0.75rem] py-0 text-[0.875rem] text-azra-ink outline-none max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem] max-lg:border-l-0" aria-label="Semua Perusahaan">
                      <option value=""> Semua Perusahaan </option>
                      @foreach ($units as $unit)
                      <option value="{{ $unit-> id }}" @selected((int) request('unit') === $unit->id)>{{ $unit->nama }} </option>
                      @endforeach
                    </select>
                    <button type="submit" class="relative inline-flex h-[2.75rem] flex-[0_0_auto] cursor-pointer items-center gap-[0.5rem] overflow-hidden whitespace-pre-wrap rounded-[0_0.5rem_0.5rem_0] border-2 border-solid border-white bg-azra px-[1.25rem] py-0 text-center text-[0.875rem] font-bold leading-[1.499] text-white shadow-[0_2px_0_rgba(0,0,0,0.015)] transition-[all_0.3s_cubic-bezier(0.645,0.045,0.355,1)] [touch-action:manipulation] select-none hover:bg-azra-dark focus:outline-none active:outline-none max-lg:mt-[0.5rem] max-lg:flex-[1_1_100%] max-lg:rounded-[0.5rem]">
                      <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="search" class="inline-block h-[1em] overflow-visible align-[-0.125em] w-[1em]" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"></path></svg>
                      <span>Cari Lowongan</span>
                    </button>
                  </div>
                </form>
              </div>
            </div>
            <img class="absolute left-0 top-0 h-full w-auto opacity-10 max-[45em]:top-1/2 max-[45em]:h-1/2 max-[45em]:-translate-y-1/2" src="/images/landing/003-bg-bg-left.webp" role="presentation" width="65" height="133">
            <img class="absolute right-0 top-0 h-full w-auto opacity-10 max-[45em]:top-1/2 max-[45em]:h-1/2 max-[45em]:-translate-y-1/2" src="/images/landing/004-bg-bg-right.webp" role="presentation" width="65" height="133">
          </div>
        </div>
        <div id="refIdSearchLowongan">
        </div>
        <div data="" class="relative bg-[#f8fafa] pb-0 pt-[1%] text-center">
          <div class="max-sm:mb-[7%]">
            <div class="relative mx-[8%] mb-[3%] block touch-pan-y [-webkit-tap-highlight-color:transparent] max-sm:mx-[7%] max-sm:mb-[12%]">
              <div class="m-0 overflow-hidden p-0 [transform:translateZ(0)]">
                <div class="relative left-0 top-0 mx-auto flex items-center [transform:translateZ(0)] before:table before:content-[''] after:clear-both after:content-[''] after:table" style="opacity: 1; transform: translate3d(0px, 0px, 0px);">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="relative mb-[3.75rem] bg-azra px-[8%] pb-[3.6rem] pt-[3.6rem] max-md:px-[10%] max-md:pt-[2.5rem] [@media(max-height:36em)]:mb-[2.5rem]">
          <div>
            <div class="z-[6] bg-azra">
              <div id="row-container-slide-why-astra" class="relative z-[2] hidden" style="margin: -25px -82.5px;">
                <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[41.666667%] lg:w-[41.666667%]" style="padding: 25px 82.5px;">
                  <h2 class="mb-[4.813rem] text-[1.188rem] font-bold leading-[1.875rem] text-white max-md:mb-[2.5rem] max-md:text-[1rem] max-md:leading-[1.625rem]">
                    <span>Mengapa Azra?</span>
                  </h2>
                  <div>
                    <h3 class="mb-0 text-[2.125rem] font-bold leading-[3.438rem] text-white max-md:text-[1.438rem] max-md:leading-[2.313rem]">
                      <span>Lingkungan Kerja yang Bersahabat</span>
                    </h3>
                    <div class="my-[0.625rem] h-[0.125rem] w-[6.25rem] rounded-[0.25rem] bg-white">
                    </div>
                    <p class="mb-[5.5rem] text-[1rem] leading-[1.625rem] text-white max-md:mb-0 max-md:text-[0.875rem] max-md:leading-[1.375rem] max-md:[overflow-wrap:break-word]">
                      <span style="display:block;text-align:justify;">
                        Azra menciptakan lingkungan kerja yang ramah dan inklusif dengan mendorong kolaborasi antar karyawan, didukung juga melalui pemimpin yang suportif dan menginspirasi, serta merangkul keberagaman di tempat kerja.
                      </span>
                    </p>
                  </div>
                </div>
                <div class="relative min-h-px shrink-0 m-auto w-[100%] sm:w-[100%] md:w-[58.333333%] lg:w-[58.333333%]" style="padding: 25px 82.5px;">
                  <div class="relative aspect-[1.5/1]">
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] z-[7] top-1/2 max-md:left-0 max-md:top-[40%]">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] left-[30%] z-[7] top-[10%] max-md:top-0">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] left-[60%] z-[6] top-[40%] max-md:left-auto max-md:right-0 max-md:top-[30%]">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="z-[6] bg-azra">
              <div id="row-container-slide-why-astra" class="relative z-[2] flex items-center" style="margin: -25px -82.5px;">
                <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[41.666667%] lg:w-[41.666667%]" style="padding: 25px 82.5px;">
                  <h2 class="mb-[4.813rem] text-[1.188rem] font-bold leading-[1.875rem] text-white max-md:mb-[2.5rem] max-md:text-[1rem] max-md:leading-[1.625rem]">
                    <span>Mengapa Azra?</span>
                  </h2>
                  <div>
                    <h3 class="mb-0 text-[2.125rem] font-bold leading-[3.438rem] text-white max-md:text-[1.438rem] max-md:leading-[2.313rem]">
                      <span>Peluang Karier dan Pengembangan yang Signifikan</span>
                    </h3>
                    <div class="my-[0.625rem] h-[0.125rem] w-[6.25rem] rounded-[0.25rem] bg-white">
                    </div>
                    <p class="mb-[5.5rem] text-[1rem] leading-[1.625rem] text-white max-md:mb-0 max-md:text-[0.875rem] max-md:leading-[1.375rem] max-md:[overflow-wrap:break-word]">
                      <span style="display:block;text-align:justify;">
                        Azra menyediakan program pengembangan yang komprehensif, serta pengalaman kerja yang luas bagi karyawan. Melalui kesempatan ini, kami mendorong karyawan untuk terus berkembang dan mencapai aspirasi profesional yang mereka impikan.
                      </span>
                    </p>
                  </div>
                </div>
                <div class="relative min-h-px shrink-0 m-auto w-[100%] sm:w-[100%] md:w-[58.333333%] lg:w-[58.333333%]" style="padding: 25px 82.5px;">
                  <div class="relative aspect-[1.5/1]">
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] z-[7] top-[20%] max-md:left-0 max-md:top-[15%]">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] left-[30%] z-[7] top-1/2 max-md:top-[40%]">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] left-[60%] z-[7] top-[10%] max-md:left-auto max-md:right-0 max-md:top-0">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="z-[6] bg-azra">
              <div id="row-container-slide-why-astra" class="relative z-[2] hidden" style="margin: -25px -82.5px;">
                <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[41.666667%] lg:w-[41.666667%]" style="padding: 25px 82.5px;">
                  <h2 class="mb-[4.813rem] text-[1.188rem] font-bold leading-[1.875rem] text-white max-md:mb-[2.5rem] max-md:text-[1rem] max-md:leading-[1.625rem]">
                    <span>Mengapa Azra?</span>
                  </h2>
                  <div>
                    <h3 class="mb-0 text-[2.125rem] font-bold leading-[3.438rem] text-white max-md:text-[1.438rem] max-md:leading-[2.313rem]">
                      <span>Terpercaya dan Berorientasi Tujuan</span>
                    </h3>
                    <div class="my-[0.625rem] h-[0.125rem] w-[6.25rem] rounded-[0.25rem] bg-white">
                    </div>
                    <p class="mb-[5.5rem] text-[1rem] leading-[1.625rem] text-white max-md:mb-0 max-md:text-[0.875rem] max-md:leading-[1.375rem] max-md:[overflow-wrap:break-word]">
                      <span style="display:block;text-align:justify;">
                        Azra berkomitmen untuk berkembang bersama bangsa dengan berkontribusi pada keberlanjutan dan pertumbuhan nasional. Melalui program-program yang fokus dalam pembangunan bangsa di bidang lingkungan dan sosial, kami berkomitmen untuk terus berkontribusi Untuk Hari Ini dan Masa Depan Indonesia.
                      </span>
                    </p>
                  </div>
                </div>
                <div class="relative min-h-px shrink-0 m-auto w-[100%] sm:w-[100%] md:w-[58.333333%] lg:w-[58.333333%]" style="padding: 25px 82.5px;">
                  <div class="relative aspect-[1.5/1]">
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] z-[8] top-[10%] max-md:z-[4] max-md:right-0">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] left-[30%] z-[7] top-1/2 max-md:z-[5] max-md:top-[40%]">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] left-[60%] z-[6] top-[20%] max-md:left-0 max-md:top-0">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="z-[6] bg-azra">
              <div id="row-container-slide-why-astra" class="relative z-[2] hidden" style="margin: -25px -82.5px;">
                <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[41.666667%] lg:w-[41.666667%]" style="padding: 25px 82.5px;">
                  <h2 class="mb-[4.813rem] text-[1.188rem] font-bold leading-[1.875rem] text-white max-md:mb-[2.5rem] max-md:text-[1rem] max-md:leading-[1.625rem]">
                    <span>Mengapa Azra?</span>
                  </h2>
                  <div>
                    <h3 class="mb-0 text-[2.125rem] font-bold leading-[3.438rem] text-white max-md:text-[1.438rem] max-md:leading-[2.313rem]">
                      <span>Peduli dengan Kesejahteraan Karyawan</span>
                    </h3>
                    <div class="my-[0.625rem] h-[0.125rem] w-[6.25rem] rounded-[0.25rem] bg-white">
                    </div>
                    <p class="mb-[5.5rem] text-[1rem] leading-[1.625rem] text-white max-md:mb-0 max-md:text-[0.875rem] max-md:leading-[1.375rem] max-md:[overflow-wrap:break-word]">
                      <span style="display:block;text-align:justify;">
                        Azra fokus pada pengembangan kesejahteraan karyawan secara holistik dari aspek kesejahteraan fisik, mental, sosial, dan finansial. Tidak hanya dengan karyawan, tetapi juga peduli dengan keluarga mereka untuk memastikan lingkungan yang mendukung bagi karyawan untuk tetap terlibat dan berkembang.
                      </span>
                    </p>
                  </div>
                </div>
                <div class="relative min-h-px shrink-0 m-auto w-[100%] sm:w-[100%] md:w-[58.333333%] lg:w-[58.333333%]" style="padding: 25px 82.5px;">
                  <div class="relative aspect-[1.5/1]">
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] z-[7] top-1/2 max-md:left-0 max-md:top-[40%]">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] left-[30%] z-[7] top-[10%] max-md:top-0">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="absolute aspect-square w-[40%] overflow-hidden rounded-[1rem] border-[0.25rem] border-solid border-white shadow-[rgba(0,0,0,0.08)_0px_0.375rem_0.625rem_0.25rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.125rem_0.188rem)] left-[60%] z-[6] top-[40%] max-md:left-auto max-md:right-0 max-md:top-[30%]">
                      <img class="h-full w-full cursor-pointer object-cover" src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-[1.25rem] max-md:absolute max-md:left-0 max-md:top-1/2 max-md:mb-0 max-md:flex max-md:w-full max-md:justify-between">
              <button class="relative z-[6] mr-[1.875rem] cursor-pointer border-0 bg-inherit p-0 text-[1.125rem] text-white last:mr-0 max-md:mr-0 max-md:px-[0.5rem]" type="button">
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-left" class="inline-block h-[1em] overflow-visible align-[-0.125em] w-[0.625em]" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path fill="currentColor" d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path></svg>
              </button>
              <button class="relative z-[6] mr-[1.875rem] cursor-pointer border-0 bg-inherit p-0 text-[1.125rem] text-white last:mr-0 max-md:mr-0 max-md:px-[0.5rem]" type="button">
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-right" class="inline-block h-[1em] overflow-visible align-[-0.125em] w-[0.625em]" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path fill="currentColor" d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg>
              </button>
            </div>
            <div class="max-w-[38vw] max-md:absolute max-md:bottom-0 max-md:left-1/2 max-md:mb-[1.875rem] max-md:flex max-md:w-full max-md:max-w-none max-md:-translate-x-1/2 max-md:-translate-y-1/2 max-md:justify-center">
              <div class="inline-block mr-[0.25rem] last:mr-0 max-md:w-[20%]">
                <div id="color-progress-why-astra-0" class="absolute h-[0.219rem] w-0 bg-white">
                </div>
                <div class="h-[0.219rem] w-[8.5vw] bg-white opacity-30 max-md:w-full">
                </div>
              </div>
              <div class="inline-block mr-[0.25rem] last:mr-0 max-md:w-[20%]">
                <div id="color-progress-why-astra-1" class="absolute h-[0.219rem] w-[8.5vw] bg-white max-md:w-[20%]">
                </div>
                <div class="h-[0.219rem] w-[8.5vw] bg-white opacity-30 max-md:w-full">
                </div>
              </div>
              <div class="inline-block mr-[0.25rem] last:mr-0 max-md:w-[20%]">
                <div id="color-progress-why-astra-2" class="absolute h-[0.219rem] w-0 bg-white">
                </div>
                <div class="h-[0.219rem] w-[8.5vw] bg-white opacity-30 max-md:w-full">
                </div>
              </div>
              <div class="inline-block mr-[0.25rem] last:mr-0 max-md:w-[20%]">
                <div id="color-progress-why-astra-3" class="absolute h-[0.219rem] w-0 bg-white">
                </div>
                <div class="h-[0.219rem] w-[8.5vw] bg-white opacity-30 max-md:w-full">
                </div>
              </div>
            </div>
            <img class="absolute left-0 top-0 h-full w-auto max-md:h-auto max-md:w-full" src="/images/landing/018-bg1.webp" role="presentation" width="544" height="544">
            <img class="absolute right-0 top-0 h-full w-auto max-[80em]:hidden" src="/images/landing/019-bg2.webp" role="presentation" width="544" height="544">
          </div>
        </div>
        <div class="relative mb-[3.75rem] px-[8%] pb-[8%] pt-[6.25%] max-sm:mb-[1.5rem] max-sm:px-[5%] max-sm:pb-[5%]">
          <div class="flex items-center" style="margin: -12px -10px;">
            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[100%] lg:w-[33.333333%]" style="padding: 12px 10px;">
              <div class="pr-[3.5%] max-sm:pr-0">
                <h2 class="relative z-[1] mb-0 text-[2.125rem] font-bold leading-[3.438rem] text-azra max-sm:text-[1.188rem] max-sm:leading-[1.875rem]">
                  Mulailah Kariermu Bersama Azra!
                </h2>
                <div class="relative z-[1] my-[0.625rem] h-[0.125rem] w-[6.25rem] rounded-[0.25rem] bg-azra">
                </div>
                <p class="relative z-[1] mb-0 text-[1rem] leading-[1.625rem] text-azra-muted max-sm:text-[0.875rem] max-sm:leading-[1.375rem]">
                  <span style="display:block;text-align:justify;">
                    Azra berkomitmen mengembangkan talenta muda agar bermanfaat dan berkontribusi dalam kesejahteraan bangsa. Mulai perjalanan kariermu bersama Azra!
                  </span>
                </p>
              </div>
            </div>
            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[100%] lg:w-[66.666667%]" style="padding: 12px 10px;">
              <svg class="absolute left-1/2 top-1/2 z-[3] w-[20%] -translate-x-1/2 -translate-y-1/2 cursor-pointer" width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" rx="50" fill="#4A4A4A" fill-opacity="0.5"></rect><path d="M33.582 63.4604V37.093C33.582 33.9777 36.9859 32.0581 39.6517 33.67L63.2726 47.9524C65.9541 49.5738 65.8144 53.509 63.0248 54.9363L39.4039 67.0214C36.7423 68.3831 33.582 66.4501 33.582 63.4604Z" fill="white"></path></svg>
              <img class="relative z-[2] aspect-[2/1] h-auto w-full cursor-pointer rounded-[1rem] border-[0.25rem] border-solid border-[#eef7f6] shadow-[rgba(0,0,0,0.08)_0px_0.125rem_0.375rem_0.125rem] [filter:drop-shadow(rgba(0,0,0,0.2)_0px_0.063rem_0.125rem)]" src="/images/placeholder.svg" alt="Work with Azra" width="751" height="371">
              <div class="absolute left-[-2.5%] top-[12%] z-[1] aspect-[2/1] w-[95%] rounded-[1rem] bg-azra-line">
              </div>
            </div>
          </div>
          <img class="absolute left-0 top-0 h-auto w-[25%] select-none max-[47.938em]:hidden" src="/images/landing/021-bg-bg-top-work-with-astra.webp" role="presentation" draggable="false" height="342" width="342">
          <img class="absolute bottom-0 right-0 h-auto w-[25%] select-none max-[47.938em]:hidden" src="/images/landing/022-bg-bg-bottom-work-with-astra.webp" role="presentation" draggable="false" height="342" width="342">
        </div>
        <div class="relative px-[8%] pb-[8%] pt-0 max-sm:mb-[1.5rem] max-sm:px-[5%] max-sm:pb-[5%] max-sm:pt-[10%]">
          <div class="flex items-center" style="margin: -12px -10px;">
            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[100%] lg:w-[41.666667%]" style="padding: 12px 10px;">
              <div>
                <h2 class="relative z-[1] mb-0 text-[2.125rem] font-bold leading-[3.438rem] text-azra max-sm:text-[1.188rem] max-sm:leading-[1.875rem]">
                  Intip Aktivitas bagi Insan Azra!
                </h2>
                <div class="relative z-[1] my-[0.625rem] h-[0.125rem] w-[6.25rem] rounded-[0.25rem] bg-azra">
                </div>
                <p class="relative z-[1] mb-[0.625rem] text-[1rem] leading-[1.625rem] text-azra-muted max-sm:text-[0.875rem] max-sm:leading-[1.375rem]">
                  <span>
                    Upaya pengembangan diri, motivasi, dan produktivitas bagi Insan Azra dalam bentuk aktivitas kebersamaan, perayaan, serta komunitas juga dapat kamu lihat di sini!
                  </span>
                </p>
                <button class="relative z-[1] cursor-pointer border-0 bg-inherit text-[0.875rem] font-bold leading-[1.375rem]"><a href="#"><span>Lihat Selengkapnya</span></a></button>
              </div>
            </div>
            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[100%] lg:w-[58.333333%]" style="padding: 12px 10px;">
              <div class="relative z-[1]">
                <div class="relative block touch-pan-y [-webkit-tap-highlight-color:transparent]" dir="ltr">
                  <button type="button" data-role="none" class="absolute left-[-25px] top-1/2 block h-[20px] w-[20px] -translate-y-1/2 cursor-pointer border-0 bg-transparent p-0 text-[0px] leading-[0] text-transparent outline-none before:content-['←'] before:[font-family:slick] before:text-[20px] before:leading-[1] before:text-white before:opacity-25 hover:before:opacity-100 focus:before:opacity-100" style="display: block;"> Previous</button>
                  <div class="m-0 overflow-hidden p-0 [transform:translateZ(0)]">
                    <div class="relative left-0 top-0 mx-auto block [transform:translateZ(0)] before:table before:content-[''] after:clear-both after:content-[''] after:table" style="width: 1860px; opacity: 1; transform: translate3d(0px, 0px, 0px);">
                      <div data-index="0" class="block float-left h-full min-h-px" tabindex="-1" aria-hidden="false" style="outline: none; width: 930px;">
                        <div>
                          <div class="flex px-[0.75rem]" style="margin: -6px;">
                            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[66.666667%] lg:w-[66.666667%]" style="padding: 6px;">
                              <div class="relative h-full cursor-pointer">
                                <img class="h-full w-full rounded-[1rem] object-cover aspect-[2/1] max-sm:aspect-[1.3/1]" src="/images/placeholder.svg" alt="Komunitas Kesenian " width="421" height="210">
                                <div class="absolute bottom-0 left-0 w-full rounded-b-[1rem] bg-[rgba(0,0,0,0.5)] px-[1.25rem] py-[0.75rem] text-white">
                                  <p class="mb-0 text-[0.875rem] leading-[1.375rem]">
                                    Komunitas Kesenian
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[33.333333%] lg:w-[33.333333%]" style="padding: 6px;">
                              <div class="relative h-full cursor-pointer">
                                <img class="h-full w-full rounded-[1rem] object-cover aspect-[2/1] max-sm:aspect-[1.3/1]" src="/images/placeholder.svg" alt="Komunitas Olahraga " width="421" height="210">
                                <div class="absolute bottom-0 left-0 w-full rounded-b-[1rem] bg-[rgba(0,0,0,0.5)] px-[1.25rem] py-[0.75rem] text-white">
                                  <p class="mb-0 text-[0.875rem] leading-[1.375rem]">
                                    Komunitas Olahraga
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[33.333333%] lg:w-[33.333333%]" style="padding: 6px;">
                              <div class="relative h-full cursor-pointer">
                                <img class="h-full w-full rounded-[1rem] object-cover aspect-[2/1] max-sm:aspect-[1.3/1]" src="/images/placeholder.svg" alt="Komunitas Keagamaan " width="421" height="210">
                                <div class="absolute bottom-0 left-0 w-full rounded-b-[1rem] bg-[rgba(0,0,0,0.5)] px-[1.25rem] py-[0.75rem] text-white">
                                  <p class="mb-0 text-[0.875rem] leading-[1.375rem]">
                                    Komunitas Keagamaan
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[66.666667%] lg:w-[66.666667%]" style="padding: 6px;">
                              <div class="relative h-full cursor-pointer">
                                <img class="h-full w-full rounded-[1rem] object-cover aspect-[2/1] max-sm:aspect-[1.3/1]" src="/images/placeholder.svg" alt="Azra Employee Voluntary Program " width="421" height="210">
                                <div class="absolute bottom-0 left-0 w-full rounded-b-[1rem] bg-[rgba(0,0,0,0.5)] px-[1.25rem] py-[0.75rem] text-white">
                                  <p class="mb-0 text-[0.875rem] leading-[1.375rem]">
                                    Azra Employee Voluntary Program
                                  </p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div data-index="1" class="block float-left h-full min-h-px" tabindex="-1" aria-hidden="true" style="outline: none; width: 930px;">
                      </div>
                    </div>
                  </div>
                  <button type="button" data-role="none" class="absolute right-[-25px] top-1/2 block h-[20px] w-[20px] -translate-y-1/2 cursor-pointer border-0 bg-transparent p-0 text-[0px] leading-[0] text-transparent outline-none before:content-['→'] before:[font-family:slick] before:text-[20px] before:leading-[1] before:text-white before:opacity-75 hover:before:opacity-100 focus:before:opacity-100" style="display: block;"> Next</button>
                  <ul class="absolute bottom-[-40px] m-0 block w-full list-none p-0 text-center" style="display: block;">
                    <li class="relative mx-[5px] inline-block h-[20px] w-[20px] cursor-pointer p-0">
                      <button class="block h-[0.625rem] w-[1.25rem] rounded-[3.125rem] border-0 bg-azra p-0 text-[0px] leading-[0] text-transparent outline-none before:hidden">1</button>
                    </li>
                    <li class="relative mx-[5px] inline-block h-[20px] w-[20px] cursor-pointer p-0">
                      <button class="block w-fit border-0 bg-transparent p-0 text-[0px] leading-[0] text-transparent outline-none before:absolute before:left-0 before:top-0 before:h-[20px] before:w-[20px] before:content-['•'] before:text-center before:[font-family:slick] before:text-[0.625rem] before:leading-[20px] before:text-[#e8f5f4] before:opacity-100">2</button>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <img class="absolute left-0 top-0 h-auto w-[25%] select-none max-sm:w-[50%]" src="/images/landing/027-bg-top-bg.webp" role="presentation" draggable="false" width="342" height="342">
        </div>
        <div class="relative px-[8%] pb-[8%] pt-0 max-sm:mb-[1.5rem] max-sm:px-[5%] max-sm:pb-[5%] max-sm:pt-[10%]">
          <div class="flex items-center" style="margin: -12px -10px;">
            <div class="relative min-h-px shrink-0 order-2 w-[100%] sm:order-2 sm:w-[100%] md:order-2 md:w-[100%] lg:order-1 lg:w-[58.333333%]" style="padding: 12px 10px;">
              <div class="relative z-[1]">
                <div class="relative block touch-pan-y [-webkit-tap-highlight-color:transparent]">
                  <div class="m-0 overflow-hidden p-0 [transform:translateZ(0)]">
                    <div class="relative left-0 top-0 mx-auto block [transform:translateZ(0)] before:table before:content-[''] after:clear-both after:content-[''] after:table" style="width: 930px; opacity: 1; transform: translate3d(0px, 0px, 0px);">
                      <div data-index="0" class="block float-left h-full min-h-px" tabindex="-1" aria-hidden="false" style="outline: none; width: 930px;">
                        <div>
                          <div class="flex px-[0.75rem]" style="margin: -6px;">
                            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[66.666667%] lg:w-[66.666667%]" style="padding: 6px;">
                              <div class="relative h-full cursor-pointer">
                                <img class="h-full w-full rounded-[1rem] object-cover aspect-[2/1] max-sm:aspect-[1.3/1]" src="/images/placeholder.svg" alt="Azra Career Meet Up" width="421" height="210">
                                <div class="absolute bottom-0 left-0 w-full rounded-b-[1rem] bg-[rgba(0,0,0,0.5)] px-[1.25rem] py-[0.75rem] text-white">
                                  <p class="mb-0 text-[0.875rem] leading-[1.375rem]">
                                    Azra Career Meet Up
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[33.333333%] lg:w-[33.333333%]" style="padding: 6px;">
                              <div class="relative h-full cursor-pointer">
                                <img class="h-full w-full rounded-[1rem] object-cover aspect-[2/1] max-sm:aspect-[1.3/1]" src="/images/placeholder.svg" alt="Azra 1st Development Program" width="421" height="210">
                                <div class="absolute bottom-0 left-0 w-full rounded-b-[1rem] bg-[rgba(0,0,0,0.5)] px-[1.25rem] py-[0.75rem] text-white">
                                  <p class="mb-0 text-[0.875rem] leading-[1.375rem]">
                                    Azra 1st Development Program
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[33.333333%] lg:w-[33.333333%]" style="padding: 6px;">
                              <div class="relative h-full cursor-pointer">
                                <img class="h-full w-full rounded-[1rem] object-cover aspect-[2/1] max-sm:aspect-[1.3/1]" src="/images/placeholder.svg" alt="Azra Virtual Job Fair" width="421" height="210">
                                <div class="absolute bottom-0 left-0 w-full rounded-b-[1rem] bg-[rgba(0,0,0,0.5)] px-[1.25rem] py-[0.75rem] text-white">
                                  <p class="mb-0 text-[0.875rem] leading-[1.375rem]">
                                    Azra Virtual Job Fair
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="relative min-h-px shrink-0 w-[100%] sm:w-[100%] md:w-[66.666667%] lg:w-[66.666667%]" style="padding: 6px;">
                              <div class="relative h-full cursor-pointer">
                                <img class="h-full w-full rounded-[1rem] object-cover aspect-[2/1] max-sm:aspect-[1.3/1]" src="/images/placeholder.svg" alt="Azra Campus Job Fair" width="421" height="210">
                                <div class="absolute bottom-0 left-0 w-full rounded-b-[1rem] bg-[rgba(0,0,0,0.5)] px-[1.25rem] py-[0.75rem] text-white">
                                  <p class="mb-0 text-[0.875rem] leading-[1.375rem]">
                                    Azra Campus Job Fair
                                  </p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="relative min-h-px shrink-0 order-1 w-[100%] sm:order-1 sm:w-[100%] md:order-1 md:w-[100%] lg:order-2 lg:w-[41.666667%]" style="padding: 12px 10px;">
              <div>
                <h2 class="relative z-[1] mb-0 text-[2.125rem] font-bold leading-[3.438rem] text-azra max-sm:text-[1.188rem] max-sm:leading-[1.875rem]">
                  Berkembang Bersama Azra Career!
                </h2>
                <div class="relative z-[1] my-[0.625rem] h-[0.125rem] w-[6.25rem] rounded-[0.25rem] bg-azra">
                </div>
                <p class="relative z-[1] mb-[0.625rem] text-[1rem] leading-[1.625rem] text-azra-muted max-sm:text-[0.875rem] max-sm:leading-[1.375rem]">
                  <span style="display:block;text-align:justify;">
                    <span style="text-align:justify;">
                      Ikuti kegiatan dan program yang diselenggarakan oleh Azra! Sampaikan pertanyaanmu, kembangkan dirimu, dan siapkan kariermu bersama kami.
                    </span>
                  </span>
                </p>
                <button class="relative z-[1] cursor-pointer border-0 bg-inherit text-[0.875rem] font-bold leading-[1.375rem]"><a href="#"><span>Lihat Selengkapnya</span></a></button>
              </div>
            </div>
          </div>
          <img class="absolute bottom-0 right-0 h-auto w-[25%] select-none max-sm:w-[50%]" src="/images/landing/032-bg-bottom-bg.webp" role="presentation" draggable="false" width="342" height="342">
        </div>
        
        
        <div class="bg-[#eef7f6] px-0 py-[5%] text-center max-sm:py-[2.5rem]">
          <h2 class="mx-[1.25rem] mb-[0.625rem] mt-0 text-[1.438rem] font-bold leading-[2.313rem] text-azra max-sm:text-[1.188rem]">
            <span>Kesempatan berkarir di RS Azra</span>
          </h2>
          <div class="mx-auto h-[0.125rem] w-[6.25rem] bg-azra">
          </div>
          <div class="relative mt-[3.75rem] h-[25vw] max-[64em]:h-[50vw] max-sm:mt-[2.5rem] max-sm:h-[75vw] max-[22.5em]:h-[100vw]">
            <div class="absolute w-auto">
              <div class="flex h-full w-[300vw] justify-evenly gap-[1.406rem] max-[64em]:w-[600vw] max-sm:w-[900vw] max-sm:gap-[0.625rem] max-[22.5em]:w-[1200vw] max-[22.5em]:gap-[1.406rem]">
                <div class="flex w-[100vw] max-[64em]:w-[200vw] max-sm:w-[300vw] max-[22.5em]:w-[400vw]" style="margin: -22.5px;">
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IGD</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">ICU</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Inap</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Bedah</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebidanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Radiologi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laboratorium</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Farmasi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Gizi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Fisioterapi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Administrasi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keuangan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">SDM</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IT</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laundry</span>
                    </div>
                  </div>
                </div>
                <div class="flex w-[100vw] max-[64em]:w-[200vw] max-sm:w-[300vw] max-[22.5em]:w-[400vw]" style="margin: -22.5px;">
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keamanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebersihan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IGD</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">ICU</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Inap</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Bedah</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebidanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Radiologi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laboratorium</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Farmasi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Gizi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Fisioterapi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Administrasi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keuangan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">SDM</span>
                    </div>
                  </div>
                </div>
                <div class="flex w-[100vw] max-[64em]:w-[200vw] max-sm:w-[300vw] max-[22.5em]:w-[400vw]" style="margin: -22.5px;">
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IT</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laundry</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keamanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebersihan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IGD</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">ICU</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Inap</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Bedah</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebidanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Radiologi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laboratorium</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Farmasi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Gizi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Fisioterapi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Administrasi</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="absolute w-auto translate-x-full">
              <div class="flex h-full w-[300vw] justify-evenly gap-[1.406rem] max-[64em]:w-[600vw] max-sm:w-[900vw] max-sm:gap-[0.625rem] max-[22.5em]:w-[1200vw] max-[22.5em]:gap-[1.406rem]">
                <div class="flex w-[100vw] max-[64em]:w-[200vw] max-sm:w-[300vw] max-[22.5em]:w-[400vw]" style="margin: -22.5px;">
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keuangan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">SDM</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IT</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laundry</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keamanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebersihan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IGD</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">ICU</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Inap</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Bedah</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebidanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Radiologi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laboratorium</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Farmasi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Gizi</span>
                    </div>
                  </div>
                </div>
                <div class="flex w-[100vw] max-[64em]:w-[200vw] max-sm:w-[300vw] max-[22.5em]:w-[400vw]" style="margin: -22.5px;">
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Fisioterapi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Administrasi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keuangan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">SDM</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IT</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laundry</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keamanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebersihan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IGD</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">ICU</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Inap</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Bedah</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebidanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Radiologi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laboratorium</span>
                    </div>
                  </div>
                </div>
                <div class="flex w-[100vw] max-[64em]:w-[200vw] max-sm:w-[300vw] max-[22.5em]:w-[400vw]" style="margin: -22.5px;">
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Farmasi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Gizi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Fisioterapi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Administrasi</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keuangan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">SDM</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IT</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Laundry</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Keamanan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebersihan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">IGD</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">ICU</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Inap</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Bedah</span>
                    </div>
                  </div>
                  <div class="relative min-h-px shrink-0 w-[12.5%]" style="padding: 22.5px;">
                    <div class="flex aspect-square flex-col items-center justify-center gap-[0.5rem] overflow-hidden rounded-[2.5rem] border border-solid border-[#e2f0ee] bg-white p-[0.75rem] max-[80em]:rounded-[2rem] max-[64em]:rounded-[1.75rem] max-sm:rounded-[1.25rem]">
                      <img class="h-[56px] w-[56px] flex-none object-contain" src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span class="block max-w-full overflow-hidden text-center text-[0.75rem] font-bold leading-[1.15] text-azra text-ellipsis whitespace-nowrap">Kebidanan</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</x-layouts.career>
