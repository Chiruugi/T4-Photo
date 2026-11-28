<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard Fotografer</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach([
                    ['label' => 'Permintaan Masuk', 'value' => $stats['menunggu'], 'color' => 'bg-yellow-50 border-yellow-200 text-yellow-800'],
                    ['label' => 'Sesi Aktif',        'value' => $stats['aktif'],    'color' => 'bg-blue-50 border-blue-200 text-blue-800'],
                    ['label' => 'Selesai',            'value' => $stats['selesai'],  'color' => 'bg-green-50 border-green-200 text-green-800'],
                ] as $stat)
                    <div class="border rounded-xl p-5 {{ $stat['color'] }}">
                        <p class="text-3xl font-bold">{{ $stat['value'] }}</p>
                        <p class="text-sm mt-1">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                    <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6] flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800 text-sm">Permintaan Menunggu</h3>
                        <a href="{{ route('fotografer.pemesanan.index', ['status_booking' => 'menunggu']) }}"
                           class="text-xs text-amber-800 hover:underline">Lihat semua →</a>
                    </div>
                    @if($pesananMenunggu->isEmpty())
                        <div class="px-5 py-10 text-center text-sm text-gray-400">Tidak ada permintaan baru.</div>
                    @else
                        <div class="divide-y divide-[#F5EFE6]">
                            @foreach($pesananMenunggu as $p)
                                <a href="{{ route('fotografer.pemesanan.show', $p->id) }}"
                                   class="flex items-center justify-between px-5 py-4 hover:bg-[#FAF8F5] transition-colors">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $p->pelanggan->nama }}</p>
                                        <p class="text-xs text-gray-500">{{ $p->paketLayanan->nama_paket }}</p>
                                        <p class="text-xs text-gray-400 mt-0.5">{{ $p->tanggal_pemesanan->format('d M Y') }}</p>
                                    </div>
                                    <span class="text-xs text-amber-800 font-medium">Tinjau →</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                    <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6] flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800 text-sm">Jadwal Pemotretan Terdekat</h3>
                        <a href="{{ route('fotografer.pemesanan.index', ['status_booking' => 'aktif']) }}"
                           class="text-xs text-amber-800 hover:underline">Lihat semua →</a>
                    </div>
                    @if($jadwalTerdekat->isEmpty())
                        <div class="px-5 py-10 text-center text-sm text-gray-400">Tidak ada jadwal aktif.</div>
                    @else
                        <div class="divide-y divide-[#F5EFE6]">
                            @foreach($jadwalTerdekat as $p)
                                <a href="{{ route('fotografer.pemesanan.show', $p->id) }}"
                                   class="flex items-center justify-between px-5 py-4 hover:bg-[#FAF8F5] transition-colors">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $p->pelanggan->nama }}</p>
                                        <p class="text-xs text-gray-500">{{ $p->lokasi_rencana }}</p>
                                        <p class="text-xs text-amber-800 font-medium mt-0.5">
                                            {{ $p->tanggal_pelaksanaan->format('d M Y, H:i') }} WIB
                                        </p>
                                    </div>
                                    <span class="text-xs text-amber-800 font-medium">Detail →</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>

            <div class="flex gap-3">
                <a href="{{ route('fotografer.profil.edit') }}"
                   class="text-sm border border-[#F5EFE6] text-gray-700 px-4 py-2 rounded-lg hover:bg-[#FAF8F5] transition-colors">
                    Edit Profil
                </a>
                <a href="{{ route('fotografer.paket.index') }}"
                   class="text-sm border border-[#F5EFE6] text-gray-700 px-4 py-2 rounded-lg hover:bg-[#FAF8F5] transition-colors">
                    Kelola Paket
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
