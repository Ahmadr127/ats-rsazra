const fs = require('fs');
const p = 'resources/views/career/lowongan.blade.php';
const lines = fs.readFileSync(p, 'utf8').split('\n');
const start = 55; // index of line 56 (form)
const end = 121; // index of line 122 (after </form>)
if (!lines[start].includes('<form class="ant-form') || !lines[end - 1].includes('</form>')) {
  throw new Error('anchor tidak cocok: ' + lines[start] + ' | ' + lines[end - 1]);
}
const indent = '            ';
const block = `${indent}<form class="ant-form ant-form-horizontal container" method="GET" action="{{ route('lowongan-kerja.index') }}">
${indent}  <div class="azra-search-row">
${indent}    <span class="azra-search-input">
${indent}      <span class="ant-input-prefix">
${indent}        <i aria-label="icon: search" class="anticon anticon-search">
${indent}          <svg viewBox="64 64 896 896" focusable="false" data-icon="search" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z"></path></svg>
${indent}        </i>
${indent}      </span>
${indent}      <input class="ant-input" placeholder="Cari lowongan yang Anda inginkan..." type="text" id="posisiSearchVacancynormal" name="q" value="{{ request('q') }}" autocomplete="off">
${indent}    </span>
${indent}    <select name="unit" class="azra-filter-select" aria-label="Semua Perusahaan">
${indent}      <option value=""> Semua Perusahaan </option>
${indent}      <option value="IGD"> IGD </option>
${indent}      <option value="ICU"> ICU </option>
${indent}      <option value="Rawat Inap"> Rawat Inap </option>
${indent}      <option value="Rawat Jalan"> Rawat Jalan </option>
${indent}      <option value="Bedah"> Bedah </option>
${indent}      <option value="Kebidanan"> Kebidanan </option>
${indent}      <option value="Radiologi"> Radiologi </option>
${indent}      <option value="Laboratorium"> Laboratorium </option>
${indent}      <option value="Farmasi"> Farmasi </option>
${indent}      <option value="Gizi"> Gizi </option>
${indent}      <option value="Fisioterapi"> Fisioterapi </option>
${indent}      <option value="Administrasi"> Administrasi </option>
${indent}      <option value="Keuangan"> Keuangan </option>
${indent}      <option value="SDM"> SDM </option>
${indent}      <option value="IT"> IT </option>
${indent}      <option value="Laundry"> Laundry </option>
${indent}      <option value="Keamanan"> Keamanan </option>
${indent}      <option value="Kebersihan"> Kebersihan </option>
${indent}    </select>
${indent}    <select name="fungsi" class="azra-filter-select" aria-label="Semua Fungsi">
${indent}      <option value=""> Semua Fungsi </option>
${indent}      <option value="Keperawatan"> Keperawatan </option>
${indent}      <option value="Kedokteran"> Kedokteran </option>
${indent}      <option value="Kebidanan"> Kebidanan </option>
${indent}      <option value="Kesehatan"> Kesehatan </option>
${indent}      <option value="Kefarmasian"> Kefarmasian </option>
${indent}      <option value="Administrasi"> Administrasi </option>
${indent}      <option value="Keuangan"> Keuangan </option>
${indent}      <option value="Teknologi Informasi"> Teknologi Informasi </option>
${indent}      <option value="Sumber Daya Manusia"> Sumber Daya Manusia </option>
${indent}    </select>
${indent}    <select name="jenjang" class="azra-filter-select" aria-label="Semua Jenjang">
${indent}      <option value=""> Semua Jenjang </option>
${indent}      <option value="Mahasiswa"> Mahasiswa </option>
${indent}      <option value="Lulusan Baru"> Lulusan Baru </option>
${indent}      <option value="Profesional"> Profesional </option>
${indent}    </select>
${indent}    <button type="submit" class="ant-btn search-btn azra-search-submit"><span>Cari</span></button>
${indent}  </div>
${indent}</form>`;
const out = [...lines.slice(0, start), ...block.split('\n'), ...lines.slice(end)];
fs.writeFileSync(p, out.join('\n'), 'utf8');
console.log('lowongan filter form diganti; baris', start + 1, '-', start + block.split('\n').length);
