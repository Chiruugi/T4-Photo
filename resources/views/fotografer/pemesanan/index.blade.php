<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Permintaan masuk — Ruang Fotografer T4 Photo</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet" />
  @include('layouts.favicons')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-paper font-sans text-ink antialiased">
<div class="lg:grid lg:min-h-screen lg:grid-cols-[213px_1fr]">

  @include('fotografer.partials.sidebar')

  <main class="space-y-5 px-6 py-8 lg:px-8">
    @php
      $badge = [
        'menunggu' => ['Diajukan', 'bg-butter text-bronze'],
        'aktif'    => ['Disetujui', 'bg-leaf text-moss'],
        'ditolak'  => ['Ditolak', 'bg-linen text-clay'],
      ];
      $fmtSesi = fn ($dt) => $dt
          ? $dt->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y · H.i') . ' WIB'
          : '-';
      $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    @endphp

    <div class="mb-8">
      <h1 class="font-serif text-3xl">Permintaan masuk</h1>
    </div>

    @if (session('success'))
      <div class="rounded-md bg-leaf px-4 py-3 text-xs text-moss" role="status">{{ session('success') }}</div>
    @endif

    {{-- Statistik --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Statistik">
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Diajukan</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $statistik['diajukan'], 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Disetujui</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $statistik['disetujui'], 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Ditolak</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $statistik['ditolak'], 2, '0', STR_PAD_LEFT) }}</p>
      </div>
    </section>

    {{-- Daftar permintaan --}}
    <section class="rounded-lg border border-stone bg-white" aria-label="Daftar permintaan">
      <div class="flex flex-col justify-between gap-3 px-5 pt-4 sm:flex-row sm:items-start">
        <nav class="flex gap-8" aria-label="Filter">
          <a href="{{ route('fotografer.pemesanan.index', array_merge(request()->only('cari'), ['tab' => 'aktif'])) }}"
             @if ($tab === 'aktif') aria-current="true" @endif
             class="border-b-2 px-1 pb-3 text-xs {{ $tab === 'aktif' ? 'border-olive font-semibold text-moss' : 'border-transparent text-smoke hover:text-ink' }}">
            Aktif ({{ $statistik['aktif'] }})
          </a>
          <a href="{{ route('fotografer.pemesanan.index', array_merge(request()->only('cari'), ['tab' => 'ditolak'])) }}"
             @if ($tab === 'ditolak') aria-current="true" @endif
             class="border-b-2 px-1 pb-3 text-xs {{ $tab === 'ditolak' ? 'border-olive font-semibold text-moss' : 'border-transparent text-smoke hover:text-ink' }}">
            Ditolak ({{ $statistik['ditolak'] }})
          </a>
        </nav>

        <form action="{{ route('fotografer.pemesanan.index') }}" method="get" role="search" class="w-full sm:w-72">
          <input type="hidden" name="tab" value="{{ $tab }}" />
          <label for="cari" class="sr-only">Cari</label>
          <input id="cari" name="cari" type="search" value="{{ request('cari') }}"
                 placeholder="Cari invoice / pelanggan…"
                 class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
        </form>
      </div>

      <div class="mt-3">
        <div class="overflow-x-auto">
          <table class="w-full min-w-[800px] text-left text-xs">
            <thead class="bg-linen text-smoke">
              <tr>
                <th scope="col" class="px-5 py-4 font-normal">Invoice</th>
                <th scope="col" class="px-3 py-4 font-normal">Pelanggan</th>
                <th scope="col" class="px-3 py-4 font-normal">Paket</th>
                <th scope="col" class="px-3 py-4 font-normal">Tanggal sesi</th>
                <th scope="col" class="px-3 py-4 font-normal">Status</th>
                <th scope="col" class="px-3 py-4 font-normal">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-stone">
              @forelse ($pemesanans as $item)
                @php
                  $dipilih = $detail && $detail->id === $item->id;
                  [$labelStatus, $kelasStatus] = $badge[$item->status_booking] ?? [ucfirst($item->status_booking), 'bg-linen text-smoke'];
                @endphp
                <tr class="{{ $dipilih ? 'bg-mint' : 'hover:bg-mint' }}">
                  <td class="px-5 py-4 font-medium">{{ $item->nomor_invoice }}</td>
                  <td class="px-3 py-4">{{ $item->pelanggan->nama ?? 'Pelanggan' }}</td>
                  <td class="px-3 py-4">{{ $item->paketLayanan->nama_paket ?? '-' }}</td>
                  <td class="px-3 py-4 text-smoke">{{ $fmtSesi($item->tanggal_pelaksanaan) }}</td>
                  <td class="px-3 py-4">
                    <span class="block w-[130px] rounded-md px-3 py-2 text-center text-[11px] {{ $kelasStatus }}">{{ $labelStatus }}</span>
                  </td>
                  <td class="px-3 py-4">
                    <a href="{{ route('fotografer.pemesanan.index', array_merge(request()->only('cari'), ['tab' => $tab, 'page' => $pemesanans->currentPage(), 'detail' => $item->id])) }}#rincian"
                       class="hover:text-moss">
                      Tinjau <span aria-hidden="true">↓</span>
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="px-5 py-8 text-center text-smoke">Belum ada permintaan yang sesuai.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="flex flex-col justify-between gap-2 px-5 py-4 text-[10px] text-smoke sm:flex-row">
        <p>Menampilkan {{ $pemesanans->firstItem() ?? 0 }}–{{ $pemesanans->lastItem() ?? 0 }} dari {{ $pemesanans->total() }} permintaan</p>

        @if ($pemesanans->hasPages())
          <div class="flex items-center gap-3">
            @if ($pemesanans->onFirstPage())
              <span class="text-smoke/40">← Sebelumnya</span>
            @else
              <a href="{{ $pemesanans->previousPageUrl() }}" class="text-ink hover:text-moss">← Sebelumnya</a>
            @endif

            @if ($pemesanans->hasMorePages())
              <a href="{{ $pemesanans->nextPageUrl() }}" class="text-ink hover:text-moss">Selanjutnya →</a>
            @else
              <span class="text-smoke/40">Selanjutnya →</span>
            @endif
          </div>
        @endif
      </div>
    </section>

    {{-- Rincian & tindakan --}}
    @if ($detail)
      @php
        $waUrl = $detail->whatsapp_pelanggan_url;
        $dipesan = $detail->tanggal_pemesanan?->copy()->timezone('Asia/Jakarta');
      @endphp
      <div class="grid gap-5 lg:grid-cols-[1.5fr_1fr] lg:items-start">
        <section id="rincian" class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-rincian">
          <h2 id="judul-rincian" class="text-xl font-medium">Rincian pemesanan</h2>
          <p class="mt-3 text-xs font-semibold text-moss">{{ $detail->nomor_invoice }}</p>
          @if ($dipesan)
            <p class="mt-1 text-[10px] text-smoke">
              Dipesan <time datetime="{{ $dipesan->toIso8601String() }}">{{ $dipesan->locale('id')->translatedFormat('d M Y, H:i') }} WIB</time>
            </p>
          @endif

          <dl class="mt-6 grid gap-x-6 gap-y-6 sm:grid-cols-2">
            <div>
              <dt class="text-[10px] text-smoke">Pelanggan</dt>
              <dd class="mt-2 text-sm">{{ $detail->pelanggan->nama ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[10px] text-smoke">Nomor WhatsApp</dt>
                <dd class="mt-2 text-sm">{{ $detail->pelanggan->no_whatsapp ?? '-' }}</dd>
            </div>
            <div>
              <dt class="text-[10px] text-smoke">Paket pilihan</dt>
              <dd class="mt-2 text-sm">{{ $detail->paketLayanan->nama_paket ?? '-' }}</dd>
            </div>
            <div>
              <dt class="text-[10px] text-smoke">Tanggal pelaksanaan</dt>
              <dd class="mt-2 text-sm">{{ $fmtSesi($detail->tanggal_pelaksanaan) }}</dd>
            </div>
            <div>
              <dt class="text-[10px] text-smoke">Durasi sesi</dt>
              <dd class="mt-2 text-sm">{{ $detail->paketLayanan->durasi_jam ?? 0 }} jam</dd>
            </div>
            <div>
              <dt class="text-[10px] text-smoke">Jumlah foto edit</dt>
              <dd class="mt-2 text-sm">{{ $detail->paketLayanan->jumlah_foto_edit ?? 0 }} foto</dd>
            </div>
            <div class="sm:col-span-2">
              <dt class="text-[10px] text-smoke">Lokasi pemotretan</dt>
              <dd class="mt-2 text-sm">{{ $detail->lokasi_rencana ?: '-' }}</dd>
            </div>
            @if ($detail->catatan)
              <div class="sm:col-span-2">
                <dt class="text-[10px] text-smoke">Catatan pelanggan</dt>
                <dd class="mt-2 text-sm">{{ $detail->catatan }}</dd>
              </div>
            @endif
          </dl>

          <dl class="mt-6 space-y-3 border-t border-stone pt-5">
            <div class="flex items-center justify-between">
              <dt class="text-xs text-smoke">Harga paket</dt>
              <dd class="text-base font-semibold text-moss">{{ $rupiah($detail->total_harga) }}</dd>
            </div>
            <div class="flex items-center justify-between">
              <dt class="text-xs text-smoke">DP ({{ $detail->persentase_dp }}%)</dt>
              <dd class="text-base font-semibold text-moss">{{ $rupiah($detail->total_dp) }}</dd>
            </div>
            <div class="flex items-center justify-between">
              <dt class="text-xs text-smoke">Pelunasan</dt>
              <dd class="text-base font-semibold text-moss">{{ $rupiah($detail->pelunasan) }}</dd>
            </div>
          </dl>
        </section>

        <section class="rounded-lg border border-stone bg-white p-5" aria-labelledby="judul-tindakan">
          <h2 id="judul-tindakan" class="text-xl font-medium">Tindakan</h2>

          @if ($detail->status_booking === 'menunggu')
            <p class="mt-4 text-xs text-smoke">Sepakati jadwal, lokasi, dan harga sebelum menyetujui.</p>
          @elseif ($detail->status_booking === 'aktif')
            <p class="mt-4 text-xs text-smoke">Permintaan ini sudah disetujui.</p>
          @else
            <p class="mt-4 text-xs text-smoke">Permintaan ini ditolak.</p>
            @if ($detail->alasan_penolakan)
              <p class="mt-2 text-xs">Alasan: {{ $detail->alasan_penolakan }}</p>
            @endif
          @endif

          @if ($waUrl)
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
               class="mt-6 block rounded-md bg-olive px-6 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">
              Hubungi via WhatsApp <span aria-hidden="true">↗</span>
            </a>
          @else
            <p class="mt-6 text-[11px] text-smoke">Nomor WhatsApp pelanggan belum tersedia.</p>
          @endif

          @if ($detail->status_booking === 'menunggu')
            <form action="{{ route('fotografer.pemesanan.konfirmasi', $detail->id) }}" method="post" class="mt-5">
              @csrf
              @method('PATCH')

              <label for="alasan_penolakan" class="mb-2 block text-[11px] font-medium">Alasan penolakan · wajib jika menolak</label>
              <textarea id="alasan_penolakan" name="alasan_penolakan" rows="2"
                        placeholder="Tuliskan alasan jika permintaan tidak dapat dilayani…"
                        class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive">{{ old('alasan_penolakan') }}</textarea>
              @error('alasan_penolakan')
                <p class="mt-2 text-[11px] text-clay">{{ $message }}</p>
              @enderror

              <div class="mt-3 grid grid-cols-[1.1fr_1fr] gap-3">
                <button type="submit" name="aksi" value="setujui"
                        class="rounded-md bg-olive px-6 py-3 text-left text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">
                  Setujui permintaan
                </button>
                <button type="submit" name="aksi" value="tolak"
                        class="rounded-md border border-stone bg-paper px-4 py-3 text-left text-xs transition hover:bg-linen">
                  Tolak permintaan
                </button>
              </div>
            </form>
          @endif
        </section>
      </div>
    @endif
  </main>

</div>
</body>
</html>