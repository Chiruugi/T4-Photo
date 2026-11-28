<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard Admin</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-[#F5EFE6] rounded-xl p-5 shadow-sm">
                    <p class="text-xs text-gray-400">Fotografer Aktif</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalFotograferAktif }}</p>
                </div>
                <div class="bg-white border border-[#F5EFE6] rounded-xl p-5 shadow-sm">
                    <p class="text-xs text-gray-400">Total Pelanggan</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalPelanggan }}</p>
                </div>
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 shadow-sm">
                    <p class="text-xs text-yellow-700">Bukti Bayar Menunggu Verifikasi</p>
                    <p class="text-3xl font-bold text-yellow-800 mt-1">{{ $menungguVerifikasi }}</p>
                </div>
                <div class="bg-[#FAF8F5] border border-[#F5EFE6] rounded-xl p-5 shadow-sm">
                    <p class="text-xs text-gray-500">Total Pendapatan Terverifikasi</p>
                    <p class="text-2xl font-bold text-amber-800 mt-1">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 shadow-sm">
                    <p class="text-xs text-blue-700">Hasil Foto Menunggu Pemeriksaan</p>
                    <p class="text-2xl font-bold text-blue-900 mt-1">{{ $menungguCekHasil }}</p>
                </div>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 shadow-sm">
                    <p class="text-xs text-amber-800">Tagihan Menunggu Pelunasan</p>
                    <p class="text-2xl font-bold text-amber-900 mt-1">{{ $menungguPelunasan }}</p>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 shadow-sm">
                    <p class="text-xs text-green-700">Lunas Siap Kirim Hasil</p>
                    <p class="text-2xl font-bold text-green-900 mt-1">{{ $siapKirimHasil }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.pembayaran.index') }}"
                   class="text-sm bg-amber-800 text-white px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                    Verifikasi Pembayaran
                    @if($menungguVerifikasi > 0)
                        <span class="ml-1 bg-white text-amber-800 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $menungguVerifikasi }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="text-sm bg-white border border-[#F5EFE6] text-gray-700 px-4 py-2 rounded-lg hover:bg-[#FAF8F5] transition-colors">
                    Kelola Pengguna
                </a>
                <a href="{{ route('admin.rekap.index') }}"
                   class="text-sm bg-white border border-[#F5EFE6] text-gray-700 px-4 py-2 rounded-lg hover:bg-[#FAF8F5] transition-colors">
                    Rekap Transaksi
                </a>
            </div>

            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                    <h3 class="font-semibold text-gray-800 text-sm">Pengingat Pesanan Aktif</h3>
                </div>

                @if($pesananAktif->isEmpty())
                    <div class="px-5 py-12 text-center text-sm text-gray-400">
                        Tidak ada pesanan aktif saat ini.
                    </div>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#FAF8F5] border-b border-[#F5EFE6]">
                            <tr>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Invoice</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Pelanggan</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Fotografer</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Tanggal Sesi</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Status Invoice</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5EFE6]">
                            @foreach($pesananAktif as $p)
                                <tr class="hover:bg-[#FAF8F5] transition-colors">
                                    <td class="px-5 py-4 font-mono text-xs text-gray-600">{{ $p->nomor_invoice }}</td>
                                    <td class="px-5 py-4 text-gray-800">{{ $p->pelanggan->nama }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $p->fotografer->nama }}</td>
                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $p->tanggal_pelaksanaan->format('d M Y, H:i') }} WIB
                                    </td>
                                    <td class="px-5 py-4">
                                        @php
                                            $badge = match($p->status_invoice) {
                                                'dp'                 => 'bg-blue-100 text-blue-800',
                                                'menunggu_pelunasan' => 'bg-amber-100 text-amber-800',
                                                'lunas'              => 'bg-green-100 text-green-800',
                                                default              => 'bg-gray-100 text-gray-600',
                                            };
                                            $label = match($p->status_invoice) {
                                                'dp'                 => 'DP Terverifikasi',
                                                'menunggu_pelunasan' => 'Menunggu Pelunasan',
                                                'lunas'              => 'Lunas',
                                                default              => 'Belum Bayar',
                                            };
                                        @endphp
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                            {{ $label }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
