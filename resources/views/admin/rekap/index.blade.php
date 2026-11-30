<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rekap transaksi — Ruang Admin T4 Photo</title>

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
  <main class="space-y-5 px-6 py-8 lg:px-8">
    <div class="mb-9 flex items-center justify-between gap-4">
      <h1 class="font-serif text-3xl">Rekap transaksi</h1>
    </div>

    <!-- Statistik Pendapatan -->
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Statistik">
      <div class="rounded-lg bg-olive p-4">
        <p class="text-[10px] text-white/90">Total pendapatan</p>
        <p class="mt-5 text-2xl md:text-3xl font-semibold text-white">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Pendapatan DP</p>
        <p class="mt-5 text-2xl md:text-3xl font-semibold text-olive">Rp{{ number_format($totalDpTerverifikasi, 0, ',', '.') }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Pendapatan pelunasan</p>
        <p class="mt-5 text-2xl md:text-3xl font-semibold text-olive">Rp{{ number_format($totalPelunasanTerverifikasi, 0, ',', '.') }}</p>
      </div>
    </section>

    <!-- Filter -->
    <form action="{{ route('admin.rekap.index') }}" method="get" class="rounded-lg border border-stone bg-white p-4">
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_1fr_1fr_auto] lg:items-end">
        <div>
          <label for="bulan" class="mb-2 block text-[11px] font-medium">Pilih bulan</label>
          <input
            type="month"
            id="bulan"
            name="bulan"
            value="{{ request('bulan') }}"
            class="w-full rounded-md border border-stone bg-paper px-3 py-2.5 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
          />
        </div>
        <div>
          <label for="tanggal_mulai" class="mb-2 block text-[11px] font-medium">Dari tanggal</label>
          <input
            type="date"
            id="tanggal_mulai"
            name="tanggal_mulai"
            value="{{ request('tanggal_mulai') }}"
            class="w-full rounded-md border border-stone bg-paper px-3 py-2.5 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
          />
        </div>
        <div>
          <label for="tanggal_selesai" class="mb-2 block text-[11px] font-medium">Sampai tanggal</label>
          <input
            type="date"
            id="tanggal_selesai"
            name="tanggal_selesai"
            value="{{ request('tanggal_selesai') }}"
            class="w-full rounded-md border border-stone bg-paper px-3 py-2.5 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
          />
        </div>
        <div>
          <label for="fotografer_id" class="mb-2 block text-[11px] font-medium">Fotografer</label>
          <select id="fotografer_id" name="fotografer_id" class="w-full rounded-md border border-stone bg-paper px-3 py-2.5 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive">
            <option value="">Semua fotografer</option>
            @foreach ($fotograferList as $fg)
              <option value="{{ $fg->id }}" @selected((string) request('fotografer_id') === (string) $fg->id)>{{ $fg->nama }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="status_booking" class="mb-2 block text-[11px] font-medium">Status booking</label>
          <select id="status_booking" name="status_booking" class="w-full rounded-md border border-stone bg-paper px-3 py-2.5 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive">
            <option value="">Semua status</option>
            <option value="menunggu" @selected(request('status_booking') === 'menunggu')>menunggu</option>
            <option value="aktif" @selected(request('status_booking') === 'aktif')>aktif</option>
            <option value="selesai" @selected(request('status_booking') === 'selesai')>selesai</option>
            <option value="ditolak" @selected(request('status_booking') === 'ditolak')>ditolak</option>
          </select>
        </div>
        <div class="flex items-center gap-2">
          <button type="submit" class="rounded-md bg-olive px-5 py-2.5 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">
            Terapkan
          </button>
          @if (request()->hasAny(['bulan', 'tanggal_mulai', 'tanggal_selesai', 'fotografer_id', 'status_booking']))
            <a href="{{ route('admin.rekap.index') }}" class="rounded-md border border-stone bg-paper px-4 py-2.5 text-xs text-smoke transition hover:bg-linen">
              Reset
            </a>
          @endif
        </div>
      </div>
    </form>

    <!-- Tabel Rincian Pendapatan -->
    <section class="rounded-lg border border-stone bg-white" aria-labelledby="judul-rincian">
      <div class="p-5">
        <h2 id="judul-rincian" class="text-xl font-medium">Rincian pendapatan</h2>
        <p class="mt-2 text-[11px] text-smoke">{{ $labelPeriode }} · {{ $pemesanans->count() }} pemesanan</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left text-xs">
          <thead class="bg-linen text-smoke">
            <tr>
              <th scope="col" class="px-5 py-4 font-normal">Pesanan / pelanggan</th>
              <th scope="col" class="px-3 py-4 font-normal">Fotografer / paket</th>
              <th scope="col" class="px-3 py-4 font-normal">Tanggal</th>
              <th scope="col" class="px-3 py-4 text-right font-normal">DP</th>
              <th scope="col" class="px-3 py-4 text-right font-normal">Pelunasan</th>
              <th scope="col" class="px-3 py-4 text-right font-normal">Total pendapatan</th>
              <th scope="col" class="px-5 py-4 font-normal">Status booking</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone">
            @forelse ($pemesanans as $item)
              @php
                $badgeClass = match ($item->status_booking) {
                    'selesai' => 'bg-leaf text-moss',
                    'aktif' => 'bg-sky text-navy',
                    'ditolak' => 'bg-red-50 text-clay',
                    default => 'bg-butter text-bronze',
                };
              @endphp
              <tr class="hover:bg-mint">
                <td class="px-5 py-4">
                  <p class="font-semibold">{{ $item->nomor_invoice }}</p>
                  <p class="mt-1">{{ $item->pelanggan->nama ?? '-' }}</p>
                  <p class="mt-1 text-[10px] text-smoke">Harga paket Rp{{ number_format((float) $item->total_harga, 0, ',', '.') }}</p>
                </td>
                <td class="px-3 py-4">
                  <p>{{ $item->fotografer->nama ?? '-' }}</p>
                  <p class="mt-1 text-[11px] text-smoke">{{ $item->paketLayanan->nama_paket ?? '-' }}</p>
                </td>
                <td class="px-3 py-4 text-smoke">
                  {{ $item->tanggal_pemesanan ? \Carbon\Carbon::parse($item->tanggal_pemesanan)->translatedFormat('j M Y') : '-' }}
                </td>
                <td class="px-3 py-4 text-right font-medium">Rp{{ number_format($item->dp_terverifikasi, 0, ',', '.') }}</td>
                <td class="px-3 py-4 text-right font-medium">Rp{{ number_format($item->pelunasan_terverifikasi, 0, ',', '.') }}</td>
                <td class="px-3 py-4 text-right font-medium text-moss">Rp{{ number_format($item->total_terverifikasi, 0, ',', '.') }}</td>
                <td class="px-5 py-4">
                  <span class="block w-[88px] text-center rounded-md {{ $badgeClass }} px-3 py-2 text-[11px]">{{ $item->status_booking }}</span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-5 py-8 text-center text-smoke">Tidak ada data transaksi untuk filter yang dipilih.</td>
              </tr>
            @endforelse
          </tbody>
          <tfoot class="bg-paper text-xs font-medium">
            <tr>
              <th scope="row" colspan="3" class="px-5 py-4 text-left">Total pendapatan periode ini</th>
              <td class="px-3 py-4 text-right text-moss">Rp{{ number_format($totalDpTerverifikasi, 0, ',', '.') }}</td>
              <td class="px-3 py-4 text-right text-moss">Rp{{ number_format($totalPelunasanTerverifikasi, 0, ',', '.') }}</td>
              <td class="px-3 py-4 text-right">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </section>

  </main>

</div>
</body>
</html>