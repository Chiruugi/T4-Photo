<x-publik-layout :title="$profil->user->nama">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Breadcrumb --}}
        <nav class="text-sm text-gray-400 mb-6">
            <a href="{{ route('katalog.index') }}" class="hover:text-amber-800">Katalog</a>
            <span class="mx-2">/</span>
            <span class="text-gray-700">{{ $profil->user->nama }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- =========== KOLOM KIRI: Profil =========== --}}
            <div class="lg:col-span-1 space-y-6">

                {{-- Kartu Profil --}}
                <div class="bg-white border border-[#F5EFE6] rounded-2xl overflow-hidden shadow-sm">
                    {{-- Foto Profil --}}
                    <div class="aspect-square bg-[#F5EFE6]">
                        @if($profil->path_foto_profil)
                            <img src="{{ Storage::url($profil->path_foto_profil) }}"
                                 alt="Foto {{ $profil->user->nama }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-7xl text-amber-200">
                                📷
                            </div>
                        @endif
                    </div>

                    <div class="p-5">
                        <h1 class="text-xl font-bold text-gray-900">{{ $profil->user->nama }}</h1>

                        <span class="inline-block mt-1 bg-amber-50 text-amber-800 text-xs font-semibold px-3 py-1 rounded-full">
                            {{ $profil->jenis_layanan }}
                        </span>

                        @if($profil->lokasi_domisili)
                            <p class="mt-3 text-sm text-gray-500 flex items-center gap-1.5">
                                <span>📍</span> {{ $profil->lokasi_domisili }}
                            </p>
                        @endif

                        @if($profil->gaya_foto)
                            <p class="mt-2 text-sm text-gray-500">
                                <span class="font-medium text-gray-700">Gaya Foto:</span> {{ $profil->gaya_foto }}
                            </p>
                        @endif

                        @if($profil->deskripsi_bio)
                            <p class="mt-4 text-sm text-gray-600 leading-relaxed">{{ $profil->deskripsi_bio }}</p>
                        @endif
                    </div>
                </div>

            </div>

            {{-- =========== KOLOM KANAN: Portofolio & Paket =========== --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Galeri Portofolio --}}
                @if($profil->path_portofolio && count($profil->path_portofolio) > 0)
                    <section>
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Portofolio</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach($profil->path_portofolio as $foto)
                                <div class="aspect-square rounded-xl overflow-hidden bg-[#F5EFE6]">
                                    <img src="{{ Storage::url($foto) }}"
                                         alt="Portofolio"
                                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Daftar Paket --}}
                <section>
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Paket Layanan</h2>

                    @if($profil->paketLayanan->isEmpty())
                        <p class="text-sm text-gray-400">Belum ada paket aktif saat ini.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($profil->paketLayanan as $paket)
                                <div class="bg-white border border-[#F5EFE6] rounded-2xl p-5 shadow-sm hover:border-amber-200 transition-colors">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">

                                        {{-- Info Paket --}}
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">{{ $paket->nama_paket }}</h3>
                                            <p class="mt-1 text-sm text-gray-500 leading-relaxed">{{ $paket->deskripsi }}</p>

                                            <div class="mt-3 flex flex-wrap gap-3 text-xs text-gray-500">
                                                <span class="flex items-center gap-1">
                                                    ⏱ {{ $paket->durasi_jam }} jam sesi
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    🖼 {{ $paket->jumlah_foto_edit }} foto edit
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Harga & Aksi --}}
                                        <div class="sm:text-right shrink-0">
                                            <p class="text-xl font-bold text-amber-800">
                                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                            </p>
                                            <p class="text-xs text-gray-400 mt-0.5">
                                                DP {{ $paket->persentase_dp }}%
                                                (Rp {{ number_format($paket->nominal_dp, 0, ',', '.') }})
                                            </p>

                                            @auth
                                                @if(auth()->user()->role === 'pelanggan')
                                                    <a href="{{ route('pelanggan.pemesanan.create', $paket->id) }}"
                                                       class="mt-3 inline-block bg-amber-800 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                                                        Pesan Sekarang
                                                    </a>
                                                @endif
                                            @else
                                                <button type="button"
                                                        onclick="bukaModalAuth()"
                                                        class="mt-3 inline-block bg-amber-800 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                                                    Pesan Sekarang
                                                </button>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>

            </div>
        </div>

    </div>

    @guest
        <div id="modal-auth"
             class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4"
             onclick="if (event.target === this) tutupModalAuth()">
            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-lg max-w-sm w-full p-6 space-y-4">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Masuk atau Daftar</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Silakan masuk atau buat akun pelanggan untuk melanjutkan reservasi.
                        </p>
                    </div>
                    <button type="button" onclick="tutupModalAuth()"
                            class="text-gray-400 hover:text-gray-600 text-lg leading-none">
                        &times;
                    </button>
                </div>

                <div class="flex flex-col gap-2.5 pt-2">
                    <a href="{{ route('login') }}"
                       class="w-full text-center bg-amber-800 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-amber-900 transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="w-full text-center border border-amber-800 text-amber-800 text-sm font-medium py-2.5 rounded-lg hover:bg-[#FAF8F5] transition-colors">
                        Daftar Akun Pelanggan
                    </a>
                </div>
            </div>
        </div>

        <script>
            function bukaModalAuth() {
                document.getElementById('modal-auth').classList.remove('hidden');
            }
            function tutupModalAuth() {
                document.getElementById('modal-auth').classList.add('hidden');
            }
        </script>
    @endguest

</x-publik-layout>
