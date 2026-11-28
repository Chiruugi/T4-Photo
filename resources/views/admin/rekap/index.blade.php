<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Rekap Transaksi & Pendapatan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="GET" action="{{ route('admin.rekap.index') }}"
                  class="bg-white border border-[#F5EFE6] rounded-xl p-5 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Fotografer</label>
                    <select name="fotografer_id"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                        <option value="">Semua Fotografer</option>
                        @foreach($fotograferList as $fg)
                            <option value="{{ $fg->id }}" {{ request('fotografer_id') == $fg->id ? 'selected' : '' }}>
                                {{ $fg->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Status Invoice</label>
                    <select name="status_invoice"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                        <option value="">DP & Lunas</option>
                        <option value="dp" {{ request('status_invoice') === 'dp' ? 'selected' : '' }}>DP</option>
                        <option value="lunas" {{ request('status_invoice') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 bg-amber-800 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                        Tampilkan
                    </button>
                    @if(request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'fotografer_id', 'status_invoice']))
                        <a href="{{ route('admin.rekap.index') }}"
                           class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-500 hover:bg-gray-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-[#F5EFE6] rounded-xl p-5 shadow-sm">
                    <p class="text-xs text-gray-400">Total DP Terverifikasi</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        Rp {{ number_format($totalDpTerverifikasi, 0, ',', '.') }}
                    </p>
                </div>
                <div class="bg-white border border-[#F5EFE6] rounded-xl p-5 shadow-sm">
                    <p class="text-xs text-gray-400">Total Pelunasan Terverifikasi</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">
                        Rp {{ number_format($totalPelunasanTerverifikasi, 0, ',', '.') }}
                    </p>
                </div>
                <div class="bg-[#FAF8F5] border border-[#F5EFE6] rounded-xl p-5 shadow-sm">
                    <p class="text-xs text-gray-500">Total Pendapatan Keseluruhan</p>
                    <p class="text-2xl font-bold text-amber-800 mt-1">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            @if(!empty($subtotalPerFotografer))
                <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                    <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                        <h3 class="font-semibold text-gray-800 text-sm">Subtotal per Fotografer</h3>
                    </div>
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#FAF8F5] border-b border-[#F5EFE6]">
                            <tr>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Fotografer</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Jumlah Pesanan</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Total DP</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Total Pelunasan</th>
                                <th class="px-5 py-3 text-right font-medium text-gray-500">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5EFE6]">
                            @foreach($subtotalPerFotografer as $row)
                                <tr>
                                    <td class="px-5 py-3 font-medium text-gray-800">{{ $row['nama'] }}</td>
                                    <td class="px-5 py-3 text-gray-600">{{ $row['jumlah_pesanan'] }}</td>
                                    <td class="px-5 py-3 text-gray-600">Rp {{ number_format($row['total_dp'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-gray-600">Rp {{ number_format($row['total_pelunasan'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-amber-800">
                                        Rp {{ number_format($row['subtotal'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                    <h3 class="font-semibold text-gray-800 text-sm">Rincian Pemesanan Terverifikasi ({{ $pemesanans->count() }})</h3>
                </div>
                @if($pemesanans->isEmpty())
                    <div class="px-5 py-12 text-center text-sm text-gray-400">Tidak ada data transaksi pada filter ini.</div>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#FAF8F5] border-b border-[#F5EFE6]">
                            <tr>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Invoice</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Tanggal Sesi</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Pelanggan</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Fotografer</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-5 py-3 text-right font-medium text-gray-500">Total Masuk</th>
                                <th class="px-5 py-3 text-right font-medium text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5EFE6]">
                            @foreach($pemesanans as $p)
                                @php
                                    $masuk = $p->transaksiPembayaran->sum('total_bayar');
                                @endphp
                                <tr class="hover:bg-[#FAF8F5]">
                                    <td class="px-5 py-3 font-mono text-xs text-gray-500">{{ $p->nomor_invoice }}</td>
                                    <td class="px-5 py-3 text-gray-600">
                                        {{ $p->tanggal_pelaksanaan->format('d M Y, H:i') }} WIB
                                    </td>
                                    <td class="px-5 py-3 text-gray-800">{{ $p->pelanggan->nama }}</td>
                                    <td class="px-5 py-3 text-gray-600">{{ $p->fotografer->nama }}</td>
                                    <td class="px-5 py-3">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                            {{ $p->status_invoice === 'lunas' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                            {{ $p->status_invoice === 'lunas' ? 'Lunas' : 'DP' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-right font-semibold text-gray-900">
                                        Rp {{ number_format($masuk, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        @if(in_array($p->status_booking, ['menunggu', 'aktif']))
                                            <button type="button"
                                                    onclick="document.getElementById('reschedule-{{ $p->id }}').classList.toggle('hidden')"
                                                    class="text-xs font-medium text-amber-800 hover:underline">
                                                Ubah Jadwal
                                            </button>
                                            <form id="reschedule-{{ $p->id }}"
                                                  method="POST"
                                                  action="{{ route('admin.pemesanan.reschedule', $p->id) }}"
                                                  onsubmit="return confirm('Ubah jadwal pemotretan ini?')"
                                                  class="hidden mt-2 flex items-center justify-end gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="datetime-local" name="tanggal_pelaksanaan"
                                                       value="{{ $p->tanggal_pelaksanaan->format('Y-m-d\TH:i') }}"
                                                       class="border border-gray-200 rounded-lg px-2 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-amber-300">
                                                <button type="submit"
                                                        class="bg-amber-800 text-white text-xs px-3 py-1 rounded-lg hover:bg-amber-900">
                                                    Simpan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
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
