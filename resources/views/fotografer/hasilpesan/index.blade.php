<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pesanan &amp; hasil — Ruang Fotografer T4 Photo</title>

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
      $fmt = fn ($dt, $format) => $dt
          ? $dt->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat($format) . ' WIB'
          : '-';

      $badgeBayar = [
        'terverifikasi' => ['Terverifikasi', 'bg-leaf text-moss'],
        'menunggu'      => ['Menunggu', 'bg-butter text-bronze'],
        'ditolak'       => ['Ditolak', 'bg-linen text-clay'],
      ];
      $tahapBayar = ['dp' => 'DP', 'pelunasan' => 'Pelunasan'];
    @endphp

    <div class="mb-8">
      <h1 class="font-serif text-3xl">Pesanan &amp; hasil</h1>
      <p class="mt-3 text-xs text-smoke">Kelola hasil pemotretan dan pembayaran pelanggan.</p>
    </div>

    @if (session('success'))
      <div class="rounded-md bg-leaf px-4 py-3 text-xs text-moss" role="status">{{ session('success') }}</div>
    @endif

    {{-- Daftar pesanan aktif --}}
    <section class="rounded-lg border border-stone bg-white" aria-labelledby="judul-aktif">
      <div class="flex flex-col justify-between gap-3 p-5 sm:flex-row sm:items-center">
        <h2 id="judul-aktif" class="text-xl font-medium">Pesanan aktif ({{ $totalAktif }})</h2>

        <form action="{{ route('fotografer.hasilpesan.index') }}" method="get" role="search" class="w-full sm:w-72">
          <label for="cari" class="sr-only">Cari</label>
          <input id="cari" name="cari" type="search" value="{{ request('cari') }}"
                 placeholder="Cari invoice / pelanggan…"
                 class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
        </form>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[860px] text-left text-xs">
          <thead class="bg-linen text-smoke">
            <tr>
              <th scope="col" class="px-5 py-4 font-normal">Invoice</th>
              <th scope="col" class="px-3 py-4 font-normal">Pelanggan</th>
              <th scope="col" class="px-3 py-4 font-normal">Paket</th>
              <th scope="col" class="px-3 py-4 font-normal">Tanggal sesi</th>
              <th scope="col" class="px-3 py-4 font-normal">Tahap pesanan</th>
              <th scope="col" class="px-3 py-4 font-normal">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone">
            @forelse ($pesanans as $item)
              @php $dipilih = $detail && $detail->id === $item->id; @endphp
              <tr class="{{ $dipilih ? 'bg-mint' : 'hover:bg-mint' }}">
                <td class="px-5 py-4 font-medium">{{ $item->nomor_invoice }}</td>
                <td class="px-3 py-4">{{ $item->pelanggan->nama ?? 'Pelanggan' }}</td>
                <td class="px-3 py-4">{{ $item->paketLayanan->nama_paket ?? '-' }}</td>
                <td class="px-3 py-4 text-smoke">{{ $fmt($item->tanggal_pelaksanaan, 'j M · H.i') }}</td>
                <td class="px-3 py-4 text-smoke">{{ $item->tahap_pesanan }}</td>
                <td class="px-3 py-4">
                  <a href="{{ route('fotografer.hasilpesan.index', array_merge(request()->only('cari'), ['page' => $pesanans->currentPage(), 'detail' => $item->id])) }}#kelola"
                     class="hover:text-moss">
                    Kelola <span aria-hidden="true">↓</span>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-5 py-8 text-center text-smoke">Belum ada pesanan aktif yang sesuai.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="flex flex-col justify-between gap-2 px-5 py-4 text-[10px] text-smoke sm:flex-row">
        <p>Menampilkan {{ $pesanans->firstItem() ?? 0 }}–{{ $pesanans->lastItem() ?? 0 }} dari {{ $pesanans->total() }} pesanan</p>

        @if ($pesanans->hasPages())
          <div class="flex items-center gap-3">
            @if ($pesanans->onFirstPage())
              <span class="text-smoke/40">← Sebelumnya</span>
            @else
              <a href="{{ $pesanans->previousPageUrl() }}" class="text-ink hover:text-moss">← Sebelumnya</a>
            @endif

            @if ($pesanans->hasMorePages())
              <a href="{{ $pesanans->nextPageUrl() }}" class="text-ink hover:text-moss">Selanjutnya →</a>
            @else
              <span class="text-smoke/40">Selanjutnya →</span>
            @endif
          </div>
        @endif
      </div>
    </section>

    {{-- Kelola pesanan terpilih --}}
    @if ($detail)
      <section id="kelola" class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-kelola">
        <h2 id="judul-kelola" class="text-xl font-medium">Kelola pesanan · {{ $detail->nomor_invoice }}</h2>
        <p class="mt-2 text-[11px] text-smoke">
          {{ $detail->pelanggan->nama ?? 'Pelanggan' }} · {{ $detail->paketLayanan->nama_paket ?? '-' }}
          · {{ $fmt($detail->tanggal_pelaksanaan, 'j F Y, H.i') }}
          · {{ $detail->paketLayanan->jumlah_foto_edit ?? 0 }} foto hasil edit
        </p>

        <div class="mt-5 grid border-t border-stone pt-6 lg:grid-cols-2">
          {{-- Hasil pemotretan --}}
          <form action="{{ route('fotografer.pemesanan.uploadHasil', $detail->id) }}" method="post" class="lg:border-r lg:border-stone lg:pr-6">
            @csrf
            @method('PATCH')

            <h3 class="text-base font-medium">Hasil pemotretan</h3>

            <label for="link_hasil" class="mb-2 mt-5 block text-[11px] font-medium">Tautan hasil foto · HTTPS</label>
            <input id="link_hasil" name="link_hasil" type="url" pattern="https://.*"
                   value="{{ old('link_hasil', $detail->link_hasil) }}"
                   placeholder="https://drive.google.com/…"
                   @disabled(! $detail->bisa_kirim_hasil)
                   class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive disabled:opacity-60" />
            @error('link_hasil')
              <p class="mt-2 text-[11px] text-clay">{{ $message }}</p>
            @enderror

            <div class="mt-5 rounded-md bg-linen p-4">
              <p class="text-xs font-medium">Revisi hasil</p>
              @if ($detail->catatan_revisi_hasil)
                <p class="mt-2 text-[11px] text-ink">{{ $detail->catatan_revisi_hasil }}</p>
                <p class="mt-2 text-[11px] text-smoke">Perbarui tautan lalu kirim ulang.</p>
              @else
                <p class="mt-2 text-[11px] text-smoke">Jika diminta revisi, perbarui tautan dan kirim ulang.</p>
              @endif
            </div>

            <button type="submit"
                    @disabled(! $detail->bisa_kirim_hasil)
                    class="mt-5 w-full rounded-md bg-olive px-6 py-3.5 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-olive">
              Kirim hasil ke admin <span aria-hidden="true">→</span>
            </button>

            @unless ($detail->bisa_kirim_hasil)
              <p class="mt-3 text-[11px] text-smoke">
                @if (! $detail->sesi_sudah_dimulai)
                  Hasil baru dapat dikirim pada atau setelah tanggal sesi.
                @else
                  Hasil dapat dikirim setelah DP terverifikasi.
                @endif
              </p>
            @endunless
          </form>

          {{-- Pembayaran --}}
          <div class="mt-8 lg:mt-0 lg:pl-6">
            <h3 class="text-base font-medium">Pembayaran</h3>

            <table class="mt-5 w-full text-left text-xs">
              <thead class="bg-linen text-smoke">
                <tr>
                  <th scope="col" class="px-3 py-3 font-normal">Tahap</th>
                  <th scope="col" class="px-3 py-3 font-normal">Bukti</th>
                  <th scope="col" class="px-3 py-3 font-normal">Verifikasi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-stone">
                @foreach ($tahapBayar as $jenis => $label)
                  @php $trx = $detail->pembayaranTahap($jenis); @endphp
                  <tr>
                    <td class="px-3 py-4">{{ $label }}</td>
                    <td class="px-3 py-4">
                      @if ($trx && $trx->path_bukti_transfer)
                        <a href="{{ asset('storage/' . $trx->path_bukti_transfer) }}" target="_blank" rel="noopener noreferrer"
                           class="text-moss underline underline-offset-2 hover:text-ink">
                          Lihat bukti <span aria-hidden="true">↗</span>
                        </a>
                      @else
                        <span class="text-smoke">Belum ada bukti</span>
                      @endif
                    </td>
                    <td class="px-3 py-4">
                      @if ($trx)
                        @php [$labelBayar, $kelasBayar] = $badgeBayar[$trx->status_pembayaran] ?? [ucfirst($trx->status_pembayaran), 'bg-linen text-smoke']; @endphp
                        <span class="block w-full rounded-md px-3 py-2 text-center text-[11px] {{ $kelasBayar }}">{{ $labelBayar }}</span>
                        @if ($trx->status_pembayaran === 'ditolak' && $trx->catatan_penolakan)
                          <p class="mt-2 text-[10px] text-clay">{{ $trx->catatan_penolakan }}</p>
                        @endif
                      @else
                        <span class="text-smoke">—</span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>

            <p class="mt-4 text-[10px] text-smoke">Jika ditolak, status dan alasan admin tampil pada bukti terkait.</p>
          </div>
        </div>
      </section>
    @endif

    <p class="text-[11px] text-smoke">Hasil hanya dapat diserahkan pada atau setelah tanggal sesi. Admin mengirim tautan ke pelanggan setelah pelunasan terverifikasi.</p>
  </main>

</div>
</body>
</html>