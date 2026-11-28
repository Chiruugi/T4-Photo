<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard Pelanggan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach([
                    ['label' => 'Menunggu',  'value' => $stats['menunggu'], 'color' => 'bg-yellow-50 border-yellow-200 text-yellow-800'],
                    ['label' => 'Aktif',     'value' => $stats['aktif'],    'color' => 'bg-blue-50 border-blue-200 text-blue-800'],
                    ['label' => 'Selesai',   'value' => $stats['selesai'],  'color' => 'bg-green-50 border-green-200 text-green-800'],
                    ['label' => 'Ditolak',   'value' => $stats['ditolak'],  'color' => 'bg-red-50 border-red-200 text-red-800'],
                ] as $stat)
                    <div class="border rounded-xl p-5 {{ $stat['color'] }}">
                        <p class="text-2xl font-bold">{{ $stat['value'] }}</p>
                        <p class="text-sm mt-1">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Riwayat Pemesanan</h3>
                <a href="{{ route('katalog.index') }}"
                   class="text-sm bg-amber-800 text-white px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                    Lihat Katalog / Pesan Lagi
                </a>
            </div>

            @if($riwayat->isEmpty())
                <div class="text-center py-16 bg-white border border-[#F5EFE6] rounded-2xl">
                    <p class="text-4xl mb-3">📷</p>
                    <p class="text-gray-500 text-sm">Belum ada riwayat pemesanan.</p>
                    <a href="{{ route('katalog.index') }}" class="mt-3 inline-block text-amber-800 underline text-sm">
                        Jelajahi katalog fotografer
                    </a>
                </div>
            @else
                <div class="bg-white border border-[#F5EFE6] rounded-2xl overflow-hidden shadow-sm">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#FAF8F5] border-b border-[#F5EFE6]">
                            <tr>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">No. Invoice</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Fotografer</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Paket</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Tanggal</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5EFE6]">
                            @foreach($riwayat as $p)
                                <tr class="hover:bg-[#FAF8F5] transition-colors">
                                    <td class="px-5 py-4 font-mono text-xs text-gray-600">{{ $p->nomor_invoice }}</td>
                                    <td class="px-5 py-4 text-gray-800">{{ $p->fotografer->nama }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $p->paketLayanan->nama_paket }}</td>
                                    <td class="px-5 py-4 text-gray-500">
                                        {{ $p->tanggal_pelaksanaan->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-4">
                                        @php
                                            $badgeMap = [
                                                'menunggu' => 'bg-yellow-100 text-yellow-800',
                                                'aktif'    => 'bg-blue-100 text-blue-800',
                                                'selesai'  => 'bg-green-100 text-green-800',
                                                'ditolak'  => 'bg-red-100 text-red-800',
                                            ];
                                        @endphp
                                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badgeMap[$p->status_booking] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ ucfirst($p->status_booking) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('pelanggan.pemesanan.show', $p->id) }}"
                                           class="text-amber-800 hover:underline text-xs font-medium">
                                            Detail →
                                        </a>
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
