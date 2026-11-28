<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('pelanggan.dashboard') }}" class="hover:text-amber-800">Dashboard</a>
                <span>/</span>
                <span class="text-gray-800 font-semibold">{{ $pemesanan->nomor_invoice }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                        <div class="bg-[#FAF8F5] px-5 py-4 border-b border-[#F5EFE6] flex items-center justify-between">
                            <div>
                                <p class="font-mono text-sm text-gray-500">{{ $pemesanan->nomor_invoice }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    Dipesan {{ $pemesanan->tanggal_pemesanan->format('d M Y, H:i') }} WIB
                                </p>
                            </div>
                            @php
                                $badgeMap = [
                                    'menunggu' => 'bg-yellow-100 text-yellow-800',
                                    'aktif'    => 'bg-blue-100 text-blue-800',
                                    'selesai'  => 'bg-green-100 text-green-800',
                                    'ditolak'  => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeMap[$pemesanan->status_booking] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($pemesanan->status_booking) }}
                            </span>
                        </div>

                        <div class="p-5 space-y-4 text-sm">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-400">Fotografer</p>
                                    <p class="font-medium text-gray-800">{{ $pemesanan->fotografer->nama }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Paket</p>
                                    <p class="font-medium text-gray-800">{{ $pemesanan->paketLayanan->nama_paket }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Tanggal Pelaksanaan</p>
                                    <p class="font-medium text-gray-800">
                                        {{ $pemesanan->tanggal_pelaksanaan->format('d M Y, H:i') }} WIB
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400">Lokasi Rencana</p>
                                    <p class="font-medium text-gray-800">{{ $pemesanan->lokasi_rencana }}</p>
                                </div>
                                @if($pemesanan->catatan)
                                    <div class="col-span-2">
                                        <p class="text-xs text-gray-400">Catatan</p>
                                        <p class="text-gray-700 mt-0.5 leading-relaxed">{{ $pemesanan->catatan }}</p>
                                    </div>
                                @endif
                                @if($pemesanan->alasan_penolakan)
                                    <div class="col-span-2 bg-red-50 border border-red-200 rounded-lg p-3">
                                        <p class="text-xs font-medium text-red-700">Alasan Penolakan</p>
                                        <p class="text-red-600 mt-0.5">{{ $pemesanan->alasan_penolakan }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                        <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                            <h3 class="font-semibold text-gray-800 text-sm">Rincian Invoice</h3>
                        </div>
                        <div class="p-5 space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Total Harga</span>
                                <span class="font-medium">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">DP ({{ $pemesanan->persentase_dp }}%)</span>
                                <span class="font-medium text-amber-800">Rp {{ number_format($pemesanan->total_dp, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between border-t border-[#F5EFE6] pt-3">
                                <span class="text-gray-500">Pelunasan</span>
                                <span class="font-semibold">Rp {{ number_format($pemesanan->pelunasan, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center pt-1">
                                <span class="text-gray-500">Status Pembayaran</span>
                                @php
                                    $invoiceBadge = [
                                        'belum_bayar'        => 'bg-gray-100 text-gray-600',
                                        'dp'                 => 'bg-blue-100 text-blue-800',
                                        'menunggu_pelunasan' => 'bg-amber-100 text-amber-800',
                                        'lunas'              => 'bg-green-100 text-green-800',
                                        'ditolak'            => 'bg-red-100 text-red-800',
                                    ];
                                    $invoiceLabel = [
                                        'belum_bayar'        => 'Belum Bayar',
                                        'dp'                 => 'DP Terverifikasi',
                                        'menunggu_pelunasan' => 'Menunggu Pelunasan',
                                        'lunas'              => 'Lunas',
                                        'ditolak'            => 'Ditolak',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $invoiceBadge[$pemesanan->status_invoice] ?? '' }}">
                                    {{ $invoiceLabel[$pemesanan->status_invoice] ?? $pemesanan->status_invoice }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($pemesanan->transaksiPembayaran->isNotEmpty())
                        <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                            <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                                <h3 class="font-semibold text-gray-800 text-sm">Riwayat Pembayaran</h3>
                            </div>
                            <div class="divide-y divide-[#F5EFE6]">
                                @foreach($pemesanan->transaksiPembayaran->sortByDesc('created_at') as $trx)
                                    <div class="px-5 py-4 text-sm">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="font-medium text-gray-800">
                                                    {{ $trx->jenis_pembayaran === 'dp' ? 'Pembayaran DP' : 'Pelunasan' }}
                                                </p>
                                                <p class="text-xs text-gray-400 mt-0.5">
                                                    Transfer {{ \Carbon\Carbon::parse($trx->tanggal_transfer)->format('d M Y') }}
                                                </p>
                                                @if($trx->catatan_penolakan)
                                                    <p class="text-xs text-red-600 mt-1">{{ $trx->catatan_penolakan }}</p>
                                                @endif
                                            </div>
                                            <div class="text-right shrink-0">
                                                <p class="font-semibold text-gray-900">
                                                    Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                                                </p>
                                                @php
                                                    $trxBadge = [
                                                        'menunggu_verifikasi' => 'bg-yellow-100 text-yellow-800',
                                                        'terverifikasi'       => 'bg-green-100 text-green-800',
                                                        'ditolak'             => 'bg-red-100 text-red-800',
                                                    ];
                                                    $trxLabel = [
                                                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                                        'terverifikasi'       => 'Terverifikasi',
                                                        'ditolak'             => 'Ditolak',
                                                    ];
                                                @endphp
                                                <span class="mt-1 inline-block px-2 py-0.5 rounded-full text-xs font-medium {{ $trxBadge[$trx->status_pembayaran] ?? '' }}">
                                                    {{ $trxLabel[$trx->status_pembayaran] ?? $trx->status_pembayaran }}
                                                </span>
                                            </div>
                                        </div>
                                        <a href="{{ Storage::url($trx->path_bukti_transfer) }}"
                                           target="_blank"
                                           class="inline-block mt-2 text-xs text-amber-800 hover:underline">
                                            Lihat Bukti Transfer →
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                <div class="space-y-4">

                    @if(in_array($pemesanan->status_booking, ['menunggu', 'aktif']))
                        <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm p-4 space-y-3">
                            <div>
                                <p class="text-xs text-gray-400">WhatsApp Fotografer</p>
                                <p class="text-sm font-semibold text-gray-800 mt-0.5">
                                    {{ $pemesanan->fotografer->no_whatsapp ?? '-' }}
                                </p>
                            </div>
                            <a href="{{ $pemesanan->whatsapp_url }}" target="_blank"
                               class="flex items-center justify-center gap-2 w-full bg-green-600 text-white text-sm font-medium py-2.5 rounded-xl hover:bg-green-700 transition-colors">
                                <span>💬</span> Hubungi via WhatsApp
                            </a>
                        </div>
                    @endif

                    @if($pemesanan->status_invoice === 'lunas' && $pemesanan->status_booking === 'selesai' && $pemesanan->link_hasil)
                        <a href="{{ $pemesanan->link_hasil }}" target="_blank"
                           class="flex items-center justify-center gap-2 w-full bg-amber-800 text-white text-sm font-medium py-3 rounded-xl hover:bg-amber-900 transition-colors">
                            <span>🖼</span> Akses Hasil Foto
                        </a>
                    @endif

                    @if(
                        $pemesanan->status_booking === 'aktif' &&
                        in_array($pemesanan->status_invoice, ['belum_bayar', 'menunggu_pelunasan']) &&
                        !$adaBuktiMenunggu
                    )
                        <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                            <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                                <h3 class="font-semibold text-gray-800 text-sm">
                                    Upload Bukti {{ $pemesanan->status_invoice === 'belum_bayar' ? 'DP' : 'Pelunasan' }}
                                </h3>
                            </div>
                            <form method="POST"
                                  action="{{ route('pelanggan.pembayaran.store', $pemesanan->id) }}"
                                  enctype="multipart/form-data"
                                  class="p-5 space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Jumlah Dibayar (Rp)</label>
                                    <input type="number" name="total_bayar"
                                           value="{{ old('total_bayar', $pemesanan->status_invoice === 'belum_bayar' ? (int)$pemesanan->total_dp : (int)$pemesanan->pelunasan) }}"
                                           min="1"
                                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('total_bayar') border-red-400 @enderror">
                                    @error('total_bayar')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Tanggal Transfer</label>
                                    <input type="date" name="tanggal_transfer"
                                           value="{{ old('tanggal_transfer', date('Y-m-d')) }}"
                                           max="{{ date('Y-m-d') }}"
                                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('tanggal_transfer') border-red-400 @enderror">
                                    @error('tanggal_transfer')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Bukti Transfer</label>
                                    <input type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.pdf"
                                           class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-amber-50 file:text-amber-800 hover:file:bg-amber-100 @error('bukti_transfer') border border-red-400 rounded-lg @enderror">
                                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, atau PDF. Maks 2MB.</p>
                                    @error('bukti_transfer')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit"
                                        class="w-full bg-amber-800 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-amber-900 transition-colors">
                                    Upload Bukti Bayar
                                </button>
                            </form>
                        </div>
                    @elseif($adaBuktiMenunggu)
                        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-xl text-sm">
                            Bukti pembayaran sedang menunggu verifikasi admin.
                        </div>
                    @endif

                    @if($pemesanan->status_invoice === 'dp' && !$pemesanan->link_hasil)
                        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-xl text-sm">
                            Sesi foto sedang berlangsung / menunggu hasil foto dari fotografer.
                        </div>
                    @elseif($pemesanan->status_invoice === 'dp' && $pemesanan->link_hasil)
                        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-xl text-sm">
                            Hasil foto sedang diperiksa oleh Admin. Tagihan pelunasan akan muncul setelah pemeriksaan selesai.
                        </div>
                    @elseif($pemesanan->status_invoice === 'lunas' && $pemesanan->status_booking === 'aktif')
                        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm">
                            Pelunasan terverifikasi. Menunggu pengiriman hasil foto oleh Admin.
                        </div>
                    @endif

                    <a href="{{ route('pelanggan.dashboard') }}"
                       class="block text-center text-sm text-gray-500 hover:text-amber-800 transition-colors">
                        ← Kembali ke Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
