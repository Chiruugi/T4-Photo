<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('katalog.show', $paket->profilFotografer->id) }}" class="hover:text-amber-800">
                {{ $paket->profilFotografer->user->nama }}
            </a>
            <span>/</span>
            <span class="text-gray-800 font-semibold">Form Pemesanan</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden mb-6">
                <div class="bg-[#FAF8F5] px-5 py-4 border-b border-[#F5EFE6]">
                    <h3 class="font-semibold text-gray-900">{{ $paket->nama_paket }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $paket->profilFotografer->user->nama }} · {{ $paket->profilFotografer->jenis_layanan }}</p>
                </div>
                <div class="px-5 py-4 grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <p class="text-xs text-gray-400">Harga</p>
                        <p class="font-bold text-amber-800 text-lg">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">DP ({{ $paket->persentase_dp }}%)</p>
                        <p class="font-semibold text-gray-800">Rp {{ number_format($paket->nominal_dp, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Durasi Sesi</p>
                        <p class="text-gray-700">{{ $paket->durasi_jam }} jam</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Jumlah Foto Edit</p>
                        <p class="text-gray-700">{{ $paket->jumlah_foto_edit }} foto</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('pelanggan.pemesanan.store') }}"
                  class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm p-6 space-y-5">
                @csrf
                <input type="hidden" name="paket_id" value="{{ $paket->id }}">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelaksanaan</label>
                    <input type="datetime-local" name="tanggal_pelaksanaan"
                           value="{{ old('tanggal_pelaksanaan') }}"
                           min="{{ now()->addDay()->format('Y-m-d\TH:i') }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('tanggal_pelaksanaan') border-red-400 @enderror">
                    @error('tanggal_pelaksanaan')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Rencana</label>
                    <input type="text" name="lokasi_rencana"
                           value="{{ old('lokasi_rencana') }}"
                           placeholder="Contoh: Taman Suropati, Jakarta Pusat"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('lokasi_rencana') border-red-400 @enderror">
                    @error('lokasi_rencana')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                    <p class="text-xs text-gray-400 mb-1">Sertakan jenis acara, jumlah orang/objek, dan konsep foto yang diinginkan.</p>
                    <textarea name="catatan" rows="4"
                              placeholder="Contoh: Wisuda Universitas Indonesia, 2 orang, konsep natural outdoor..."
                              class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('catatan') border-red-400 @enderror">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="submit"
                            class="flex-1 bg-amber-800 text-white font-medium py-2.5 rounded-lg hover:bg-amber-900 transition-colors text-sm">
                        Kirim Pesanan
                    </button>
                    <a href="{{ route('katalog.show', $paket->profilFotografer->id) }}"
                       class="px-4 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
