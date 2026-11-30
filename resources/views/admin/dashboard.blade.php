<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ringkasan operasional — Ruang Admin T4 Photo</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet" />
  @include('layouts.favicons')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-paper font-sans text-ink antialiased">
<div class="lg:grid lg:min-h-screen lg:grid-cols-[213px_1fr]">

  @include('admin.partials.sidebar')

  <!-- ============ KONTEN ============ -->
  <main class="px-6 py-8 lg:px-8">
    <h1 class="font-serif text-3xl">Ringkasan operasional</h1>

    <!-- Statistik -->
    <section class="mt-14 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik">
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Pesanan bulan ini</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $pesananBulanIni, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Perlu verifikasi</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $perluVerifikasi, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Fotografer aktif</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $fotograferAktif, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Pembayaran terverifikasi</p>
        <p class="mt-5 text-2xl font-semibold text-olive">Rp{{ number_format($pembayaranTerverifikasi, 0, ',', '.') }}</p>
      </div>
    </section>

    <!-- Pesanan terbaru -->
    <section class="mt-5 overflow-hidden rounded-lg border border-stone bg-white" aria-labelledby="judul-terbaru">
      <div class="flex items-center justify-between px-5 py-5">
        <h2 id="judul-terbaru" class="text-lg font-semibold">Pesanan terbaru</h2>
        <a href="{{ Route::has('admin.rekap.index') ? route('admin.rekap.index') : '#' }}" class="text-[11px] hover:text-moss">Lihat semua pesanan <span aria-hidden="true">→</span></a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-xs">
          <thead class="bg-linen text-smoke">
            <tr>
              <th scope="col" class="px-5 py-4 font-normal">Invoice</th>
              <th scope="col" class="px-3 py-4 font-normal">Pelanggan</th>
              <th scope="col" class="px-3 py-4 font-normal">Fotografer</th>
              <th scope="col" class="px-3 py-4 font-normal">Tanggal sesi</th>
              <th scope="col" class="px-5 py-4 font-normal">Status invoice</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone">
            @forelse ($pesananTerbaru as $p)
              @php
                $badgeClass = match ($p->status_invoice) {
                    'lunas'   => 'bg-sage text-moss',
                    'dp'      => 'bg-butter text-bronze',
                    'ditolak' => 'bg-red-100 text-clay',
                    default   => 'bg-linen text-smoke',
                };
                $badgeLabel = match ($p->status_invoice) {
                    'lunas'   => 'Lunas',
                    'dp'      => 'DP Terverifikasi',
                    'ditolak' => 'Ditolak',
                    default   => 'Belum Bayar',
                };
              @endphp
              <tr>
                <td class="px-5 py-5">
                  <a href="{{ Route::has('admin.pembayaran.index') ? route('admin.pembayaran.index') : '#' }}" class="text-moss hover:underline">
                    {{ $p->nomor_invoice }}
                  </a>
                </td>
                <td class="px-3 py-5">{{ $p->pelanggan->nama ?? '-' }}</td>
                <td class="px-3 py-5">{{ $p->fotografer->nama ?? '-' }}</td>
                <td class="px-3 py-5">
                  {{ $p->tanggal_pelaksanaan ? \Carbon\Carbon::parse($p->tanggal_pelaksanaan)->translatedFormat('d M Y') : '-' }}
                </td>
                <td class="px-5 py-4">
                  <span class="block w-[170px] rounded-md px-3 py-2 text-center text-[10px] {{ $badgeClass }}">
                    {{ $badgeLabel }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-5 py-8 text-center text-smoke">Belum ada data pemesanan masuk.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>

</div>
</body>
</html>