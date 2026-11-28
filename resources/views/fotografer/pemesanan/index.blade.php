<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('fotografer.pemesanan.index') }}" class="hover:text-amber-800">Pesanan</a>
            <span>/</span>
            <span class="text-gray-800 font-semibold">Daftar Pesanan</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" action="{{ route('fotografer.pemesanan.index') }}"
                  class="flex flex-wrap gap-3 items-center">
                @foreach(['', 'menunggu', 'aktif', 'selesai', 'ditolak'] as $status)
                    @php
                        $label = match($status) {
                            'menunggu' => 'Menunggu',
                            'aktif'    => 'Aktif',
                            'selesai'  => 'Selesai',
                            'ditolak'  => 'Ditolak',
                            default    => 'Semua',
                        };
                        $active = request('status_booking', '') === $status;
                    @endphp
                    <a href="{{ route('fotografer.pemesanan.index', $status ? ['status_booking' => $status] : []) }}"
                       class="px-4 py-1.5 rounded-full text-sm font-medium border transition-colors
                              {{ $active ? 'bg-amber-800 text-white border-amber-800' : 'border-gray-200 text-gray-600 hover:border-amber-300' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </form>

            @if($pemesanans->isEmpty())
                <div class="text-center py-20 bg-white border border-[#F5EFE6] rounded-2xl">
                    <p class="text-4xl mb-3">📋</p>
                    <p class="text-sm text-gray-400">Tidak ada pesanan ditemukan.</p>
                </div>
            @else
                <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#FAF8F5] border-b border-[#F5EFE6]">
                            <tr>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Invoice</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Pelanggan</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Paket</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Tanggal Sesi</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5EFE6]">
                            @foreach($pemesanans as $p)
                                <tr class="hover:bg-[#FAF8F5] transition-colors">
                                    <td class="px-5 py-4 font-mono text-xs text-gray-500">{{ $p->nomor_invoice }}</td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-gray-800">{{ $p->pelanggan->nama }}</p>
                                        <p class="text-xs text-gray-400">{{ $p->tanggal_pemesanan->format('d M Y') }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-gray-600">{{ $p->paketLayanan->nama_paket }}</td>
                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $p->tanggal_pelaksanaan->format('d M Y, H:i') }}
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
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $badgeMap[$p->status_booking] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ ucfirst($p->status_booking) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('fotografer.pemesanan.show', $p->id) }}"
                                           class="text-xs text-amber-800 hover:underline font-medium">
                                            Detail →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div>{{ $pemesanans->links() }}</div>
            @endif

        </div>
    </div>
</x-app-layout>
