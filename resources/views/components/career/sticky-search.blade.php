@props([
    'action' => route('lowongan-kerja.index'),
    'options' => null,
    'sectionId' => 'azra-search-section',
    'placeholder' => 'Cari lowongan yang Anda inginkan...',
    'buttonLabel' => 'Cari Lowongan',
    'selectLabel' => 'Semua Perusahaan',
    'selectName' => 'unit',
    'qName' => 'q',
])

@php
    // Reusable: pilihan select bisa dikirim lewat prop `options` (value => label).
    // Jika tidak dikirim (null), ambil unit yang punya lowongan aktif.
    if ($options === null) {
        $options = \App\Models\Unit::whereHas('vacancies', fn ($q) => $q->publiclyListed())
            ->orderBy('nama')
            ->pluck('nama', 'id')
            ->all();
    } elseif ($options instanceof \Illuminate\Support\Collection) {
        $options = $options->all();
    }
    $options = is_array($options) ? $options : [];
@endphp

<div class="azra-sticky-search" id="azra-sticky-search" aria-hidden="true">
  <form method="GET" action="{{ $action }}" class="azra-sticky-search__inner">
    <span class="azra-sticky-search__field">
      <svg viewBox="64 64 896 896" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z"/></svg>
      <input type="text" name="{{ $qName }}" placeholder="{{ $placeholder }}" value="{{ request($qName) }}" aria-label="Cari lowongan" autocomplete="off">
    </span>
    @if (! empty($options))
    <select name="{{ $selectName }}" class="azra-sticky-search__select" aria-label="{{ $selectLabel }}">
      <option value=""> {{ $selectLabel }} </option>
      @foreach ($options as $value => $label)
      <option value="{{ $value }}" @selected((string) request($selectName) === (string) $value)>{{ $label }}</option>
      @endforeach
    </select>
    @endif
    <button type="submit" class="azra-sticky-search__btn">{{ $buttonLabel }}</button>
  </form>
</div>

@once
@push('scripts')
<script>
(function () {
  var bar = document.getElementById('azra-sticky-search');
  if (!bar) return;
  var section = document.getElementById(@js($sectionId));
  var apply = function (show) {
    if (show) { bar.classList.add('is-visible'); bar.setAttribute('aria-hidden', 'false'); }
    else { bar.classList.remove('is-visible'); bar.setAttribute('aria-hidden', 'true'); }
  };
  if (!section) {
    var onScroll = function () { apply(window.scrollY > 300); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    return;
  }
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      apply(!entries[0].isIntersecting);
    }, { threshold: 0, rootMargin: '-70px 0px 0px 0px' }).observe(section);
  } else {
    var fallback = function () { apply(section.getBoundingClientRect().bottom <= 70); };
    window.addEventListener('scroll', fallback, { passive: true });
    fallback();
  }
})();
</script>
@endpush
@endonce
