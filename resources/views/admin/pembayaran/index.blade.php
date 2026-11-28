<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Verifikasi Pembayaran & Pengiriman Hasil</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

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

            {{-- 1. Verifikasi Bukti Pembayaran --}}
            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6] flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800 text-sm">1. Verifikasi Bukti Pembayaran ({{ $menunggu->count() }})</h3>
                </div>

                @if($menunggu->isEmpty())
                    <div class="px-5 py-10 text-center text-sm text-gray-400">
                        Tidak ada bukti pembayaran yang menunggu verifikasi.
                    </div>
                @else
                    <div class="divide-y divide-[#F5EFE6]">
                        @foreach($menunggu as $trx)
                            <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                                <div class="space-y-1 text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs text-gray-500">{{ $trx->pemesanan->nomor_invoice }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-800">
                                            {{ $trx->jenis_pembayaran === 'dp' ? 'DP' : 'Pelunasan' }}
                                        </span>
                                    </div>
                                    <p class="font-semibold text-gray-900 text-base">
                                        Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                                    </p>
                                    <p class="text-gray-600">
                                        Pelanggan: <span class="font-medium">{{ $trx->pemesanan->pelanggan->nama }}</span>
                                        · Fotografer: <span class="font-medium">{{ $trx->pemesanan->fotografer->nama }}</span>
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Tanggal Transfer: {{ \Carbon\Carbon::parse($trx->tanggal_transfer)->format('d M Y') }}
                                        · Tagihan {{ $trx->jenis_pembayaran === 'dp' ? 'DP' : 'Pelunasan' }}:
                                        Rp {{ number_format($trx->jenis_pembayaran === 'dp' ? $trx->pemesanan->total_dp : $trx->pemesanan->pelunasan, 0, ',', '.') }}
                                    </p>
                                    <a href="{{ Storage::url($trx->path_bukti_transfer) }}" target="_blank"
                                       class="inline-block mt-1 text-xs font-medium text-amber-800 hover:underline">
                                        Lihat Bukti Transfer →
                                    </a>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-2 shrink-0">
                                    <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $trx->id) }}"
                                          onsubmit="return confirm('Setujui pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="terverifikasi">
                                        <button type="submit"
                                                class="w-full sm:w-auto bg-green-600 text-white text-xs font-medium px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                            ✓ Setujui
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $trx->id) }}"
                                          class="flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="ditolak">
                                        <input type="text" name="catatan_penolakan" required
                                               placeholder="Alasan penolakan..."
                                               class="border border-gray-200 rounded-lg px-3 py-1.5 text-xs w-48 focus:outline-none focus:ring-2 focus:ring-red-200">
                                        <button type="submit"
                                                class="bg-red-600 text-white text-xs font-medium px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                                            ✕ Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- 2. Pemeriksaan Hasil Foto --}}
            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6] flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800 text-sm">2. Pemeriksaan Hasil Foto ({{ $cekHasil->count() }})</h3>
                </div>

                @if($cekHasil->isEmpty())
                    <div class="px-5 py-10 text-center text-sm text-gray-400">
                        Tidak ada hasil foto yang menunggu pemeriksaan.
                    </div>
                @else
                    <div class="divide-y divide-[#F5EFE6]">
                        @foreach($cekHasil as $p)
                            <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                                <div class="space-y-1 text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs text-gray-500">{{ $p->nomor_invoice }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $p->paketLayanan->nama_paket }}
                                        </span>
                                    </div>
                                    <p class="text-gray-700">
                                        Pelanggan: <span class="font-medium">{{ $p->pelanggan->nama }}</span>
                                        · Fotografer: <span class="font-medium">{{ $p->fotografer->nama }}</span>
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Sesi: {{ $p->tanggal_pelaksanaan->format('d M Y, H:i') }} WIB
                                        · Sisa Pelunasan: Rp {{ number_format($p->pelunasan, 0, ',', '.') }}
                                    </p>
                                    <a href="{{ $p->link_hasil }}" target="_blank"
                                       class="inline-block mt-1 text-xs font-medium text-amber-800 hover:underline">
                                        Periksa Tautan Hasil Foto →
                                    </a>
                                </div>

                                <div class="flex flex-wrap gap-2 shrink-0">
                                    <form method="POST" action="{{ route('admin.pemesanan.cek-hasil', $p->id) }}"
                                          onsubmit="return confirm('Hasil sudah sesuai? Tagihan pelunasan akan diterbitkan ke pelanggan.')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="sesuai">
                                        <button type="submit"
                                                class="bg-amber-800 text-white text-xs font-medium px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                                            ✓ Hasil Sesuai &amp; Tagih Pelunasan
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.pemesanan.cek-hasil', $p->id) }}"
                                          onsubmit="return confirm('Minta fotografer mengunggah ulang link hasil foto?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="revisi">
                                        <button type="submit"
                                                class="border border-red-300 text-red-600 text-xs font-medium px-4 py-2 rounded-lg hover:bg-red-50 transition-colors">
                                            ↺ Minta Revisi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- 3. Siap Kirim Hasil ke Pelanggan --}}
            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6] flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800 text-sm">3. Siap Kirim Hasil ke Pelanggan ({{ $siapKirim->count() }})</h3>
                </div>

                @if($siapKirim->isEmpty())
                    <div class="px-5 py-10 text-center text-sm text-gray-400">
                        Tidak ada pesanan lunas yang menunggu pengiriman hasil.
                    </div>
                @else
                    <div class="divide-y divide-[#F5EFE6]">
                        @foreach($siapKirim as $p)
                            <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                                <div class="space-y-1 text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs text-gray-500">{{ $p->nomor_invoice }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Lunas
                                        </span>
                                    </div>
                                    <p class="text-gray-700">
                                        Pelanggan: <span class="font-medium">{{ $p->pelanggan->nama }}</span>
                                        · Fotografer: <span class="font-medium">{{ $p->fotografer->nama }}</span>
                                    </p>
                                    <a href="{{ $p->link_hasil }}" target="_blank"
                                       class="inline-block mt-1 text-xs font-medium text-amber-800 hover:underline">
                                        Lihat Tautan Hasil Foto →
                                    </a>
                                </div>

                                <form method="POST" action="{{ route('admin.pemesanan.kirim-hasil', $p->id) }}"
                                      onsubmit="return confirm('Kirim link hasil foto ke pelanggan dan selesaikan pesanan?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="bg-green-600 text-white text-xs font-medium px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                        🖼 Kirim Hasil ke Pelanggan
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- 4. Riwayat Verifikasi Terbaru --}}
            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                    <h3 class="font-semibold text-gray-800 text-sm">Riwayat Verifikasi Terbaru</h3>
                </div>

                @if($riwayat->isEmpty())
                    <div class="px-5 py-10 text-center text-sm text-gray-400">Belum ada riwayat verifikasi.</div>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#FAF8F5] border-b border-[#F5EFE6]">
                            <tr>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Invoice</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Pelanggan</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Jenis</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Nominal</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Status</th>
                                <th class="px-5 py-3 text-left font-medium text-gray-500">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5EFE6]">
                            @foreach($riwayat as $trx)
                                <tr class="hover:bg-[#FAF8F5]">
                                    <td class="px-5 py-3 font-mono text-xs text-gray-500">{{ $trx->pemesanan->nomor_invoice }}</td>
                                    <td class="px-5 py-3 text-gray-800">{{ $trx->pemesanan->pelanggan->nama }}</td>
                                    <td class="px-5 py-3 text-gray-600">{{ $trx->jenis_pembayaran === 'dp' ? 'DP' : 'Pelunasan' }}</td>
                                    <td class="px-5 py-3 font-medium text-gray-800">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                            {{ $trx->status_pembayaran === 'terverifikasi' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $trx->status_pembayaran === 'terverifikasi' ? 'Terverifikasi' : 'Ditolak' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-xs text-gray-500">{{ $trx->catatan_penolakan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div>{{ $riwayat->links() }}</div>

        </div>
    </div>
</x-app-layout>
