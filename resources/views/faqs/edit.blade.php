<x-layouts.app title="Edit FAQ - ATS RS Azra">
  <div class="mb-4"><a href="{{ route('faq.index') }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-primary mb-1.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>Kembali</a><h1 class="text-xl font-semibold text-gray-900">Edit FAQ</h1></div>
  <div class="bg-white border border-gray-200 rounded-xl"><form method="POST" action="{{ route('faq.update', $faq) }}">@csrf @method('PUT')
    <div class="p-4 space-y-4">
      <div><label class="block text-xs font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
        <select name="faq_category_id" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring">@foreach($categories as $c)<option value="{{ $c->id }}" @selected((string)old('faq_category_id', $faq->faq_category_id ?? '')===(string)$c->id)>{{ $c->nama }}</option>@endforeach</select>
        @error('faq_category_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        @if($categories->isEmpty())<p class="mt-1 text-xs text-amber-700">Belum ada kategori. <a href="{{ route('faq-category.create') }}" class="underline">Buat kategori</a> dulu.</p>@endif
      </div>
      <div><label class="block text-xs font-medium text-gray-700 mb-1">Pertanyaan <span class="text-red-500">*</span></label><input name="pertanyaan" value="{{ old('pertanyaan', $faq->pertanyaan ?? '') }}" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring">@error('pertanyaan')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
      <div><label class="block text-xs font-medium text-gray-700 mb-1">Jawaban <span class="text-red-500">*</span></label><textarea name="jawaban" rows="5" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring">{{ old('jawaban', $faq->jawaban ?? '') }}</textarea>@error('jawaban')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div><label class="block text-xs font-medium text-gray-700 mb-1">Urutan</label><input type="number" min="0" name="urutan" value="{{ old('urutan', $faq->urutan ?? 0) }}" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus-ring"></div>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700 mt-6"><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $faq->is_popular ?? false))> Tampil di "Paling sering ditanyakan"</label>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700 mt-6"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active ?? true))> Aktif</label>
      </div>
    </div>
    <div class="flex items-center gap-2 px-4 py-3 border-t border-gray-200 bg-gray-50 rounded-b-xl"><button class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark">Simpan</button><a href="{{ route('faq.index') }}" class="px-4 py-2 text-sm text-gray-600 border border-gray-300 rounded-lg bg-white">Batal</a></div>
  </form></div></x-layouts.app>