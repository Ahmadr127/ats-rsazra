<x-layouts.app title="Profil Akun - ATS RS Azra">

    <div class="mb-4">
        <h1 class="text-xl font-semibold text-gray-900">Profil Akun</h1>
        <p class="text-xs text-gray-500 mt-0.5">Kelola informasi akun Anda</p>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white/80 border border-gray-200 rounded-md">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="px-4 pt-4 pb-5">
                    <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-3">Informasi Akun</p>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama</label>
                            <input
                                type="text"
                                value="{{ $user->name }}"
                                disabled
                                class="w-full px-2.5 py-1.5 text-xs border border-gray-200 rounded bg-gray-50 text-gray-500 cursor-not-allowed"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Username</label>
                            <input
                                type="text"
                                value="{{ $user->username }}"
                                disabled
                                class="w-full px-2.5 py-1.5 text-xs border border-gray-200 rounded bg-gray-50 text-gray-500 cursor-not-allowed"
                            >
                            <p class="mt-1 text-[11px] text-gray-400">Username hanya dapat diubah oleh Admin melalui menu Akun Pengguna.</p>
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                placeholder="nama@rsazra.co.id"
                                autocomplete="email"
                                class="w-full px-2.5 py-1.5 text-xs border rounded bg-white focus-ring @error('email') border-red-400 @else border-gray-200 @enderror"
                            >
                            @error('email')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-[11px] text-gray-400">Opsional. Email digunakan untuk menerima notifikasi/laporan rekrutmen bila akun Anda memiliki permission terkait.</p>
                        </div>
                    </div>
                </div>

                <div class="px-4 py-3 bg-gray-200/90 border-t border-gray-300/80 flex items-center justify-end gap-2 rounded-b-md">
                    <button
                        type="submit"
                        class="px-3 py-1.5 bg-primary text-white text-xs font-medium rounded hover:bg-primary-dark transition-colors ease-out duration-150"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-layouts.app>
