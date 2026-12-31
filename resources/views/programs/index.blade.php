<x-layouts.app title="Program & Aktivitas - ATS RS Azra">
  <div class="flex items-center justify-between mb-5">
    <div><h1 class="text-xl font-semibold text-gray-900">Program & Aktivitas</h1><p class="text-xs text-gray-500 mt-0.5">Konten halaman Program Kami dan galeri landing (program/aktivitas/event).</p></div>
    <a href="{{ route('program-admin.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors ease-out duration-150">Tambah</a>
  </div>
  @if (session('status'))
    <div class="mb-4 px-4 py-2.5 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="mb-4 px-4 py-2.5 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">Periksa kembali input Anda.</div>
  @endif
  <form method="GET" class="mb-3 flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Cari judul..." class="w-full max-w-xs px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus-ring">
    <select name="kategori" class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus-ring">
      <option value="">Semua kategori</option>
      @foreach($categories as $cat)<option value="{{ $cat->value }}" @selected(request('kategori')===$cat->value)>{{ $cat->label() }}</option>@endforeach
    </select>
    <button class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white hover:bg-gray-50">Filter</button>
  </form>
  <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider"><tr><th class="px-4 py-3 text-left">Judul</th><th class="px-4 py-3 text-left">Kategori</th><th class="px-4 py-3 text-left">Urutan</th><th class="px-4 py-3 text-left">Aktif</th><th class="px-4 py-3"></th></tr></thead>
    <tbody class="divide-y divide-gray-100">
      @forelse($programs as $p)
      <tr>
        <td class="px-4 py-3"><div class="font-medium text-gray-900">{{ $p->judul }}</div><div class="text-xs text-gray-400">{{ $p->slug }}</div></td>
        <td class="px-4 py-3 text-gray-600">{{ $p->kategori?->label() ?? $p->kategori }}</td>
        <td class="px-4 py-3 text-gray-600">{{ $p->urutan }}</td>
        <td class="px-4 py-3">{!! $p->is_active ? '<span class="text-green-700">Ya</span>' : '<span class="text-gray-400">Tidak</span>' !!}</td>
        <td class="px-4 py-3 text-right whitespace-nowrap">
          <a href="{{ route('program-admin.edit',$p) }}" class="text-primary hover:underline mr-3">Edit</a>
          <form method="POST" action="{{ route('program-admin.destroy',$p) }}" class="inline" onsubmit="return confirm('Hapus item ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada data.</td></tr>
      @endforelse
    </tbody></table>
  </div>
  <div class="mt-3">{{ $programs->links() }}</div>
</x-layouts.app>