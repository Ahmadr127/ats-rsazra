<x-layouts.app title="Mengapa Azra - ATS RS Azra">
  <div class="flex items-center justify-between mb-5">
    <div><h1 class="text-xl font-semibold text-gray-900">Mengapa Azra?</h1><p class="text-xs text-gray-500 mt-0.5">Slide highlight yang tampil di landing page.</p></div>
    <a href="{{ route('landing-highlight.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark">Tambah</a>
  </div>
  @if (session('status'))
    <div class="mb-4 px-4 py-2.5 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="mb-4 px-4 py-2.5 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">Periksa kembali input Anda.</div>
  @endif
  <div class="bg-white border border-gray-200 rounded-xl overflow-hidden"><table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider"><tr><th class="px-4 py-3 text-left">Judul</th><th class="px-4 py-3 text-left">Urutan</th><th class="px-4 py-3 text-left">Aktif</th><th class="px-4 py-3"></th></tr></thead>
  <tbody class="divide-y divide-gray-100">@forelse($highlights as $h)<tr><td class="px-4 py-3"><div class="font-medium text-gray-900">{{ $h->judul }}</div><div class="text-xs text-gray-400 line-clamp-1">{{ IlluminateSupportStr::limit($h->konten, 90) }}</div></td><td class="px-4 py-3 text-gray-600">{{ $h->urutan }}</td><td class="px-4 py-3">{!! $h->is_active ? '<span class="text-green-700">Ya</span>' : '<span class="text-gray-400">Tidak</span>' !!}</td><td class="px-4 py-3 text-right whitespace-nowrap"><a href="{{ route('landing-highlight.edit',$h) }}" class="text-primary hover:underline mr-3">Edit</a><form method="POST" action="{{ route('landing-highlight.destroy',$h) }}" class="inline" onsubmit="return confirm('Hapus highlight ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form></td></tr>@empty<tr><td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada highlight.</td></tr>@endforelse</tbody></table></div>
  <div class="mt-3">{{ $highlights->links() }}</div>
</x-layouts.app>