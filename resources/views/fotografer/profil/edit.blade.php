<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Profil</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('fotografer.profil.update') }}" enctype="multipart/form-data"
                  class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm p-6 space-y-5">
                @csrf
                @method('PUT')

                <h3 class="font-semibold text-gray-800 border-b border-[#F5EFE6] pb-3">Informasi Akun</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', auth()->user()->nama) }}"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('nama') border-red-400 @enderror">
                        @error('nama')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                        <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', auth()->user()->no_whatsapp) }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('no_whatsapp') border-red-400 @enderror">
                        @error('no_whatsapp')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <h3 class="font-semibold text-gray-800 border-b border-[#F5EFE6] pb-3 pt-2">Profil Fotografer</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Layanan</label>
                        <input type="text" name="jenis_layanan" value="{{ old('jenis_layanan', $profil->jenis_layanan) }}"
                               placeholder="Contoh: Wisuda, Pernikahan, Komersial"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('jenis_layanan') border-red-400 @enderror">
                        @error('jenis_layanan')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Domisili</label>
                        <input type="text" name="lokasi_domisili" value="{{ old('lokasi_domisili', $profil->lokasi_domisili) }}"
                               placeholder="Contoh: Jakarta Selatan"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gaya Foto</label>
                        <input type="text" name="gaya_foto" value="{{ old('gaya_foto', $profil->gaya_foto) }}"
                               placeholder="Contoh: Natural, Cinematic, Dark Moody"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bio / Deskripsi</label>
                        <textarea name="deskripsi_bio" rows="4"
                                  placeholder="Ceritakan tentang dirimu, pengalaman, dan keahlianmu..."
                                  class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">{{ old('deskripsi_bio', $profil->deskripsi_bio) }}</textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
                    @if($profil->path_foto_profil)
                        <div class="mb-3">
                            <img src="{{ Storage::url($profil->path_foto_profil) }}" alt="Foto Profil"
                                 class="w-24 h-24 rounded-xl object-cover border border-[#F5EFE6]">
                        </div>
                    @endif
                    <input type="file" name="foto_profil" accept=".jpg,.jpeg,.png,.webp"
                           class="text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-amber-50 file:text-amber-800 hover:file:bg-amber-100 @error('foto_profil') border border-red-400 rounded-lg @enderror">
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, atau WebP. Maks 3MB.</p>
                    @error('foto_profil')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="bg-amber-800 text-white font-medium text-sm px-6 py-2.5 rounded-lg hover:bg-amber-900 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                    <h3 class="font-semibold text-gray-800 text-sm">Galeri Portofolio</h3>
                </div>
                <div class="p-5 space-y-5">

                    @if($profil->path_portofolio && count($profil->path_portofolio) > 0)
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                            @foreach($profil->path_portofolio as $path)
                                <div class="relative group aspect-square rounded-xl overflow-hidden border border-[#F5EFE6]">
                                    <img src="{{ asset('storage/' . $path) }}" alt="Portofolio"
                                         class="w-full h-full object-cover">
                                    <form action="{{ route('fotografer.profil.portofolio.destroy') }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus foto portofolio ini?')"
                                          class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="path" value="{{ $path }}">
                                        <button type="submit"
                                                class="px-2 py-1 text-xs text-white bg-red-600 rounded hover:bg-red-700">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400">Belum ada foto portofolio.</p>
                    @endif

                    <form method="POST" action="{{ route('fotografer.profil.uploadPortofolio') }}"
                          enctype="multipart/form-data" class="border-t border-[#F5EFE6] pt-5 space-y-3">
                        @csrf
                        <label class="block text-sm font-medium text-gray-700">Tambah Foto Portofolio</label>
                        <input type="file" name="foto_portofolio[]" multiple accept=".jpg,.jpeg,.png,.webp"
                               class="text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-amber-50 file:text-amber-800 hover:file:bg-amber-100 @error('foto_portofolio') border border-red-400 rounded-lg @enderror">
                        <p class="text-xs text-gray-400">JPG, PNG, atau WebP. Maks 5MB per foto. Bisa pilih banyak sekaligus.</p>
                        @error('foto_portofolio')<p class="text-red-600 text-xs">{{ $message }}</p>@enderror
                        @error('foto_portofolio.*')<p class="text-red-600 text-xs">{{ $message }}</p>@enderror
                        <button type="submit"
                                class="bg-amber-800 text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                            Upload Foto
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
