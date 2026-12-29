<x-layouts.career
    :active="$active ?? ''"
    :seo-title="$seoTitle ?? 'Karier - RS Azra'"
    :seo-description="$seoDescription ?? ''"
    :canonical="$canonical ?? null"
    :robots="$robots ?? 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1'"
>
<div style="height: 100%;">
  <div class="sc-fAjcbJ jLDEcw isoLayoutContentWrapper">
    <div class="sc-caSCKo jhLkGz">
      <div class="container-banner-agenda">
        <h1 class="title-banner-agenda">
          <span>Lowongan</span>
        </h1>
        <div class="line-divider">
        </div>
        <p class="description">
          <span>Kami membuka kesempatan yang sama, baik untuk para talenta muda dan juga untuk para profesional. Pilih kategori yang sesuai dengan pengalaman kerjamu!</span>
        </p>
        <div class="background-img-baner-agenda bg-agenda-hexa">
        </div>
        <div class="background-img-baner-agenda bg-agenda-circle">
        </div>
        <div class="background-img-baner-agenda bg-agenda-arrowup">
        </div>
        <div class="background-img-baner-agenda bg-agenda-circle" style="top: 3rem; left: 9rem; opacity: 0.07;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-arrowup" style="top: 3rem; left: 6rem; opacity: 0.07;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-circle" style="top: 6rem; left: 6rem; opacity: 0.07;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-arrowup" style="top: 0px; left: 9rem; opacity: 0.2;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-hexa" style="top: 0px; left: 6rem;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-hexa" style="right: 9rem; left: unset;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-circle" style="right: 6rem; left: unset;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-arrowup" style="right: 6rem; left: unset;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-circle" style="top: 3rem; right: 0rem; left: unset; opacity: 0.07;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-arrowup" style="top: 3rem; right: 3rem; left: unset; opacity: 0.07;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-circle" style="top: 6rem; right: 3rem; left: unset; opacity: 0.07;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-arrowup" style="top: 0px; right: 0rem; left: unset; opacity: 0.2;">
        </div>
        <div class="background-img-baner-agenda bg-agenda-hexa" style="top: 0px; right: 3rem; left: unset;">
        </div>
      </div>
      <div>
        <div from="lowongan" class="sc-ksYbfQ oOAcJ">
          <div from="lowongan" class="sc-kgAjT ixYEga">
            <form class="ant-form ant-form-horizontal container" method="GET" action="{{ route('lowongan-kerja.index') }}">
              <div class="ant-row-flex ant-row-flex-middle" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-21" style="padding: 10px;">
                  <div class="ant-row-flex ant-row-flex-middle">
                    <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-9">
                      <span class="azra-search-input">
                        <span class="ant-input-prefix">
                          <i aria-label="icon: search" class="anticon anticon-search">
                            <svg viewBox="64 64 896 896" focusable="false" data-icon="search" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z"></path></svg>
                          </i>
                        </span>
                        <input class="ant-input" placeholder="Cari lowongan yang Anda inginkan..." type="text" id="posisiSearchVacancynormal" name="q" value="{{ request('q') }}" autocomplete="off">
                      </span>
                    </div>
                    <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-5" style="padding: 10px;">
                      <select name="unit" class="azra-filter-select" aria-label="Semua Perusahaan">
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
                    </div>
                    <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-5" style="padding: 10px;">
                      <select name="fungsi" class="azra-filter-select" aria-label="Semua Fungsi">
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
                    </div>
                    <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-5" style="padding: 10px;">
                      <select name="jenjang" class="azra-filter-select" aria-label="Semua Jenjang">
                        <option value=""> Semua Jenjang </option>
                        <option value="Mahasiswa"> Mahasiswa </option>
                        <option value="Lulusan Baru"> Lulusan Baru </option>
                        <option value="Profesional"> Profesional </option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-24 ant-col-lg-3" style="padding: 10px;">
                  <button type="submit" class="ant-btn search-btn ant-btn-block"><span>Cari</span></button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="sc-hXRMBi fvvUzK">
        <div class="ant-row-flex ant-row-flex-space-between" style="margin: -10px;">
          <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
            <div class="ant-row-flex" style="margin: -10px;">
              <div class="ant-col" style="padding: 10px;">
                <h2>
                  ({{ $total }})
                  <span>Pekerjaan tersedia</span>
                </h2>
                <div class="title-line">
                </div>
              </div>
              <div class="ant-col switch-container" style="padding: 10px;">
                <div>
                  <button type="button" role="switch" aria-checked="false" class="sesuai-profil-switch ant-switch"><span class="ant-switch-inner"></span></button>
                </div>
                <p class="switch-desc">
                  <span>Hanya lowongan sesuai profil</span>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="sc-epnACN eDVYIX">
        <div class="ant-row-flex" style="margin: -10px;">
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Perawat ICU
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit ICU
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Keperawatan
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru & Profesional
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Desember 2026
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'perawat-icu']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'perawat-icu']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Dokter Umum IGD
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit IGD
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Kedokteran
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Profesional
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Desember 2026
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'dokter-umum-igd']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'dokter-umum-igd']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Bidan Rawat Inap
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit Kebidanan
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Kebidanan
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru & Profesional
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 15 Januari 2027
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'bidan-rawat-inap']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'bidan-rawat-inap']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Analis Laboratorium
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit Laboratorium
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Kesehatan
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 20 Januari 2027
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'analis-laboratorium']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'analis-laboratorium']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Apoteker
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit Farmasi
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Kefarmasian
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Profesional
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Desember 2026
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'apoteker']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'apoteker']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Ahli Gizi
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit Gizi
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Kesehatan
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 10 Januari 2027
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'ahli-gizi']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'ahli-gizi']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Fisioterapis
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit Fisioterapi
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Kesehatan
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru & Profesional
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 28 Februari 2027
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'fisioterapis']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'fisioterapis']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Staf Administrasi
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit Administrasi
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Administrasi
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Desember 2026
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'staf-administrasi']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'staf-administrasi']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Staf Keuangan
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit Keuangan
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Keuangan
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Profesional
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Januari 2027
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'staf-keuangan']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'staf-keuangan']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Staf IT Support
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit IT
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Teknologi Informasi
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru & Profesional
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 31 Januari 2027
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'staf-it-support']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'staf-it-support']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Radiografer
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit Radiologi
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Kesehatan
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Lulusan Baru
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 15 Februari 2027
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'radiografer']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'radiografer']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
          <div class="ant-col ant-col-xs-24 ant-col-sm-12 ant-col-md-12 ant-col-lg-8" style="padding: 10px;">
            <div class="parent-container">
              <div class="img-btn-share-container">
                <div class="ant-row-flex ant-row-flex-space-between ant-row-flex-middle" style="margin: -10px;">
                  <div class="ant-col ant-col-6" style="padding: 10px;">
                    <img class="img-company" src="/images/logo.png" alt="RS Azra" width="65" height="65">
                  </div>
                  <div class="ant-col" style="padding: 10px;">
                    <div class="ant-row-flex ant-row-flex-end ant-row-flex-middle list-mode-share-save-container" style="margin: -3px;">
                      <div class="ant-col" style="padding: 3px;">
                        <div class="sc-kvZOFW jrWyfO">
                          <button class="btn share ant-dropdown-trigger" type="button" draggable="false" aria-label="Bagikan lowongan">
                            <img src="/images/landing/035-img-icon.webp" role="presentation" draggable="false" width="16" height="16">
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <h3 class=" vacancy-title">
                Staf SDM
              </h3>
              <p class=" vacancy-company">
                RS Azra · Unit SDM
              </p>
              <div class="ant-row-flex" style="margin-left: -5px; margin-right: -5px;">
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                    &nbsp;Sumber Daya Manusia
                  </p>
                </div>
                <div class="ant-col" style="padding-left: 5px; padding-right: 5px;">
                  <p class="info">
                    <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle" class="svg-inline--fa fa-circle fa-w-16 info-icon dot-icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8z"></path></svg>
                    &nbsp;Profesional
                  </p>
                </div>
              </div>
              <p class=" info batas-lamar">
                <img src="/images/landing/035-img-icon.webp" class="info-icon" role="presentation" width="16" height="16">
                &nbsp;
                <span>Batas Lamar</span>
                : 28 Februari 2027
              </p>
              <div class="divider ant-divider ant-divider-horizontal" role="separator">
              </div>
              <div class="ant-row-flex" style="margin: -10px;">
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' =>
                    'staf-sdm']) }}">
                    <button type="button" class="ant-btn lihat-detail-btn  ant-btn-block"><span>Lihat Detail</span></button>
                  </a>
                </div>
                <div class="ant-col ant-col-xs-24 ant-col-sm-24 ant-col-md-12 ant-col-lg-12" style="padding: 10px;">
                  <a href="{{ route('lowongan-kerja.show', ['slug' => 'staf-sdm']) }}"><button type="button" class="ant-btn lamar-btn  ant-btn-block"><span>Lamar</span></button></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="sc-iQNlJl dnMtZv">
        <div class="ant-row-flex ant-row-flex-space-between">
          <div class="ant-col">
            <p>
              <span>Menampilkan</span>
              1-{{ $shown }}
              <span>dari</span>
              {{ $total }} data
            </p>
          </div>
          <div class="ant-col">
            <ul class="ant-pagination" unselectable="unselectable">
              <li title="Previous Page" class="ant-pagination-disabled ant-pagination-prev" aria-disabled="true">
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="angle-left" class="svg-inline--fa fa-angle-left fa-w-8 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 512"><path fill="currentColor" d="M31.7 239l136-136c9.4-9.4 24.6-9.4 33.9 0l22.6 22.6c9.4 9.4 9.4 24.6 0 33.9L127.9 256l96.4 96.4c9.4 9.4 9.4 24.6 0 33.9L201.7 409c-9.4 9.4-24.6 9.4-33.9 0l-136-136c-9.5-9.4-9.5-24.6-.1-34z"></path></svg>
              </li>
              <li title="1" class="ant-pagination-item ant-pagination-item-1 ant-pagination-item-active" tabindex="0">
                <a href="#">1</a>
              </li>
              <li title="2" class="ant-pagination-item ant-pagination-item-2" tabindex="0">
                <a href="#">2</a>
              </li>
              <li title="3" class="ant-pagination-item ant-pagination-item-3" tabindex="0">
                <a href="#">3</a>
              </li>
              <li title="Next Page" tabindex="0" class=" ant-pagination-next" aria-disabled="false">
                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="angle-right" class="svg-inline--fa fa-angle-right fa-w-8 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 512"><path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path></svg>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</x-layouts.career>
