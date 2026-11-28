<x-publik-layout title="Katalog Fotografer">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Katalog Fotografer</h1>
            <p class="mt-2 text-gray-500">Temukan fotografer profesional sesuai kebutuhanmu.</p>
        </div>

        {{-- Form Filter --}}
        <form method="GET" action="{{ route('katalog.index') }}"
              class="bg-white border border-[#F5EFE6] rounded-xl p-5 mb-8 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Cari Nama --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Nama Fotografer</label>
                    <input type="text" name="nama" value="{{ request('nama') }}"
                           placeholder="Cari nama..."
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>

                {{-- Jenis Layanan --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Jenis Layanan</label>
                    <select name="jenis_layanan"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                        <option value="">Semua Layanan</option>
                        @foreach($jenisLayananList as $jenis)
                            <option value="{{ $jenis }}" {{ request('jenis_layanan') == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Harga Min --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Harga Mulai (Rp)</label>
                    <input type="number" name="harga_min" value="{{ request('harga_min') }}"
                           placeholder="0" min="0"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>

                {{-- Harga Max --}}
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Harga Sampai (Rp)</label>
                    <input type="number" name="harga_max" value="{{ request('harga_max') }}"
                           placeholder="Tidak terbatas" min="0"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>
            </div>

            <div class="flex gap-3 mt-4">
                <button type="submit"
                        class="bg-amber-800 text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                    Terapkan Filter
                </button>
                @if(request()->hasAny(['nama', 'jenis_layanan', 'harga_min', 'harga_max']))
                    <a href="{{ route('katalog.index') }}"
                       class="text-sm font-medium text-gray-500 px-5 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Hasil --}}
        @if($fotografers->isEmpty())
            <div class="text-center py-24">
                <div class="text-5xl mb-4">📷</div>
                <p class="text-gray-500">Tidak ada fotografer yang ditemukan.</p>
                <a href="{{ route('katalog.index') }}" class="mt-4 inline-block text-amber-800 underline text-sm">
                    Tampilkan semua fotografer
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($fotografers as $profil)
                    @php
                        $hargaMin = $profil->paketLayanan->min('harga');
                        $hargaMax = $profil->paketLayanan->max('harga');
                    @endphp
                    <a href="{{ route('katalog.show', $profil->id) }}"
                       class="group bg-white border border-[#F5EFE6] rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">

                        {{-- Foto Profil --}}
                        <div class="aspect-[4/3] bg-[#F5EFE6] overflow-hidden">
                            @if($profil->path_foto_profil)
                                <img src="{{ Storage::url($profil->path_foto_profil) }}"
                                     alt="Foto {{ $profil->user->nama }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-5xl text-amber-200">
                                    📷
                                </div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="p-4">
                            <h2 class="font-semibold text-gray-900 truncate group-hover:text-amber-800 transition-colors">
                                {{ $profil->user->nama }}
                            </h2>
                            <p class="text-xs text-amber-700 font-medium mt-0.5">
                                {{ $profil->jenis_layanan }}
                            </p>
                            @if($profil->lokasi_domisili)
                                <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                                    <span>📍</span> {{ $profil->lokasi_domisili }}
                                </p>
                            @endif

                            {{-- Rentang Harga --}}
                            <div class="mt-3 pt-3 border-t border-[#F5EFE6]">
                                <p class="text-xs text-gray-400">Mulai dari</p>
                                <p class="text-sm font-bold text-amber-800">
                                    Rp {{ number_format($hargaMin, 0, ',', '.') }}
                                    @if($hargaMax != $hargaMin)
                                        – Rp {{ number_format($hargaMax, 0, ',', '.') }}
                                    @endif
                                </p>
                            </div>

                            {{-- Jumlah Paket --}}
                            <p class="text-xs text-gray-400 mt-2">
                                {{ $profil->paketLayanan->count() }} paket tersedia
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $fotografers->links() }}
            </div>
        @endif
    </div>

</x-publik-layout>
