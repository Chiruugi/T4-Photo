<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('fotografer.pemesanan.index') }}" class="hover:text-amber-800">Pesanan</a>
            <span>/</span>
            <span class="text-gray-800 font-semibold">{{ $pemesanan->nomor_invoice }}</span>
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
                                    {{ $pemesanan->tanggal_pemesanan->format('d M Y, H:i') }} WIB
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
                        <div class="p-5 grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-xs text-gray-400">Pelanggan</p>
                                <p class="font-medium text-gray-800">{{ $pemesanan->pelanggan->nama }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">WhatsApp Pelanggan</p>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', str_starts_with($pemesanan->pelanggan->no_whatsapp, '0') ? '62'.substr($pemesanan->pelanggan->no_whatsapp, 1) : $pemesanan->pelanggan->no_whatsapp) }}"
                                   target="_blank"
                                   class="font-medium text-green-700 hover:underline">
                                    {{ $pemesanan->pelanggan->no_whatsapp }}
                                </a>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Paket</p>
                                <p class="font-medium text-gray-800">{{ $pemesanan->paketLayanan->nama_paket }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Total Harga</p>
                                <p class="font-bold text-amber-800">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Tanggal Pelaksanaan</p>
                                <p class="font-medium text-gray-800">{{ $pemesanan->tanggal_pelaksanaan->format('d M Y, H:i') }} WIB</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Lokasi Rencana</p>
                                <p class="font-medium text-gray-800">{{ $pemesanan->lokasi_rencana }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">DP ({{ $pemesanan->persentase_dp }}%)</p>
                                <p class="text-gray-800">Rp {{ number_format($pemesanan->total_dp, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Pelunasan</p>
                                <p class="text-gray-800">Rp {{ number_format($pemesanan->pelunasan, 0, ',', '.') }}</p>
                            </div>
                            @if($pemesanan->catatan)
                                <div class="col-span-2">
                                    <p class="text-xs text-gray-400">Catatan Pelanggan</p>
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

                    @if($pemesanan->transaksiPembayaran->isNotEmpty())
                        <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                            <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                                <h3 class="font-semibold text-gray-800 text-sm">Riwayat Pembayaran</h3>
                            </div>
                            <div class="divide-y divide-[#F5EFE6]">
                                @foreach($pemesanan->transaksiPembayaran->sortByDesc('created_at') as $trx)
                                    <div class="px-5 py-4 text-sm flex items-start justify-between gap-3">
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                {{ $trx->jenis_pembayaran === 'dp' ? 'DP' : 'Pelunasan' }}
                                                — Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                                            </p>
                                            <p class="text-xs text-gray-400 mt-0.5">
                                                Transfer {{ \Carbon\Carbon::parse($trx->tanggal_transfer)->format('d M Y') }}
                                            </p>
                                            <a href="{{ Storage::url($trx->path_bukti_transfer) }}" target="_blank"
                                               class="text-xs text-amber-800 hover:underline mt-1 inline-block">
                                                Lihat Bukti →
                                            </a>
                                        </div>
                                        @php
                                            $trxBadge = [
                                                'menunggu_verifikasi' => 'bg-yellow-100 text-yellow-800',
                                                'terverifikasi'       => 'bg-green-100 text-green-800',
                                                'ditolak'             => 'bg-red-100 text-red-800',
                                            ];
                                        @endphp
                                        <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-medium {{ $trxBadge[$trx->status_pembayaran] ?? '' }}">
                                            {{ str_replace('_', ' ', ucfirst($trx->status_pembayaran)) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                <div class="space-y-4">

                    @if($pemesanan->status_booking === 'menunggu')
                        <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                            <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                                <h3 class="font-semibold text-gray-800 text-sm">Konfirmasi Pesanan</h3>
                            </div>

                            <form method="POST" action="{{ route('fotografer.pemesanan.konfirmasi', $pemesanan->id) }}"
                                  class="p-5 space-y-4" id="form-konfirmasi">
                                @csrf
                                @method('PATCH')

                                <p class="text-xs text-gray-500 leading-relaxed">
                                    Setelah berkoordinasi via WhatsApp, setujui pesanan agar pelanggan dapat melanjutkan pembayaran DP, atau tolak dengan alasan yang jelas.
                                </p>

                                <div id="section-tolak" class="{{ $errors->has('alasan_penolakan') ? '' : 'hidden' }}">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Alasan Penolakan</label>
                                    <textarea name="alasan_penolakan" rows="3"
                                              placeholder="Jelaskan alasan penolakan..."
                                              class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('alasan_penolakan') border-red-400 @enderror">{{ old('alasan_penolakan') }}</textarea>
                                    @error('alasan_penolakan')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>

                                <input type="hidden" name="aksi" id="input-aksi" value="{{ $errors->has('alasan_penolakan') ? 'tolak' : 'setujui' }}">

                                <div class="flex flex-col gap-2 pt-1">
                                    <button type="submit" id="btn-setujui"
                                            onclick="setAksi('setujui')"
                                            class="{{ $errors->has('alasan_penolakan') ? 'hidden' : '' }} w-full bg-amber-800 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-amber-900 transition-colors">
                                        ✓ Setujui Pesanan
                                    </button>
                                    <button type="button" id="btn-tolak-toggle"
                                            onclick="toggleTolak()"
                                            class="w-full border border-red-300 text-red-600 text-sm font-medium py-2.5 rounded-lg hover:bg-red-50 transition-colors">
                                        {{ $errors->has('alasan_penolakan') ? 'Batal Tolak' : '✕ Tolak Pesanan' }}
                                    </button>
                                    <button type="submit" id="btn-tolak-submit"
                                            onclick="setAksi('tolak')"
                                            class="{{ $errors->has('alasan_penolakan') ? '' : 'hidden' }} w-full bg-red-600 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-red-700 transition-colors">
                                        Konfirmasi Tolak
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    @if($pemesanan->status_booking === 'aktif' && in_array($pemesanan->status_invoice, ['dp', 'menunggu_pelunasan']))
                        <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                            <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                                <h3 class="font-semibold text-gray-800 text-sm">Upload Link Hasil Foto</h3>
                            </div>
                            <form method="POST" action="{{ route('fotografer.pemesanan.uploadHasil', $pemesanan->id) }}"
                                  class="p-5 space-y-4">
                                @csrf
                                @method('PATCH')
                                @if($pemesanan->catatan_revisi_hasil)
                                    <div class="bg-amber-50 border border-amber-200 rounded-lg px-3 py-2.5 text-xs text-amber-800 leading-relaxed">
                                        <span class="font-semibold">Catatan Revisi dari Admin:</span>
                                        {{ $pemesanan->catatan_revisi_hasil }}
                                    </div>
                                @endif
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Link Google Drive (https://)</label>
                                    <input type="url" name="link_hasil"
                                           value="{{ old('link_hasil', $pemesanan->link_hasil) }}"
                                           placeholder="https://drive.google.com/..."
                                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('link_hasil') border-red-400 @enderror">
                                    @error('link_hasil')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                                    @if($pemesanan->link_hasil)
                                        <p class="text-xs text-green-600 mt-1">Link sudah disimpan. Isi ulang untuk memperbarui.</p>
                                    @endif
                                </div>
                                <button type="submit"
                                        class="w-full bg-amber-800 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-amber-900 transition-colors">
                                    Simpan Link Hasil
                                </button>
                            </form>
                        </div>
                    @endif

                    @if(in_array($pemesanan->status_booking, ['menunggu', 'aktif']))
                        <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                            <div class="bg-[#FAF8F5] px-5 py-3 border-b border-[#F5EFE6]">
                                <h3 class="font-semibold text-gray-800 text-sm">Ubah Jadwal (Reschedule)</h3>
                            </div>
                            <form method="POST"
                                  action="{{ route('fotografer.pemesanan.reschedule', $pemesanan->id) }}"
                                  onsubmit="return confirm('Simpan perubahan jadwal pemotretan ini?')"
                                  class="p-5 space-y-4">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Tanggal &amp; Waktu Pelaksanaan Baru</label>
                                    <input type="datetime-local" name="tanggal_pelaksanaan"
                                           value="{{ old('tanggal_pelaksanaan', $pemesanan->tanggal_pelaksanaan->format('Y-m-d\TH:i')) }}"
                                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('tanggal_pelaksanaan') border-red-400 @enderror">
                                    @error('tanggal_pelaksanaan')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit"
                                        class="w-full border border-amber-800 text-amber-800 text-sm font-medium py-2.5 rounded-lg hover:bg-[#FAF8F5] transition-colors">
                                    Simpan Jadwal Baru
                                </button>
                            </form>
                        </div>
                    @endif

                    <a href="{{ route('fotografer.pemesanan.index') }}"
                       class="block text-center text-sm text-gray-500 hover:text-amber-800 transition-colors">
                        ← Kembali ke Daftar Pesanan
                    </a>
                </div>

            </div>
        </div>
    </div>

    <script>
        function setAksi(aksi) {
            document.getElementById('input-aksi').value = aksi;
        }
        function toggleTolak() {
            const sectionTolak   = document.getElementById('section-tolak');
            const btnSetujui     = document.getElementById('btn-setujui');
            const btnTolakToggle = document.getElementById('btn-tolak-toggle');
            const btnTolakSubmit = document.getElementById('btn-tolak-submit');

            const isTolak = !sectionTolak.classList.contains('hidden');
            sectionTolak.classList.toggle('hidden', isTolak);
            btnSetujui.classList.toggle('hidden', !isTolak);
            btnTolakSubmit.classList.toggle('hidden', isTolak);
            btnTolakToggle.textContent = isTolak ? '✕ Tolak Pesanan' : 'Batal Tolak';
        }
    </script>
</x-app-layout>
