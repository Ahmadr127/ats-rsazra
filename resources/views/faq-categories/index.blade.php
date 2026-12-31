<x-layouts.app title="Kategori FAQ - ATS RS Azra">
  <div class="flex items-center justify-between mb-5">
    <div><h1 class="text-xl font-semibold text-gray-900">Kategori FAQ</h1><p class="text-xs text-gray-500 mt-0.5">Kategori untuk Pusat Bantuan.</p></div>
    <div class="flex gap-2"><a href="{{ route('faq.index') }}" class="px-3.5 py-2 text-sm border border-gray-200 rounded-lg bg-white hover:bg-gray-50">Kembali ke FAQ</a><a href="{{ route('faq-category.create') }}" class="px-3.5 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark">Tambah</a></div>
  </div>
  @if (session('status'))
    <div class="mb-4 px-4 py-2.5 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="mb-4 px-4 py-2.5 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">Periksa kembali input Anda.</div>
  @endif
  <div class="bg-white border border-gray-200 rounded-xl overflow-hidden"><table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider"><tr><th class="px-4 py-3 text-left">Nama</th><th class="px-4 py-3 text-left">Jumlah FAQ</th><th class="px-4 py-3 text-left">Urutan</th><th class="px-4 py-3 text-left">Aktif</th><th class="px-4 py-3"></th></tr></thead>
  <tbody class="divide-y divide-gray-100">@forelse($categories as $c)<tr><td class="px-4 py-3 font-medium text-gray-900">{{ $c->nama }}</td><td class="px-4 py-3 text-gray-600">{{ $c->faqs_count }}</td><td class="px-4 py-3 text-gray-600">{{ $c->urutan }}</td><td class="px-4 py-3">{!! $c->is_active ? '<span class="text-green-700">Ya</span>' : '<span class="text-gray-400">Tidak</span>' !!}</td><td class="px-4 py-3 text-right whitespace-nowrap"><a href="{{ route('faq-category.edit',$c) }}" class="text-primary hover:underline mr-3">Edit</a><form method="POST" action="{{ route('faq-category.destroy',$c) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form></td></tr>@empty<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada kategori.</td></tr>@endforelse</tbody></table></div>
  <div class="mt-3">{{ $categories->links() }}</div>
</x-layouts.app>