<x-layouts.app title="Edit Highlight - ATS RS Azra">
  <div class="mb-4"><a href="{{ route('landing-highlight.index') }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-primary mb-1.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>Kembali</a><h1 class="text-xl font-semibold text-gray-900">Edit Highlight "Mengapa Azra"</h1></div>
  <div class="bg-white border border-gray-200 rounded-xl"><form method="POST" action="{{ route('landing-highlight.update', $highlight) }}" enctype="multipart/form-data">@csrf @method('PUT')
    <div class="p-4 space-y-4">
      <div><label class="block text-xs font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label><input name="judul" value="{{ old('judul', $highlight->judul ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring">@error('judul')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
      <div><label class="block text-xs font-medium text-gray-700 mb-1">Konten <span class="text-red-500">*</span></label><textarea name="konten" rows="4" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring">{{ old('konten', $highlight->konten ?? '') }}</textarea>@error('konten')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
      <div><label class="block text-xs font-medium text-gray-700 mb-1">Urutan</label><input type="number" min="0" name="urutan" value="{{ old('urutan', $highlight->urutan ?? 0) }}" class="w-full max-w-xs px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring"></div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach([1,2,3] as $i)
        <div><label class="block text-xs font-medium text-gray-700 mb-1">Gambar {{ $i }}</label>
          @if($highlight->{"gambar_{$i}_path"})<div class="mb-2"><img src="{{ asset('storage/'.$highlight->{"gambar_{$i}_path"}) }}" class="h-24 w-full rounded object-cover border border-gray-200 mb-1"><label class="text-xs text-gray-600 inline-flex items-center gap-1"><input type="checkbox" name="hapus_gambar_{{ $i }}" value="1"> Hapus</label></div>@endif
          <input type="file" name="gambar_{{ $i }}" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-gray-600 file:mr-2 file:rounded file:border-0 file:bg-gray-100 file:px-2 file:py-1">
        </div>
        @endforeach
      </div>
      <label class="inline-flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $highlight->is_active ?? true))> Aktif</label>
    </div>
    <div class="flex items-center gap-2 px-4 py-3 border-t border-gray-200 bg-gray-50 rounded-b-xl"><button class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark">Simpan</button><a href="{{ route('landing-highlight.index') }}" class="px-4 py-2 text-sm text-gray-600 border border-gray-300 rounded-lg bg-white">Batal</a></div>
  </form></div></x-layouts.app>