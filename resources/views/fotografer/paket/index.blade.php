<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Paket Layanan</h2>
            <a href="{{ route('fotografer.paket.create') }}"
               class="text-sm bg-amber-800 text-white px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                + Tambah Paket
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($pakets->isEmpty())
                <div class="text-center py-20 bg-white border border-[#F5EFE6] rounded-2xl">
                    <p class="text-4xl mb-3">📦</p>
                    <p class="text-gray-500 text-sm">Belum ada paket layanan.</p>
                    <a href="{{ route('fotografer.paket.create') }}"
                       class="mt-4 inline-block text-amber-800 underline text-sm">Buat paket pertama</a>
                </div>
            @else
                <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#FAF8F5] border-b border-[#F5EFE6]">
                            <tr>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Nama Paket</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Harga</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">DP</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Durasi</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Pesanan</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5EFE6]">
                            @foreach($pakets as $paket)
                                <tr class="hover:bg-[#FAF8F5] transition-colors">
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-gray-800">{{ $paket->nama_paket }}</p>
                                        <p class="text-xs text-gray-400 mt-0.5">{{ $paket->jumlah_foto_edit }} foto edit</p>
                                    </td>
                                    <td class="px-5 py-4 text-gray-800 font-medium">
                                        Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 text-gray-600">{{ $paket->persentase_dp }}%</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $paket->durasi_jam }} jam</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $paket->pemesanan_count }}</td>
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium
                                            {{ $paket->status_paket === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-500' }}">
                                            {{ ucfirst($paket->status_paket) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('fotografer.paket.edit', $paket->id) }}"
                                               class="text-xs text-amber-800 hover:underline">Edit</a>
                                            <form method="POST" action="{{ route('fotografer.paket.destroy', $paket->id) }}"
                                                  onsubmit="return confirm('Hapus paket ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-red-600 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
