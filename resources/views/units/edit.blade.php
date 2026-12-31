<x-layouts.app title="Edit Unit - ATS RS Azra">

    <div class="mb-4">
        <a href="{{ route('unit.index') }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-primary transition-colors ease-out duration-150 mb-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Data Unit
        </a>
        <h1 class="text-xl font-semibold text-gray-900">Edit Unit</h1>
        <p class="text-xs text-gray-500 mt-0.5">{{ $unit->nama }}</p>
    </div>

    <div class="bg-white/80 border border-gray-200 rounded-md">
        <form method="POST" action="{{ route('unit.update', $unit) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="px-4 pt-4 pb-5">
                <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-3">Informasi Unit</p>
                <div class="space-y-3">
                    <div>
                        <label for="nama" class="block text-xs font-medium text-gray-700 mb-1">Nama Unit <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $unit->nama) }}"
                            class="w-full px-2.5 py-1.5 text-xs border rounded bg-white focus-ring @error('nama') border-red-400 @else border-gray-200 @enderror"
                        >
                        @error('nama')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-xs font-medium text-gray-700 mb-1">Deskripsi (publik)</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"
                            class="w-full px-2.5 py-1.5 text-xs border rounded bg-white focus-ring @error('deskripsi') border-red-400 @else border-gray-200 @enderror">{{ old('deskripsi', $unit->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="urutan" class="block text-xs font-medium text-gray-700 mb-1">Urutan tampil</label>
                            <input type="number" id="urutan" name="urutan" min="0" value="{{ old('urutan', $unit->urutan ?? 0) }}"
                                class="w-full px-2.5 py-1.5 text-xs border rounded bg-white focus-ring @error('urutan') border-red-400 @else border-gray-200 @enderror">
                            @error('urutan')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="logo" class="block text-xs font-medium text-gray-700 mb-1">Logo unit (opsional)</label>
                            @if($unit->logo_path)
                                <div class="mb-2 flex items-center gap-2">
                                    <img src="{{ asset('storage/'.$unit->logo_path) }}" alt="Logo {{ $unit->nama }}" class="h-10 w-10 rounded border border-gray-200 object-contain bg-white p-1">
                                    <label class="inline-flex items-center gap-1.5 text-[11px] text-gray-600">
                                        <input type="checkbox" name="hapus_logo" value="1" class="rounded border-gray-300 text-primary focus:ring-primary/30">
                                        Hapus logo
                                    </label>
                                </div>
                            @endif
                            <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp,.svg"
                                class="block w-full text-xs text-gray-600 file:mr-3 file:rounded file:border-0 file:bg-gray-100 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-200">
                            <p class="mt-1 text-[11px] text-gray-400">JPG/PNG/WEBP/SVG, maks. 2 MB.</p>
                            @error('logo')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 px-4 py-3 border-t border-gray-200 bg-gray-200/90 rounded-b-md">
                <button
                    type="submit"
                    class="px-4 py-1.5 bg-primary text-white text-xs font-medium rounded hover:bg-primary-dark transition-colors ease-out duration-150 cursor-pointer"
                >
                    Perbarui Unit
                </button>
                <a href="{{ route('unit.index') }}" class="px-4 py-1.5 text-xs text-gray-500 border border-gray-300 rounded bg-white hover:bg-gray-50 transition-colors ease-out duration-150">
                    Batal
                </a>
            </div>
        </form>
    </div>

</x-layouts.app>
