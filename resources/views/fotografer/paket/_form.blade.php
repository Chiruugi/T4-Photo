@props(['paket' => null, 'route' => route('fotografer.paket.store'), 'method' => 'POST'])

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('fotografer.paket.index') }}" class="hover:text-amber-800">Paket Layanan</a>
            <span>/</span>
            <span class="text-gray-800 font-semibold">{{ $paket ? 'Edit Paket' : 'Tambah Paket' }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <form method="POST" action="{{ $route }}"
                  class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm p-6 space-y-5">
                @csrf
                @if($method === 'PUT') @method('PUT') @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Paket</label>
                    <input type="text" name="nama_paket"
                           value="{{ old('nama_paket', $paket?->nama_paket) }}"
                           placeholder="Contoh: Paket Wisuda Premium"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('nama_paket') border-red-400 @enderror">
                    @error('nama_paket')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" min="1000"
                               value="{{ old('harga', $paket ? (int)$paket->harga : '') }}"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('harga') border-red-400 @enderror">
                        @error('harga')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Persentase DP (%)</label>
                        <input type="number" name="persentase_dp" min="1" max="100"
                               value="{{ old('persentase_dp', $paket?->persentase_dp) }}"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('persentase_dp') border-red-400 @enderror">
                        @error('persentase_dp')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Durasi Sesi (jam)</label>
                        <input type="number" name="durasi_jam" min="1"
                               value="{{ old('durasi_jam', $paket?->durasi_jam) }}"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('durasi_jam') border-red-400 @enderror">
                        @error('durasi_jam')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Foto Edit</label>
                        <input type="number" name="jumlah_foto_edit" min="1"
                               value="{{ old('jumlah_foto_edit', $paket?->jumlah_foto_edit) }}"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('jumlah_foto_edit') border-red-400 @enderror">
                        @error('jumlah_foto_edit')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              placeholder="Jelaskan detail layanan yang termasuk dalam paket ini..."
                              class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi', $paket?->deskripsi) }}</textarea>
                    @error('deskripsi')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Paket</label>
                    <div class="flex gap-4">
                        @foreach(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $val => $label)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="status_paket" value="{{ $val }}"
                                       {{ old('status_paket', $paket?->status_paket ?? 'aktif') === $val ? 'checked' : '' }}
                                       class="accent-amber-800">
                                <span class="text-sm text-gray-700">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('status_paket')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="submit"
                            class="bg-amber-800 text-white text-sm font-medium px-6 py-2.5 rounded-lg hover:bg-amber-900 transition-colors">
                        {{ $paket ? 'Simpan Perubahan' : 'Tambah Paket' }}
                    </button>
                    <a href="{{ route('fotografer.paket.index') }}"
                       class="px-4 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
