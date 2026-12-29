@extends('career.layouts.astra')

@section('content')
<div class="azra-sticky-search" id="azra-sticky-search" aria-hidden="true">
  <form method="GET" action="{{ route('lowongan-kerja.index') }}" class="azra-sticky-search__inner">
    <span class="azra-sticky-search__field">
      <svg viewBox="64 64 896 896" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z"/></svg>
      <input type="text" name="q" placeholder="Cari lowongan yang Anda inginkan..." value="{{ request('q') }}" aria-label="Cari lowongan">
    </span>
    <select name="unit" class="azra-sticky-search__select" aria-label="Semua Perusahaan">
      <option value=""> Semua Perusahaan </option>
      @foreach ($units as $unit)
      <option value="{{ $unit-> id }}">{{ $unit->nama }} </option>
      @endforeach
    </select>
    <button type="submit" class="azra-sticky-search__btn">Cari Lowongan</button>
  </form>
</div>
<div style="height: 100%;">
  <div class="sc-fAjcbJ jLDEcw isoLayoutContentWrapper">
    <div class="sc-caSCKo jhLkGz">
      <div>
        <div class="sc-cHGsZl gDUXmZ">
          <img class="animate-img" src="/images/placeholder.svg" alt="Banner photo" width="1366" height="549" draggable="false">
          <div class="timer-line">
            <div class="line first display-none">
              <div class="color animate">
              </div>
              <div class="color-transparent">
              </div>
            </div>
          </div>
          <div class="textPosition textStyle">
            <span class="headerTitle">Mari Membangun Masa Depan Bersama</span>
            <div class="descContent">
              <span>
                <p>
                  Bersama Azra Untuk Hari Ini dan Masa Depan Indonesia
                </p>
              </span>
            </div>
          </div>
        </div>
        <div class="sc-TOsTZ hnUkJn">
          <div class="search-vacancy-input-homepage-container" id="azra-search-section">
            <div class="text-container">
              <div class="ant-row-flex row-job-count-info-container" style="margin: -5px;">
                <div class="ant-col" style="padding: 5px;">
                  <h2 class="available-job">
                    ({{ $totalRoles }})
                    <span>Pekerjaan tersedia</span>
                  </h2>
                </div>
                <div class="ant-col" style="padding: 5px;">
                  <div class="link-see-all">
                    <a href="{{ route('lowongan-kerja.index') }}">
                      <span>Lihat Semua</span>
                      <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right" class="svg-inline--fa fa-arrow-right fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div from="homepage" class="sc-ksYbfQ eFaAeO">
              <div from="homepage" class="sc-kgAjT iWpMyl">
                <form class="ant-form ant-form-horizontal container" method="GET" action="{{ route('lowongan-kerja.index') }}">
                  <div class="azra-search-row">
                    <span class="searchInput ant-input-affix-wrapper azra-search-input">
                      <span class="ant-input-prefix">
                        <i aria-label="icon: search" class="anticon anticon-search">
                          <svg viewBox="64 64 896 896" focusable="false" data-icon="search" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z"></path></svg>
                        </i>
                      </span>
                      <input placeholder="Cari lowongan yang Anda inginkan..." type="text" id="posisiSearchVacancynormal" name="q" value="{{ request('q') }}" autocomplete="off">
                    </span>
                    <select name="unit" class="azra-search-select" aria-label="Semua Perusahaan">
                      <option value=""> Semua Perusahaan </option>
                      @foreach ($units as $unit)
                      <option value="{{ $unit-> id }}" @selected((int) request('unit') === $unit->id)>{{ $unit->nama }} </option>
                      @endforeach
                    </select>
                    <button type="submit" class="ant-btn search-btn azra-search-submit">
                      <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="search" class="svg-inline--fa fa-search fa-w-16" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"></path></svg>
                      <span>Cari Lowongan</span>
                    </button>
                  </div>
                </form>
              </div>
            </div>
            <img class="bg bg-left" src="/images/landing/003-bg-bg-left.webp" role="presentation" width="65" height="133">
            <img class="bg bg-right" src="/images/landing/004-bg-bg-right.webp" role="presentation" width="65" height="133">
          </div>
        </div>
        <div id="refIdSearchLowongan">
        </div>
        <div data="" class="sc-frDJqD iJXAUW">
          <div class="sc-jbKcbu bzFkxm">
            <div class="slick-slider imageCarousel slick-initialized">
              <div class="slick-list">
                <div class="slick-track" style="opacity: 1; transform: translate3d(0px, 0px, 0px);">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="sc-jqCOkK gEPCDO">
          <div>
            <div class="sc-uJMKN kdubZE">
              <div id="row-container-slide-why-astra" class="ant-row-flex ant-row-flex-middle hide" style="margin: -25px -82.5px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-10 ant-col-lg-10" style="padding: 25px 82.5px;">
                  <h2 class="title">
                    <span>Mengapa Azra?</span>
                  </h2>
                  <div class="text-content-container">
                    <h3 class="content-title">
                      <span>Lingkungan Kerja yang Bersahabat</span>
                    </h3>
                    <div class="divider">
                    </div>
                    <p class="content-paragraph">
                      <span style="display:block;text-align:justify;">
                        Azra menciptakan lingkungan kerja yang ramah dan inklusif dengan mendorong kolaborasi antar karyawan, didukung juga melalui pemimpin yang suportif dan menginspirasi, serta merangkul keberagaman di tempat kerja.
                      </span>
                    </p>
                  </div>
                </div>
                <div class="ant-col col-img-container ant-col-xs-24 ant-col-sm-24 ant-col-md-14 ant-col-lg-14" style="padding: 25px 82.5px;">
                  <div class="img-section-container">
                    <div class="img-container photo-mode-2-1">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="img-container photo-mode-2-2">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="img-container photo-mode-2-3">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="sc-uJMKN kdubZE">
              <div id="row-container-slide-why-astra" class="ant-row-flex ant-row-flex-middle fade-in-left" style="margin: -25px -82.5px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-10 ant-col-lg-10" style="padding: 25px 82.5px;">
                  <h2 class="title">
                    <span>Mengapa Azra?</span>
                  </h2>
                  <div class="text-content-container">
                    <h3 class="content-title">
                      <span>Peluang Karier dan Pengembangan yang Signifikan</span>
                    </h3>
                    <div class="divider">
                    </div>
                    <p class="content-paragraph">
                      <span style="display:block;text-align:justify;">
                        Azra menyediakan program pengembangan yang komprehensif, serta pengalaman kerja yang luas bagi karyawan. Melalui kesempatan ini, kami mendorong karyawan untuk terus berkembang dan mencapai aspirasi profesional yang mereka impikan.
                      </span>
                    </p>
                  </div>
                </div>
                <div class="ant-col col-img-container ant-col-xs-24 ant-col-sm-24 ant-col-md-14 ant-col-lg-14" style="padding: 25px 82.5px;">
                  <div class="img-section-container">
                    <div class="img-container photo-mode-3-1">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="img-container photo-mode-3-2">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="img-container photo-mode-3-3">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="sc-uJMKN kdubZE">
              <div id="row-container-slide-why-astra" class="ant-row-flex ant-row-flex-middle hide" style="margin: -25px -82.5px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-10 ant-col-lg-10" style="padding: 25px 82.5px;">
                  <h2 class="title">
                    <span>Mengapa Azra?</span>
                  </h2>
                  <div class="text-content-container">
                    <h3 class="content-title">
                      <span>Terpercaya dan Berorientasi Tujuan</span>
                    </h3>
                    <div class="divider">
                    </div>
                    <p class="content-paragraph">
                      <span style="display:block;text-align:justify;">
                        Azra berkomitmen untuk berkembang bersama bangsa dengan berkontribusi pada keberlanjutan dan pertumbuhan nasional. Melalui program-program yang fokus dalam pembangunan bangsa di bidang lingkungan dan sosial, kami berkomitmen untuk terus berkontribusi Untuk Hari Ini dan Masa Depan Indonesia.
                      </span>
                    </p>
                  </div>
                </div>
                <div class="ant-col col-img-container ant-col-xs-24 ant-col-sm-24 ant-col-md-14 ant-col-lg-14" style="padding: 25px 82.5px;">
                  <div class="img-section-container">
                    <div class="img-container photo-mode-1-1">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="img-container photo-mode-1-2">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="img-container photo-mode-1-3">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="sc-uJMKN kdubZE">
              <div id="row-container-slide-why-astra" class="ant-row-flex ant-row-flex-middle hide" style="margin: -25px -82.5px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-10 ant-col-lg-10" style="padding: 25px 82.5px;">
                  <h2 class="title">
                    <span>Mengapa Azra?</span>
                  </h2>
                  <div class="text-content-container">
                    <h3 class="content-title">
                      <span>Peduli dengan Kesejahteraan Karyawan</span>
                    </h3>
                    <div class="divider">
                    </div>
                    <p class="content-paragraph">
                      <span style="display:block;text-align:justify;">
                        Azra fokus pada pengembangan kesejahteraan karyawan secara holistik dari aspek kesejahteraan fisik, mental, sosial, dan finansial. Tidak hanya dengan karyawan, tetapi juga peduli dengan keluarga mereka untuk memastikan lingkungan yang mendukung bagi karyawan untuk tetap terlibat dan berkembang.
                      </span>
                    </p>
                  </div>
                </div>
                <div class="ant-col col-img-container ant-col-xs-24 ant-col-sm-24 ant-col-md-14 ant-col-lg-14" style="padding: 25px 82.5px;">
                  <div class="img-section-container">
                    <div class="img-container photo-mode-2-1">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="img-container photo-mode-2-2">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                    <div class="img-container photo-mode-2-3">
                      <img src="/images/placeholder.svg" alt="Photo" width="150" height="150">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="nav-container">
              <button type="button">
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-left" class="svg-inline--fa fa-chevron-left fa-w-10 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path fill="currentColor" d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path></svg>
              </button>
              <button type="button">
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-right" class="svg-inline--fa fa-chevron-right fa-w-10 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path fill="currentColor" d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg>
              </button>
            </div>
            <div class="progress-container">
              <div class="progress">
                <div id="color-progress-why-astra-0" class="color ">
                </div>
                <div class="color-transparent">
                </div>
              </div>
              <div class="progress">
                <div id="color-progress-why-astra-1" class="color animate">
                </div>
                <div class="color-transparent">
                </div>
              </div>
              <div class="progress">
                <div id="color-progress-why-astra-2" class="color ">
                </div>
                <div class="color-transparent">
                </div>
              </div>
              <div class="progress">
                <div id="color-progress-why-astra-3" class="color ">
                </div>
                <div class="color-transparent">
                </div>
              </div>
            </div>
            <img class="bg1" src="/images/landing/018-bg1.webp" role="presentation" width="544" height="544">
            <img class="bg2" src="/images/landing/019-bg2.webp" role="presentation" width="544" height="544">
          </div>
        </div>
        <div class="sc-bbmXgH fKntYN">
          <div class="ant-row-flex ant-row-flex-middle" style="margin: -12px -10px;">
            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-8" style="padding: 12px 10px;">
              <div class="text-section-container">
                <h2 class="title">
                  Mulailah Kariermu Bersama Azra!
                </h2>
                <div class="divider">
                </div>
                <p class="description">
                  <span style="display:block;text-align:justify;"></span>
                </p>
              </div>
              <div style="text-align:left;">
                Azra berkomitmen mengembangkan talenta muda agar bermanfaat dan berkontribusi dalam kesejahteraan bangsa. Mulai perjalanan kariermu bersama Azra!
              </div>
            </div>
            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-16" style="padding: 12px 10px;">
              <svg class="play-button" width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" rx="50" fill="#4A4A4A" fill-opacity="0.5"></rect><path d="M33.582 63.4604V37.093C33.582 33.9777 36.9859 32.0581 39.6517 33.67L63.2726 47.9524C65.9541 49.5738 65.8144 53.509 63.0248 54.9363L39.4039 67.0214C36.7423 68.3831 33.582 66.4501 33.582 63.4604Z" fill="white"></path></svg>
              <img class="video-thumbnail" src="/images/placeholder.svg" alt="Work with Azra" width="751" height="371">
              <div class="video-decoration">
              </div>
            </div>
          </div>
          <img class="bg bg-top-work-with-astra" src="/images/landing/021-bg-bg-top-work-with-astra.webp" role="presentation" draggable="false" height="342" width="342">
          <img class="bg bg-bottom-work-with-astra" src="/images/landing/022-bg-bg-bottom-work-with-astra.webp" role="presentation" draggable="false" height="342" width="342">
        </div>
        <div class="sc-gGBfsJ jwqDQR">
          <div class="ant-row-flex ant-row-flex-middle" style="margin: -12px -10px;">
            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-10" style="padding: 12px 10px;">
              <div class="sc-fYxtnH kFLphj">
                <h2 class="title">
                  Intip Aktivitas bagi Insan Azra!
                </h2>
                <div class="divider">
                </div>
                <p class="description">
                  <span>
                    Upaya pengembangan diri, motivasi, dan produktivitas bagi Insan Azra dalam bentuk aktivitas kebersamaan, perayaan, serta komunitas juga dapat kamu lihat di sini!
                  </span>
                </p>
                <button class="btn-see-more"><a href="#"><span>Lihat Selengkapnya</span></a></button>
              </div>
            </div>
            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-14" style="padding: 12px 10px;">
              <div class="sc-jnlKLf sOapY">
                <div class="slick-slider imageCarousel slick-initialized" dir="ltr">
                  <button type="button" data-role="none" class="slick-arrow slick-prev slick-disabled" style="display: block;"> Previous</button>
                  <div class="slick-list">
                    <div class="slick-track" style="width: 1860px; opacity: 1; transform: translate3d(0px, 0px, 0px);">
                      <div data-index="0" class="slick-slide slick-active slick-current" tabindex="-1" aria-hidden="false" style="outline: none; width: 930px;">
                        <div>
                          <div class="ant-row-flex slide-container" style="margin: -6px;">
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-16 ant-col-lg-16" style="padding: 6px;">
                              <div class="img-container">
                                <img class="img" src="/images/placeholder.svg" alt="Komunitas Kesenian " width="421" height="210">
                                <div class="caption">
                                  <p>
                                    Komunitas Kesenian
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-8 ant-col-lg-8" style="padding: 6px;">
                              <div class="img-container">
                                <img class="img" src="/images/placeholder.svg" alt="Komunitas Olahraga " width="421" height="210">
                                <div class="caption">
                                  <p>
                                    Komunitas Olahraga
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-8 ant-col-lg-8" style="padding: 6px;">
                              <div class="img-container">
                                <img class="img" src="/images/placeholder.svg" alt="Komunitas Keagamaan " width="421" height="210">
                                <div class="caption">
                                  <p>
                                    Komunitas Keagamaan
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-16 ant-col-lg-16" style="padding: 6px;">
                              <div class="img-container">
                                <img class="img" src="/images/placeholder.svg" alt="Azra Employee Voluntary Program " width="421" height="210">
                                <div class="caption">
                                  <p>
                                    Azra Employee Voluntary Program
                                  </p>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div data-index="1" class="slick-slide" tabindex="-1" aria-hidden="true" style="outline: none; width: 930px;">
                      </div>
                    </div>
                  </div>
                  <button type="button" data-role="none" class="slick-arrow slick-next" style="display: block;"> Next</button>
                  <ul class="slick-dots" style="display: block;">
                    <li class="slick-active">
                      <button>1</button>
                    </li>
                    <li class="">
                      <button>2</button>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <img class="bg-top bg" src="/images/landing/027-bg-top-bg.webp" role="presentation" draggable="false" width="342" height="342">
        </div>
        <div class="sc-gGBfsJ jwqDQR">
          <div class="ant-row-flex ant-row-flex-middle" style="margin: -12px -10px;">
            <div class="ant-col ant-col-xs-24 ant-col-xs-order-2 ant-col-sm-24 ant-col-sm-order-2 ant-col-md-24 ant-col-md-order-2 ant-col-lg-14 ant-col-lg-order-1" style="padding: 12px 10px;">
              <div class="sc-jnlKLf sOapY">
                <div class="slick-slider imageCarousel slick-initialized">
                  <div class="slick-list">
                    <div class="slick-track" style="width: 930px; opacity: 1; transform: translate3d(0px, 0px, 0px);">
                      <div data-index="0" class="slick-slide slick-active slick-current" tabindex="-1" aria-hidden="false" style="outline: none; width: 930px;">
                        <div>
                          <div class="ant-row-flex slide-container" style="margin: -6px;">
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-16 ant-col-lg-16" style="padding: 6px;">
                              <div class="img-container">
                                <img class="img" src="/images/placeholder.svg" alt="Azra Career Meet Up" width="421" height="210">
                                <div class="caption">
                                  <p>
                                    Azra Career Meet Up
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-8 ant-col-lg-8" style="padding: 6px;">
                              <div class="img-container">
                                <img class="img" src="/images/placeholder.svg" alt="Azra 1st Development Program" width="421" height="210">
                                <div class="caption">
                                  <p>
                                    Azra 1st Development Program
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-8 ant-col-lg-8" style="padding: 6px;">
                              <div class="img-container">
                                <img class="img" src="/images/placeholder.svg" alt="Azra Virtual Job Fair" width="421" height="210">
                                <div class="caption">
                                  <p>
                                    Azra Virtual Job Fair
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-16 ant-col-lg-16" style="padding: 6px;">
                              <div class="img-container">
                                <img class="img" src="/images/placeholder.svg" alt="Azra Campus Job Fair" width="421" height="210">
                                <div class="caption">
                                  <p>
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
            <div class="ant-col ant-col-xs-24 ant-col-xs-order-1 ant-col-sm-24 ant-col-sm-order-1 ant-col-md-24 ant-col-md-order-1 ant-col-lg-10 ant-col-lg-order-2" style="padding: 12px 10px;">
              <div class="sc-fYxtnH kFLphj">
                <h2 class="title">
                  Berkembang Bersama Azra Career!
                </h2>
                <div class="divider">
                </div>
                <p class="description">
                  <span style="display:block;text-align:justify;">
                    <span style="text-align:justify;">
                      Ikuti kegiatan dan program yang diselenggarakan oleh Azra! Sampaikan pertanyaanmu, kembangkan dirimu, dan siapkan kariermu bersama kami.
                    </span>
                  </span>
                </p>
                <button class="btn-see-more"><a href="#"><span>Lihat Selengkapnya</span></a></button>
              </div>
            </div>
          </div>
          <img class="bg-bottom bg" src="/images/landing/032-bg-bottom-bg.webp" role="presentation" draggable="false" width="342" height="342">
        </div>
        <div class="sc-tilXH jKefyp">
          <div class="title-container">
            <h2 class="headerTitle">
              <span>Agenda</span>
            </h2>
            <div class="title-line">
            </div>
            <p class="description">
              <span>Dapatkan informasi terkini mengenai Azra Career di sini</span>
            </p>
          </div>
          <div class="agenda-list-and-see-more-container">
            <div class="sc-ktHwxA idNrKi">
              <div class="slick-slider imageCarousel slick-initialized" dir="ltr">
                <button type="button" data-role="none" class="slick-arrow slick-prev slick-disabled" style="display: block;"> Previous</button>
                <div class="slick-list">
                  <div class="slick-track" style="width: 2814px; opacity: 1; transform: translate3d(0px, 0px, 0px);">
                    <div data-index="0" class="slick-slide slick-active slick-current" tabindex="-1" aria-hidden="false" style="outline: none; width: 402px;">
                      <div>
                        <div class="card-container" tabindex="-1" style="width: 100%; display: inline-block;">
                          <div class="sc-hEsumM jjuRoP">
                            <div class="imageFrame ">
                              <div class="image">
                                <img src="/images/placeholder.svg" width="256" height="256" alt="Azra Career Goes to UGM Integrated Career Days 2026">
                              </div>
                              <div class="bg-image">
                                <img src="/images/placeholder.svg" width="256" height="256" role="presentation" draggable="false">
                              </div>
                            </div>
                            <div class="ant-row-flex ant-row-flex-space-between titleContainerRow ">
                              <div class="ant-col ant-col-20">
                                <a href="#">
                                  <p title="Azra Career Goes to UGM Integrated Career Days 2026" class="titleSize">
                                    Azra Career Goes to UGM Integrated Career Days 2026
                                  </p>
                                </a>
                              </div>
                              <div class="ant-col">
                                <div class="sc-kvZOFW jrWyfO">
                                  <button class="shareButton ant-dropdown-trigger" type="button">
                                    <img src="/images/landing/035-img-icon.webp" class="img-icon" role="presentation" width="20" height="20" draggable="false">
                                  </button>
                                </div>
                              </div>
                            </div>
                            <div class="dateNLocation">
                              <div class="ant-row-flex calender " style="margin: -5px;">
                                <div class="ant-col ant-col-xs-3 ant-col-sm-2 ant-col-md-2 ant-col-lg-2" style="padding: 5px; display: flex;">
                                  <img src="/images/landing/036-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                </div>
                                <div class="ant-col ant-col-xs-21 ant-col-sm-22 ant-col-md-22 ant-col-lg-22" style="padding: 5px;">
                                  28 Nov 2026
                                </div>
                              </div>
                              <div class="ant-row-flex location " style="margin: -5px;">
                                <div class="ant-col ant-col-xs-3 ant-col-sm-2 ant-col-md-2 ant-col-lg-2" style="padding: 5px; display: flex;">
                                  <img src="/images/landing/037-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                </div>
                                <div class="ant-col ant-col-xs-21 ant-col-sm-22 ant-col-md-22 ant-col-lg-22" style="padding: 5px;">
                                  Booth C3, Gelanggang Inovasi dan Kreativitas, Universitas Gadjah Mada
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div data-index="1" class="slick-slide slick-active" tabindex="-1" aria-hidden="false" style="outline: none; width: 402px;">
                      <div>
                        <div class="card-container" tabindex="-1" style="width: 100%; display: inline-block;">
                          <div class="sc-hEsumM jjuRoP">
                            <div class="imageFrame ">
                              <div class="image">
                                <img src="/images/placeholder.svg" width="256" height="256" alt="Azra Career Goes to Bursa Karir ITS 47">
                              </div>
                              <div class="bg-image">
                                <img src="/images/placeholder.svg" width="256" height="256" role="presentation" draggable="false">
                              </div>
                            </div>
                            <div class="ant-row-flex ant-row-flex-space-between titleContainerRow ">
                              <div class="ant-col ant-col-20">
                                <a href="#">
                                  <p title="Azra Career Goes to Bursa Karir ITS 47" class="titleSize">
                                    Azra Career Goes to Bursa Karir ITS 47
                                  </p>
                                </a>
                              </div>
                              <div class="ant-col">
                                <div class="sc-kvZOFW jrWyfO">
                                  <button class="shareButton ant-dropdown-trigger" type="button">
                                    <img src="/images/landing/040-img-icon.webp" class="img-icon" role="presentation" width="20" height="20" draggable="false">
                                  </button>
                                </div>
                              </div>
                            </div>
                            <div class="dateNLocation">
                              <div class="ant-row-flex calender " style="margin: -5px;">
                                <div class="ant-col ant-col-xs-3 ant-col-sm-2 ant-col-md-2 ant-col-lg-2" style="padding: 5px; display: flex;">
                                  <img src="/images/landing/041-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                </div>
                                <div class="ant-col ant-col-xs-21 ant-col-sm-22 ant-col-md-22 ant-col-lg-22" style="padding: 5px;">
                                  14 Oct 2026
                                </div>
                              </div>
                              <div class="ant-row-flex location " style="margin: -5px;">
                                <div class="ant-col ant-col-xs-3 ant-col-sm-2 ant-col-md-2 ant-col-lg-2" style="padding: 5px; display: flex;">
                                  <img src="/images/landing/042-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                </div>
                                <div class="ant-col ant-col-xs-21 ant-col-sm-22 ant-col-md-22 ant-col-lg-22" style="padding: 5px;">
                                  Grha Sepuluh Nopember ITS
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div data-index="2" class="slick-slide slick-active" tabindex="-1" aria-hidden="false" style="outline: none; width: 402px;">
                      <div>
                        <div class="card-container" tabindex="-1" style="width: 100%; display: inline-block;">
                          <div class="sc-hEsumM jjuRoP">
                            <div class="imageFrame ">
                              <div class="image">
                                <img src="/images/placeholder.svg" width="256" height="256" alt="AZRA CAREER GOES TO UNPAR CAREER EXPO 2026">
                              </div>
                              <div class="bg-image">
                                <img src="/images/placeholder.svg" width="256" height="256" role="presentation" draggable="false">
                              </div>
                            </div>
                            <div class="ant-row-flex ant-row-flex-space-between titleContainerRow ">
                              <div class="ant-col ant-col-20">
                                <a href="#">
                                  <p title="AZRA CAREER GOES TO UNPAR CAREER EXPO 2026" class="titleSize">
                                    AZRA CAREER GOES TO UNPAR CAREER EXPO 2026
                                  </p>
                                </a>
                              </div>
                              <div class="ant-col">
                                <div class="sc-kvZOFW jrWyfO">
                                  <button class="shareButton ant-dropdown-trigger" type="button">
                                    <img src="/images/landing/045-img-icon.webp" class="img-icon" role="presentation" width="20" height="20" draggable="false">
                                  </button>
                                </div>
                              </div>
                            </div>
                            <div class="dateNLocation">
                              <div class="ant-row-flex calender " style="margin: -5px;">
                                <div class="ant-col ant-col-xs-3 ant-col-sm-2 ant-col-md-2 ant-col-lg-2" style="padding: 5px; display: flex;">
                                  <img src="/images/landing/046-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                </div>
                                <div class="ant-col ant-col-xs-21 ant-col-sm-22 ant-col-md-22 ant-col-lg-22" style="padding: 5px;">
                                  09 Oct 2026
                                </div>
                              </div>
                              <div class="ant-row-flex location " style="margin: -5px;">
                                <div class="ant-col ant-col-xs-3 ant-col-sm-2 ant-col-md-2 ant-col-lg-2" style="padding: 5px; display: flex;">
                                  <img src="/images/landing/047-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                </div>
                                <div class="ant-col ant-col-xs-21 ant-col-sm-22 ant-col-md-22 ant-col-lg-22" style="padding: 5px;">
                                  Universitas Katolik Parahyangan
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div data-index="3" class="slick-slide slick-active" tabindex="-1" aria-hidden="false" style="outline: none; width: 402px;">
                      <div>
                        <div class="card-container" tabindex="-1" style="width: 100%; display: inline-block;">
                          <div class="sc-hEsumM jjuRoP">
                            <div class="imageFrame ">
                              <div class="image">
                                <img src="/images/placeholder.svg" width="256" height="256" alt="Azra Career Meet Up Jakarta 2026">
                              </div>
                              <div class="bg-image">
                                <img src="/images/placeholder.svg" width="256" height="256" role="presentation" draggable="false">
                              </div>
                            </div>
                            <div class="ant-row-flex ant-row-flex-space-between titleContainerRow ">
                              <div class="ant-col ant-col-20">
                                <a href="#">
                                  <p title="Azra Career Meet Up Jakarta 2026" class="titleSize">
                                    Azra Career Meet Up Jakarta 2026
                                  </p>
                                </a>
                              </div>
                              <div class="ant-col">
                                <div class="sc-kvZOFW jrWyfO">
                                  <button class="shareButton ant-dropdown-trigger" type="button">
                                    <img src="/images/landing/050-img-icon.webp" class="img-icon" role="presentation" width="20" height="20" draggable="false">
                                  </button>
                                </div>
                              </div>
                            </div>
                            <div class="dateNLocation">
                              <div class="ant-row-flex calender " style="margin: -5px;">
                                <div class="ant-col ant-col-xs-3 ant-col-sm-2 ant-col-md-2 ant-col-lg-2" style="padding: 5px; display: flex;">
                                  <img src="/images/landing/051-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                </div>
                                <div class="ant-col ant-col-xs-21 ant-col-sm-22 ant-col-md-22 ant-col-lg-22" style="padding: 5px;">
                                  19 Sep 2026
                                </div>
                              </div>
                              <div class="ant-row-flex location " style="margin: -5px;">
                                <div class="ant-col ant-col-xs-3 ant-col-sm-2 ant-col-md-2 ant-col-lg-2" style="padding: 5px; display: flex;">
                                  <img src="/images/landing/052-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                </div>
                                <div class="ant-col ant-col-xs-21 ant-col-sm-22 ant-col-md-22 ant-col-lg-22" style="padding: 5px;">
                                  AMDI Building, Jakarta Utara
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div data-index="4" class="slick-slide" tabindex="-1" aria-hidden="true" style="outline: none; width: 402px;">
                    </div>
                    <div data-index="5" class="slick-slide" tabindex="-1" aria-hidden="true" style="outline: none; width: 402px;">
                    </div>
                    <div data-index="6" class="slick-slide" tabindex="-1" aria-hidden="true" style="outline: none; width: 402px;">
                    </div>
                  </div>
                </div>
                <button type="button" data-role="none" class="slick-arrow slick-next" style="display: block;"> Next</button>
                <ul class="slick-dots" style="display: block;">
                  <li class="slick-active">
                    <button>1</button>
                  </li>
                  <li class="">
                    <button>2</button>
                  </li>
                  <li class="">
                    <button>3</button>
                  </li>
                  <li class="">
                    <button>4</button>
                  </li>
                </ul>
              </div>
            </div>
            <div class="link-style">
              <a href="#">
                <span>Lihat Lainnya</span>
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="long-arrow-alt-right" class="svg-inline--fa fa-long-arrow-alt-right fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M313.941 216H12c-6.627 0-12 5.373-12 12v56c0 6.627 5.373 12 12 12h301.941v46.059c0 21.382 25.851 32.09 40.971 16.971l86.059-86.059c9.373-9.373 9.373-24.569 0-33.941l-86.059-86.059c-15.119-15.119-40.971-4.411-40.971 16.971V216z"></path></svg>
              </a>
            </div>
          </div>
        </div>
        <div class="sc-feJyhm jjjbSX">
          <div class="title-container">
            <h2 class="headerTitle">
              <span>Berita &amp; Artikel</span>
            </h2>
            <div class="title-line">
            </div>
            <p class="description">
              <span style="display:block;text-align:left;">Dapatkan informasi terkini mengenai Azra Career di sini<br></span>
            </p>
          </div>
          <div class="news-articles-list-and-see-more-container">
            <div class="sc-kafWEX ixvYMq">
              <div class="slick-slider imageCarousel slick-initialized" dir="ltr">
                <button type="button" data-role="none" class="slick-arrow slick-prev slick-disabled" style="display: block;"> Previous</button>
                <div class="slick-list">
                  <div class="slick-track" style="width: 3216px; opacity: 1; transform: translate3d(0px, 0px, 0px);">
                    <div data-index="0" class="slick-slide slick-active slick-current" tabindex="-1" aria-hidden="false" style="outline: none; width: 1608px;">
                      <div>
                        <div class="container-slider" tabindex="-1" style="width: 100%; display: inline-block;">
                          <div class="ant-row-flex" style="margin: -10px;">
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                              <div class="sc-cIShpX gGRFME">
                                <div class="ant-row-flex ant-row-flex-center" style="margin-left: -15px; margin-right: -15px;">
                                  <div class="ant-col image-frame-container ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-10" style="padding-left: 15px; padding-right: 15px;">
                                    <div class="imageFrame ">
                                      <img class="thumbnail" src="/images/placeholder.svg" width="256" height="256" alt="Explore, Learn, Grow: Azra Career Company Visit x Azra Otoparts">
                                      <img class="background" src="/images/placeholder.svg" width="256" height="256" role="presentation" draggable="false">
                                    </div>
                                  </div>
                                  <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-14" style="padding-left: 15px; padding-right: 15px;">
                                    <div class="information-container">
                                      <div class="category news-category ">
                                        Berita
                                      </div>
                                      <div class="titlePosition ">
                                        <div class="titleSize">
                                          <a href="#">
                                            <p title="Explore, Learn, Grow: Azra Career Company Visit x Azra Otoparts">
                                              Explore, Learn, Grow: Azra Career Company Visit x Azra Otoparts
                                            </p>
                                          </a>
                                        </div>
                                      </div>
                                      <p class="description ">
                                        Mengenal Dunia Kerja Lebih Dekat melalui Azra Career Company Visit Sebagai...
                                      </p>
                                      <div class="date ">
                                        <div class="ant-row" style="margin: -5px;">
                                          <div class="ant-col ant-col-12 date-container" style="padding: 5px;">
                                            <img src="/images/landing/055-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                            <span> 29-May-2026</span>
                                          </div>
                                          <div class="ant-col ant-col-12 btn-share-container" style="padding: 5px;">
                                            <div class="sc-kvZOFW jrWyfO">
                                              <button class="btn-share ant-dropdown-trigger">
                                                <img src="/images/landing/056-img-icon.webp" class="img-icon" role="presentation" width="20" height="20" draggable="false">
                                                <span>Bagikan</span>
                                              </button>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                              <div class="sc-cIShpX gGRFME">
                                <div class="ant-row-flex ant-row-flex-center" style="margin-left: -15px; margin-right: -15px;">
                                  <div class="ant-col image-frame-container ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-10" style="padding-left: 15px; padding-right: 15px;">
                                    <div class="imageFrame ">
                                      <img class="thumbnail" src="/images/placeholder.svg" width="256" height="256" alt="Azra Virtue 2026: Mencapai Aspirasi Karier Bersama Azra">
                                      <img class="background" src="/images/placeholder.svg" width="256" height="256" role="presentation" draggable="false">
                                    </div>
                                  </div>
                                  <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-14" style="padding-left: 15px; padding-right: 15px;">
                                    <div class="information-container">
                                      <div class="category news-category ">
                                        Berita
                                      </div>
                                      <div class="titlePosition ">
                                        <div class="titleSize">
                                          <a href="#">
                                            <p title="Azra Virtue 2026: Mencapai Aspirasi Karier Bersama Azra">
                                              Azra Virtue 2026: Mencapai Aspirasi Karier Bersama Azra
                                            </p>
                                          </a>
                                        </div>
                                      </div>
                                      <p class="description ">
                                        Perkembangan dunia kerja yang semakin dinamis mendorong hadirnya cara baru ...
                                      </p>
                                      <div class="date ">
                                        <div class="ant-row" style="margin: -5px;">
                                          <div class="ant-col ant-col-12 date-container" style="padding: 5px;">
                                            <img src="/images/landing/059-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                            <span> 30-Mar-2026</span>
                                          </div>
                                          <div class="ant-col ant-col-12 btn-share-container" style="padding: 5px;">
                                            <div class="sc-kvZOFW jrWyfO">
                                              <button class="btn-share ant-dropdown-trigger">
                                                <img src="/images/landing/060-img-icon.webp" class="img-icon" role="presentation" width="20" height="20" draggable="false">
                                                <span>Bagikan</span>
                                              </button>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                              <div class="sc-cIShpX gGRFME">
                                <div class="ant-row-flex ant-row-flex-center" style="margin-left: -15px; margin-right: -15px;">
                                  <div class="ant-col image-frame-container ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-10" style="padding-left: 15px; padding-right: 15px;">
                                    <div class="imageFrame ">
                                      <img class="thumbnail" src="/images/placeholder.svg" width="256" height="256" alt="Semangat Azra1st Giving Back Session 2025">
                                      <img class="background" src="/images/placeholder.svg" width="256" height="256" role="presentation" draggable="false">
                                    </div>
                                  </div>
                                  <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-14" style="padding-left: 15px; padding-right: 15px;">
                                    <div class="information-container">
                                      <div class="category news-category ">
                                        Berita
                                      </div>
                                      <div class="titlePosition ">
                                        <div class="titleSize">
                                          <a href="#">
                                            <p title="Semangat Azra1st Giving Back Session 2025">
                                              Semangat Azra1st Giving Back Session 2025
                                            </p>
                                          </a>
                                        </div>
                                      </div>
                                      <p class="description ">
                                        Menjadi penerima Beasiswa Azra1st bukan hanya soal mendapatkan dukungan pe...
                                      </p>
                                      <div class="date ">
                                        <div class="ant-row" style="margin: -5px;">
                                          <div class="ant-col ant-col-12 date-container" style="padding: 5px;">
                                            <img src="/images/landing/063-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                            <span> 27-Oct-2025</span>
                                          </div>
                                          <div class="ant-col ant-col-12 btn-share-container" style="padding: 5px;">
                                            <div class="sc-kvZOFW jrWyfO">
                                              <button class="btn-share ant-dropdown-trigger">
                                                <img src="/images/landing/064-img-icon.webp" class="img-icon" role="presentation" width="20" height="20" draggable="false">
                                                <span>Bagikan</span>
                                              </button>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                              <div class="sc-cIShpX gGRFME">
                                <div class="ant-row-flex ant-row-flex-center" style="margin-left: -15px; margin-right: -15px;">
                                  <div class="ant-col image-frame-container ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-10" style="padding-left: 15px; padding-right: 15px;">
                                    <div class="imageFrame ">
                                      <img class="thumbnail" src="/images/placeholder.svg" width="256" height="256" alt="Festival Azra 2025: Merayakan Kebersamaan, Wellbeing, dan Prestasi Insan Azra ">
                                      <img class="background" src="/images/placeholder.svg" width="256" height="256" role="presentation" draggable="false">
                                    </div>
                                  </div>
                                  <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-14" style="padding-left: 15px; padding-right: 15px;">
                                    <div class="information-container">
                                      <div class="category news-category ">
                                        Berita
                                      </div>
                                      <div class="titlePosition ">
                                        <div class="titleSize">
                                          <a href="#">
                                            <p title="Festival Azra 2025: Merayakan Kebersamaan, Wellbeing, dan Prestasi Insan Azra ">
                                              Festival Azra 2025: Merayakan Kebersamaan, Wellbeing, dan Prestasi Insan Azra
                                            </p>
                                          </a>
                                        </div>
                                      </div>
                                      <p class="description ">
                                        Jakarta kembali diramaikan oleh gegap gempita ribuan orang yang memenuhi Pl...
                                      </p>
                                      <div class="date ">
                                        <div class="ant-row" style="margin: -5px;">
                                          <div class="ant-col ant-col-12 date-container" style="padding: 5px;">
                                            <img src="/images/landing/067-img-icon.svg" class="img-icon" role="presentation" width="16" height="16" draggable="false">
                                            <span> 26-Sep-2025</span>
                                          </div>
                                          <div class="ant-col ant-col-12 btn-share-container" style="padding: 5px;">
                                            <div class="sc-kvZOFW jrWyfO">
                                              <button class="btn-share ant-dropdown-trigger">
                                                <img src="/images/landing/068-img-icon.webp" class="img-icon" role="presentation" width="20" height="20" draggable="false">
                                                <span>Bagikan</span>
                                              </button>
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
                      </div>
                    </div>
                    <div data-index="1" class="slick-slide" tabindex="-1" aria-hidden="true" style="outline: none; width: 1608px;">
                    </div>
                  </div>
                </div>
                <button type="button" data-role="none" class="slick-arrow slick-next" style="display: block;"> Next</button>
                <ul class="slick-dots" style="display: block;">
                  <li class="slick-active">
                    <button>1</button>
                  </li>
                  <li class="">
                    <button>2</button>
                  </li>
                </ul>
              </div>
            </div>
            <div class="link-style">
              <a href="#">
                <span>Lihat Lainnya</span>
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="long-arrow-alt-right" class="svg-inline--fa fa-long-arrow-alt-right fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M313.941 216H12c-6.627 0-12 5.373-12 12v56c0 6.627 5.373 12 12 12h301.941v46.059c0 21.382 25.851 32.09 40.971 16.971l86.059-86.059c9.373-9.373 9.373-24.569 0-33.941l-86.059-86.059c-15.119-15.119-40.971-4.411-40.971 16.971V216z"></path></svg>
              </a>
            </div>
          </div>
        </div>
        <div class="sc-iELTvK gkNiKI">
          <h2 class="title">
            <span>Kesempatan berkarir di RS Azra</span>
          </h2>
          <div class="line">
          </div>
          <div class="company-list-container">
            <div class="slide sliding-background-1">
              <div class="sc-cmTdod iEwQFI">
                <div class="ant-row-flex container" style="margin: -22.5px;">
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IGD</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>ICU</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Inap</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Bedah</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebidanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Radiologi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laboratorium</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Farmasi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Gizi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Fisioterapi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Administrasi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keuangan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>SDM</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IT</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laundry</span>
                    </div>
                  </div>
                </div>
                <div class="ant-row-flex container" style="margin: -22.5px;">
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keamanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebersihan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IGD</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>ICU</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Inap</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Bedah</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebidanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Radiologi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laboratorium</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Farmasi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Gizi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Fisioterapi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Administrasi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keuangan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>SDM</span>
                    </div>
                  </div>
                </div>
                <div class="ant-row-flex container" style="margin: -22.5px;">
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IT</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laundry</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keamanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebersihan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IGD</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>ICU</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Inap</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Bedah</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebidanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Radiologi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laboratorium</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Farmasi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Gizi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Fisioterapi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Administrasi</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="slide sliding-background-2">
              <div class="sc-cmTdod iEwQFI">
                <div class="ant-row-flex container" style="margin: -22.5px;">
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keuangan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>SDM</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IT</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laundry</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keamanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebersihan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IGD</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>ICU</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Inap</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Bedah</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebidanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Radiologi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laboratorium</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Farmasi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Gizi</span>
                    </div>
                  </div>
                </div>
                <div class="ant-row-flex container" style="margin: -22.5px;">
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Fisioterapi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Administrasi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keuangan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>SDM</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IT</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laundry</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keamanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebersihan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IGD</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>ICU</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Inap</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Bedah</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebidanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Radiologi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laboratorium</span>
                    </div>
                  </div>
                </div>
                <div class="ant-row-flex container" style="margin: -22.5px;">
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Farmasi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Gizi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Fisioterapi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Administrasi</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keuangan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>SDM</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IT</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Laundry</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Keamanan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebersihan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>IGD</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>ICU</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Inap</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Rawat Jalan</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Bedah</span>
                    </div>
                  </div>
                  <div class="ant-col ant-col-3" style="padding: 22.5px;">
                    <div class="card azra-unit-card">
                      <img src="/images/logo.png" width="124" height="124" role="presentation" alt="Azra">
                      <span>Kebidanan</span>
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
@endsection

@push('scripts')
<script>
(function () {
  var section = document.getElementById('azra-search-section');
  var bar = document.getElementById('azra-sticky-search');
  if (!section || !bar) return;
  var visible = true;
  var apply = function () {
    if (visible) { bar.classList.remove('is-visible'); bar.setAttribute('aria-hidden', 'true'); }
    else { bar.classList.add('is-visible'); bar.setAttribute('aria-hidden', 'false'); }
  };
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      visible = entries[0].isIntersecting;
      apply();
    }, { threshold: 0, rootMargin: '-70px 0px 0px 0px' }).observe(section);
  } else {
    window.addEventListener('scroll', function () {
      visible = section.getBoundingClientRect().bottom > 70;
      apply();
    }, { passive: true });
  }
  apply();
})();
</script>
@endpush
