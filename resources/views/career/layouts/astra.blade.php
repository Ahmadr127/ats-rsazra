@php
    /** @var string $active  menu yang aktif: home|lowongan|program|bantuan */
    $active = $active ?? '';
    $seoTitle = $seoTitle ?? 'Karier - RS Azra';
    $seoDescription = $seoDescription ?? '';
    $canonical = $canonical ?? route('home');
    $robots = $robots ?? 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1';
@endphp
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="robots" content="{{ $robots }}">
    <link rel="icon" href="{{ asset('images/logo-tab.png') }}">
    <link rel="stylesheet" href="{{ asset('css/azra-landing.css') }}">
  </head>
  <body id="career-main-container">
    <noscript>Anda perlu mengaktifkan JavaScript untuk menjalankan aplikasi ini.</noscript>
    <div id="root">
      <div class="sc-eqIVtm fYuwqB">
        <div>
          <div class="sc-dnqmqq SWwfg">
            <section class="ant-layout" style="min-height: 100vh;">
              <div class="sc-ifAKCX cjGGJh">
                <div class="sideMenuSection">
                  <nav>
                    <ul>
                      <li>
                        <a href="{{ route('home') }}"@if ($active === 'home') class="active-menu" aria-current="page"@endif><span>Beranda</span></a>
                      </li>
                      <li>
                        <a href="{{ route('lowongan-kerja.index') }}"@if ($active === 'lowongan') class="active-menu" aria-current="page"@endif><span>Lowongan</span></a>
                      </li>
                      <li>
                        <a href="#"><span>Agenda</span></a>
                      </li>
                      <li>
                        <a href="{{ route('program.index') }}"@if ($active === 'program') class="active-menu" aria-current="page"@endif><span>Program Kami</span></a>
                      </li>
                      <li>
                        <a href="#"><span>Berita dan Artikel</span></a>
                      </li>
                      <li>
                        <a href="#"><span>Tentang Kami</span></a>
                      </li>
                      <li>
                        <a href="{{ route('bantuan.index') }}"@if ($active === 'bantuan') class="active-menu" aria-current="page"@endif><span>Pusat Bantuan</span></a>
                        <hr>
                      </li>
                      <li>
                        <a href="{{ route('login') }}"><span>Masuk</span></a>
                      </li>
                      <li>
                        <a href="{{ route('login') }}"><span>Daftar</span></a>
                      </li>
                    </ul>
                  </nav>
                </div>
              </div>
              <div class="sc-EHOje fFcdtj">
                <div class="sideMenuSection">
                  <nav class="menuContainer">
                    <button><span class="dot"></span> RS Azra</button>
                    <hr>
                    <button>
                      <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="user" class="svg-inline--fa fa-user fa-w-14 icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128zm89.6 32h-16.7c-22.2 10.2-46.9 16-72.9 16s-50.6-5.8-72.9-16h-16.7C60.2 288 0 348.2 0 422.4V464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-41.6c0-74.2-60.2-134.4-134.4-134.4z"></path></svg>
                      <span>Profil</span>
                    </button>
                    <button>
                      <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="history" class="svg-inline--fa fa-history fa-w-16 icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M504 255.531c.253 136.64-111.18 248.372-247.82 248.468-59.015.042-113.223-20.53-155.822-54.911-11.077-8.94-11.905-25.541-1.839-35.607l11.267-11.267c8.609-8.609 22.353-9.551 31.891-1.984C173.062 425.135 212.781 440 256 440c101.705 0 184-82.311 184-184 0-101.705-82.311-184-184-184-48.814 0-93.149 18.969-126.068 49.932l50.754 50.754c10.08 10.08 2.941 27.314-11.313 27.314H24c-8.837 0-16-7.163-16-16V38.627c0-14.254 17.234-21.393 27.314-11.314l49.372 49.372C129.209 34.136 189.552 8 256 8c136.81 0 247.747 110.78 248 247.531zm-180.912 78.784l9.823-12.63c8.138-10.463 6.253-25.542-4.21-33.679L288 256.349V152c0-13.255-10.745-24-24-24h-16c-13.255 0-24 10.745-24 24v135.651l65.409 50.874c10.463 8.137 25.541 6.253 33.679-4.21z"></path></svg>
                      <span>Riwayat Lamaran</span>
                    </button>
                    <button>
                      <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="key" class="svg-inline--fa fa-key fa-w-16 icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M512 176.001C512 273.203 433.202 352 336 352c-11.22 0-22.19-1.062-32.827-3.069l-24.012 27.014A23.999 23.999 0 0 1 261.223 384H224v40c0 13.255-10.745 24-24 24h-40v40c0 13.255-10.745 24-24 24H24c-13.255 0-24-10.745-24-24v-78.059c0-6.365 2.529-12.47 7.029-16.971l161.802-161.802C163.108 213.814 160 195.271 160 176 160 78.798 238.797.001 335.999 0 433.488-.001 512 78.511 512 176.001zM336 128c0 26.51 21.49 48 48 48s48-21.49 48-48-21.49-48-48-48-48 21.49-48 48z"></path></svg>
                      <span>Ubah Sandi</span>
                    </button>
                    <button style="display: flex; align-items: center; gap: 0.6rem;">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3.33334" y="3.3335" width="13.3333" height="4.16667" rx="1" stroke="#DFE2E6" stroke-width="2"></rect><path d="M3.33334 14.5C3.33334 13.5572 3.33334 13.0858 3.62624 12.7929C3.91913 12.5 4.39053 12.5 5.33334 12.5H7.50001V14.6667C7.50001 15.6095 7.50001 16.0809 7.20712 16.3738C6.91422 16.6667 6.44282 16.6667 5.50001 16.6667H5.33334C4.39053 16.6667 3.91913 16.6667 3.62624 16.3738C3.33334 16.0809 3.33334 15.6095 3.33334 14.6667V14.5Z" stroke="#DFE2E6" stroke-width="2"></path><path d="M12.5 12.5H14.6667C15.6095 12.5 16.0809 12.5 16.3738 12.7929C16.6667 13.0858 16.6667 13.5572 16.6667 14.5V14.6667C16.6667 15.6095 16.6667 16.0809 16.3738 16.3738C16.0809 16.6667 15.6095 16.6667 14.6667 16.6667H14.5C13.5572 16.6667 13.0858 16.6667 12.7929 16.3738C12.5 16.0809 12.5 15.6095 12.5 14.6667V12.5Z" stroke="#DFE2E6" stroke-width="2"></path></svg>
                      <span>Autentikasi 2 Langkah</span>
                    </button>
                    <hr>
                    <button>
                      <span>Keluar</span>
                      <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="sign-out-alt" class="svg-inline--fa fa-sign-out-alt fa-w-16 icon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M497 273L329 441c-15 15-41 4.5-41-17v-96H152c-13.3 0-24-10.7-24-24v-96c0-13.3 10.7-24 24-24h136V88c0-21.4 25.9-32 41-17l168 168c9.3 9.4 9.3 24.6 0 34zM192 436v-40c0-6.6-5.4-12-12-12H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h84c6.6 0 12-5.4 12-12V76c0-6.6-5.4-12-12-12H96c-53 0-96 43-96 96v192c0 53 43 96 96 96h84c6.6 0 12-5.4 12-12z"></path></svg>
                    </button>
                  </nav>
                </div>
              </div>
              <div id="career-main-topbar" data-rtl="ltr" class="sc-bdVaJa WSoUP">
                <header class="isomorphicTopbar collapsed ant-layout-header" style="width: 100%; height: 4.375rem;">
                  <div class="ant-row-flex ant-row-flex-space-between" style="width: 100%;">
                    <div class="ant-col">
                      <div>
                        <a href="https://rsazra.co.id"><img src="/images/logo.png" height="40" width="37" alt="RS Azra"></a>
                      </div>
                    </div>
                    <div class="ant-col menu-list-container">
                      <nav class="menu-list">
                        <div class="sc-bwzfXH gBTttG">
                          <a href="{{ route('home') }}"@if ($active === 'home') class="active" aria-current="page"@endif><span>Beranda</span></a>
                        </div>
                        <div class="sc-bwzfXH gBTttG">
                          <a href="{{ route('lowongan-kerja.index') }}"@if ($active === 'lowongan') class="active" aria-current="page"@endif><span>Lowongan</span></a>
                        </div>
                        <div class="sc-bwzfXH gBTttG">
                          <a href="{{ route('program.index') }}"@if ($active === 'program') class="active" aria-current="page"@endif><span>Program Kami</span></a>
                        </div>
                        <div class="sc-bwzfXH gBTttG">
                          <a href="#"><span>Agenda</span></a>
                        </div>
                        <div class="sc-bwzfXH gBTttG">
                          <a href="#"><span>Berita dan Artikel</span></a>
                        </div>
                        <div class="sc-bwzfXH gBTttG">
                          <a href="#"><span>Tentang Kami</span></a>
                        </div>
                        <div class="sc-bwzfXH gBTttG">
                          <a href="{{ route('bantuan.index') }}"@if ($active === 'bantuan') class="active" aria-current="page"@endif><span>Pusat Bantuan</span></a>
                        </div>
                      </nav>
                    </div>
                    <div class="ant-col lang-and-profile-menu-container">
                      <div class="ant-row-flex desktop-right-button-menu-container">
                        <div class="ant-col">
                          <div class="sc-bwzfXH gBTttG">
                            <a href="{{ route('login') }}"><span>Daftar</span></a>
                          </div>
                        </div>
                        <div class="ant-col">
                          <div class="sc-bwzfXH gBTttG">
                            <a href="{{ route('login') }}"><span>Masuk</span></a>
                          </div>
                        </div>
                        <div class="ant-col" style="display: flex; align-items: center;">
                          <button type="button" class="customLang activeLang">ID</button>
                          <button type="button" class="customLang">EN</button>
                        </div>
                      </div>
                      <div class="toggleButton">
                        <button type="button" class="customLang activeLang">ID</button>
                        <button type="button" class="customLang">EN</button>
                        <div class="sc-htpNat ddbbXP">
                          <button class="toggle-button">
                            <div class="toggle-button_line">
                            </div>
                            <div class="toggle-button_line">
                            </div>
                            <div class="toggle-button_line">
                            </div>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </header>
              </div>
              <main class="ant-layout-content" id="career-main-content-container" style="flex-shrink: 0; background: rgb(248, 250, 250); position: relative; min-height: 15rem;">
                @yield('content')
              </main>
              <footer class="ant-layout-footer" id="career-main-footer" style="padding: 0px;">
                <div class="sc-gzVnrw iSMudH">
                  <div class="main-content-container">
                    <p class="main-text">
                      <span>Temukan kami di:</span>
                    </p>
                    <ul class="social-media-list">
                      <li>
                        <a target="__blank" href="https://instagram.com/rsazra">
                          <svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="instagram" class="svg-inline--fa fa-instagram fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path></svg>
                        </a>
                      </li>
                      <li>
                        <a target="__blank" href="https://web.facebook.com/AzraCareer/?_rdc=1&_rdr">
                          <svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="facebook" class="svg-inline--fa fa-facebook fa-w-16 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z"></path></svg>
                        </a>
                      </li>
                      <li>
                        <a target="__blank" href="#"><img class="x-logo" src="/images/landing/165-x.webp" alt="X" width="17" height="17" draggable="false"></a>
                      </li>
                      <li>
                        <a target="__blank" href="#">
                          <svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="linkedin" class="svg-inline--fa fa-linkedin fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z"></path></svg>
                        </a>
                      </li>
                      <li>
                        <a target="__blank" href="https://youtube.com/@rsazra">
                          <svg aria-hidden="true" focusable="false" data-prefix="fab" data-icon="youtube" class="svg-inline--fa fa-youtube fa-w-18 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path fill="currentColor" d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"></path></svg>
                        </a>
                      </li>
                    </ul>
                    <button class="btn-to-top">
                      <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-up" class="svg-inline--fa fa-arrow-up fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M34.9 289.5l-22.2-22.2c-9.4-9.4-9.4-24.6 0-33.9L207 39c9.4-9.4 24.6-9.4 33.9 0l194.3 194.3c9.4 9.4 9.4 24.6 0 33.9L413 289.4c-9.5 9.5-25 9.3-34.3-.4L264 168.6V456c0 13.3-10.7 24-24 24h-32c-13.3 0-24-10.7-24-24V168.6L69.2 289.1c-9.3 9.8-24.8 10-34.3.4z"></path></svg>
                      <span>Kembali ke atas</span>
                    </button>
                    <div class="bg">
                      <img src="/images/landing/166-img.webp" role="presentation">
                      <img src="/images/landing/167-img.webp" role="presentation">
                    </div>
                  </div>
                  <div class="trademark-container">
                    <div class="ant-row-flex ant-row-flex-space-between">
                      <div class="ant-col year-and-company-container ant-col-xs-24 ant-col-xs-order-2 ant-col-sm-24 ant-col-sm-order-2 ant-col-md-12 ant-col-md-order-1 ant-col-lg-12 ant-col-lg-order-1">
                        <p class="year-and-company">
                          2026 - RS AZRA
                        </p>
                      </div>
                      <div class="ant-col privacy-policy-terms-and-conditions-container ant-col-xs-24 ant-col-xs-order-1 ant-col-sm-24 ant-col-sm-order-1 ant-col-md-12 ant-col-md-order-2 ant-col-lg-12 ant-col-lg-order-2">
                        <a href="#"><span>Syarat dan Ketentuan</span></a>
                        <a href="https://rsazra.co.id" target="_blank"><span>Kebijakan Privasi</span></a>
                      </div>
                    </div>
                  </div>
                </div>
              </footer>
              @stack('scripts')
            </section>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>