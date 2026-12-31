<x-layouts.app title="Edit Program - ATS RS Azra">
  <div class="mb-4">
    <a href="{{ route('program-admin.index') }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-primary mb-1.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>Kembali</a>
    <h1 class="text-xl font-semibold text-gray-900">Edit Program / Aktivitas</h1>
  </div>
  <div class="bg-white border border-gray-200 rounded-xl">
    <form method="POST" action="{{ route('program-admin.update', $program) }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="p-4 space-y-4">
        <div><label class="block text-xs font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
          <input name="judul" value="{{ old('judul', $program->judul ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring">@error('judul')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div><label class="block text-xs font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
            <select name="kategori" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring">@foreach($categories as $cat)<option value="{{ $cat->value }}" @selected(old('kategori', isset($program)?($program->kategori?->value ?? $program->kategori):'program')===$cat->value)>{{ $cat->label() }}</option>@endforeach</select></div>
          <div><label class="block text-xs font-medium text-gray-700 mb-1">Urutan</label>
            <input type="number" min="0" name="urutan" value="{{ old('urutan', $program->urutan ?? 0) }}" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring"></div>
        </div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1">Slug (opsional)</label>
          <input name="slug" value="{{ old('slug', $program->slug ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring" placeholder="otomatis dari judul jika kosong">@error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1">Ringkasan</label>
          <textarea name="ringkasan" rows="2" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring">{{ old('ringkasan', $program->ringkasan ?? '') }}</textarea></div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1">Konten</label>
          <textarea name="konten" rows="5" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring">{{ old('konten', $program->konten ?? '') }}</textarea></div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div><label class="block text-xs font-medium text-gray-700 mb-1">Link URL (opsional)</label><input name="link_url" value="{{ old('link_url', $program->link_url ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring"></div>
          <div><label class="block text-xs font-medium text-gray-700 mb-1">Alt text gambar</label><input name="alt_text" value="{{ old('alt_text', $program->alt_text ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring"></div>
        </div>
        <div><label class="block text-xs font-medium text-gray-700 mb-1">Gambar</label>
          @if($program->gambar_path)<div class="mb-2 flex items-center gap-2"><img src="{{ asset('storage/'.$program->gambar_path) }}" class="h-16 w-24 rounded object-cover border border-gray-200"><label class="text-xs text-gray-600 inline-flex items-center gap-1"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar</label></div>@endif
          <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,.svg" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded file:border-0 file:bg-gray-100 file:px-3 file:py-1.5 file:text-xs">@error('gambar')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active ?? true))> Aktif</label>
      </div>
      <div class="flex items-center gap-2 px-4 py-3 border-t border-gray-200 bg-gray-50 rounded-b-xl">
        <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark">Simpan</button>
        <a href="{{ route('program-admin.index') }}" class="px-4 py-2 text-sm text-gray-600 border border-gray-300 rounded-lg bg-white">Batal</a>
      </div>
    </form>
  </div>
</x-layouts.app>