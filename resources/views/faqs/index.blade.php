<x-layouts.app title="FAQ Pusat Bantuan - ATS RS Azra">
  <div class="flex items-center justify-between mb-5">
    <div><h1 class="text-xl font-semibold text-gray-900">FAQ Pusat Bantuan</h1><p class="text-xs text-gray-500 mt-0.5">Pertanyaan yang tampil di halaman Pusat Bantuan.</p></div>
    <div class="flex gap-2"><a href="{{ route('faq-category.index') }}" class="px-3.5 py-2 text-sm border border-gray-200 rounded-lg bg-white hover:bg-gray-50">Kategori FAQ</a><a href="{{ route('faq.create') }}" class="px-3.5 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark">Tambah FAQ</a></div>
  </div>
  @if (session('status'))
    <div class="mb-4 px-4 py-2.5 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="mb-4 px-4 py-2.5 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">Periksa kembali input Anda.</div>
  @endif
  <form method="GET" class="mb-3 flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Cari pertanyaan..." class="w-full max-w-xs px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus-ring">
    <select name="kategori" class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus-ring"><option value="">Semua kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected((string)request('kategori')===(string)$c->id)>{{ $c->nama }}</option>@endforeach</select>
    <button class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white hover:bg-gray-50">Filter</button>
  </form>
  <div class="bg-white border border-gray-200 rounded-xl overflow-hidden"><table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider"><tr><th class="px-4 py-3 text-left">Pertanyaan</th><th class="px-4 py-3 text-left">Kategori</th><th class="px-4 py-3 text-left">Populer</th><th class="px-4 py-3 text-left">Aktif</th><th class="px-4 py-3"></th></tr></thead>
  <tbody class="divide-y divide-gray-100">@forelse($faqs as $f)<tr><td class="px-4 py-3"><div class="font-medium text-gray-900">{{ $f->pertanyaan }}</div><div class="text-xs text-gray-400 line-clamp-1">{{ IlluminateSupportStr::limit(strip_tags($f->jawaban), 90) }}</div></td><td class="px-4 py-3 text-gray-600">{{ $f->category?->nama ?? '-' }}</td><td class="px-4 py-3 text-gray-600">{{ $f->is_popular ? 'Ya' : 'Tidak' }}</td><td class="px-4 py-3">{!! $f->is_active ? '<span class="text-green-700">Ya</span>' : '<span class="text-gray-400">Tidak</span>' !!}</td><td class="px-4 py-3 text-right whitespace-nowrap"><a href="{{ route('faq.edit',$f) }}" class="text-primary hover:underline mr-3">Edit</a><form method="POST" action="{{ route('faq.destroy',$f) }}" class="inline" onsubmit="return confirm('Hapus FAQ ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form></td></tr>@empty<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada FAQ. <a href="{{ route('faq-category.create') }}" class="text-primary underline">Buat kategori dulu</a> jika belum ada.</td></tr>@endforelse</tbody></table></div>
  <div class="mt-3">{{ $faqs->links() }}</div>
</x-layouts.app>