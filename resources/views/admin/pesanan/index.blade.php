<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Semua pesanan — Ruang Admin T4 Photo</title>
  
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
      <h1 class="font-serif text-3xl">Semua pesanan</h1>
    </div>

    @if (session('success'))
      <div class="rounded-md border border-stone bg-sage px-4 py-3 text-xs text-moss">
        {{ session('success') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="rounded-md border border-clay/30 bg-red-50 px-4 py-3 text-xs text-clay">
        <ul class="list-disc pl-4 space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <!-- Statistik -->
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik">
      <div class="rounded-lg bg-olive p-4">
        <p class="text-[10px] text-white/90">Total pesanan</p>
        <p class="mt-5 text-3xl font-semibold text-white">{{ str_pad((string) $totalPesanan, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">menunggu</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $jumlahMenunggu, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">aktif</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $jumlahAktif, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">selesai</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $jumlahSelesai, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
    </section>

    <!-- Filter & Pencarian -->
    <form action="{{ route('admin.pemesanan.index') }}" method="get" class="rounded-lg border border-stone bg-white p-4" role="search">
      <div class="grid gap-4 md:grid-cols-[1.6fr_1fr_1fr_1fr_auto] md:items-end">
        <div>
          <label for="q" class="mb-2 block text-[11px] font-medium">Pencarian</label>
          <input
            id="q"
            name="q"
            type="search"
            value="{{ request('q') }}"
            placeholder="Cari invoice / nama pelanggan…"
            class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
          />
        </div>
        <div>
          <label for="status" class="mb-2 block text-[11px] font-medium">Status booking</label>
          <select id="status" name="status" class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive">
            <option value="semua" @selected(request('status', 'semua') === 'semua')>Semua status</option>
            <option value="menunggu" @selected(request('status') === 'menunggu')>menunggu</option>
            <option value="aktif" @selected(request('status') === 'aktif')>aktif</option>
            <option value="selesai" @selected(request('status') === 'selesai')>selesai</option>
            <option value="ditolak" @selected(request('status') === 'ditolak')>ditolak</option>
          </select>
        </div>
        <div>
          <label for="fotografer" class="mb-2 block text-[11px] font-medium">Fotografer</label>
          <select id="fotografer" name="fotografer" class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive">
            <option value="semua" @selected(request('fotografer', 'semua') === 'semua')>Semua fotografer</option>
            @foreach ($daftarFotografer as $fg)
              <option value="{{ $fg->id }}" @selected((string) request('fotografer') === (string) $fg->id)>{{ $fg->nama }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="periode" class="mb-2 block text-[11px] font-medium">Periode pemesanan</label>
          <input
            id="periode"
            name="periode"
            type="month"
            value="{{ request('periode') }}"
            class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
          />
        </div>
        <button type="submit" class="rounded-md bg-olive px-5 py-3 text-xs text-white transition hover:bg-moss">
          Filter
        </button>
      </div>
    </form>

    <!-- Daftar Pemesanan -->
    <section class="rounded-lg border border-stone bg-white" aria-labelledby="judul-daftar">
      <div class="flex items-center justify-between gap-4 p-5">
        <h2 id="judul-daftar" class="font-serif text-2xl">Daftar pemesanan</h2>
        <form action="{{ route('admin.pemesanan.index') }}" method="get" class="w-48">
          @foreach (request()->except(['urut', 'page']) as $key => $val)
            @if (!is_null($val) && $val !== '')
              <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endif
          @endforeach
          <label for="urut" class="sr-only">Urutkan</label>
          <select id="urut" name="urut" onchange="this.form.submit()" class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive">
            <option value="terbaru" @selected(request('urut', 'terbaru') === 'terbaru')>Urutkan: Terbaru</option>
            <option value="terlama" @selected(request('urut') === 'terlama')>Urutkan: Terlama</option>
          </select>
        </form>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[860px] text-left text-xs">
          <thead class="bg-linen text-smoke">
            <tr>
              <th scope="col" class="px-5 py-4 font-normal">Invoice / pelanggan</th>
              <th scope="col" class="px-3 py-4 font-normal">Fotografer</th>
              <th scope="col" class="px-3 py-4 font-normal">Paket</th>
              <th scope="col" class="px-3 py-4 font-normal">Tanggal sesi</th>
              <th scope="col" class="px-3 py-4 font-normal">Nilai layanan</th>
              <th scope="col" class="px-3 py-4 font-normal">Status</th>
              <th scope="col" class="px-3 py-4 font-normal">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone">
            @forelse ($pemesananList as $p)
              @php
                $isSelected = $selectedPemesanan && $selectedPemesanan->id === $p->id;
                $badgeStyle = match ($p->status_booking) {
                    'menunggu' => 'bg-butter text-bronze',
                    'aktif'    => 'bg-leaf text-moss',
                    'selesai'  => 'bg-sage text-moss',
                    'ditolak'  => 'bg-red-100 text-clay',
                    default    => 'bg-linen text-smoke',
                };
              @endphp
              <tr class="{{ $isSelected ? 'bg-mint' : 'hover:bg-mint' }}">
                <td class="px-5 py-4">
                  <p class="font-semibold">{{ $p->nomor_invoice }}</p>
                  <p class="mt-1 text-smoke">{{ $p->pelanggan->nama ?? '-' }}</p>
                </td>
                <td class="px-5 py-4 text-smoke">{{ $p->fotografer->nama ?? '-' }}</td>
                <td class="px-5 py-4 text-smoke">{{ $p->paketLayanan->nama_paket ?? '-' }}</td>
                <td class="px-5 py-4 text-smoke">
                  {{ $p->tanggal_pelaksanaan ? \Carbon\Carbon::parse($p->tanggal_pelaksanaan)->translatedFormat('d M Y') : '-' }}
                </td>
                <td class="px-5 py-4 font-semibold">Rp{{ number_format((float) $p->total_harga, 0, ',', '.') }}</td>
                <td class="px-5 py-4">
                  <span class="block w-[148px] rounded-md px-3 py-2 text-center text-[11px] {{ $badgeStyle }}">
                    {{ $p->status_booking }}
                  </span>
                </td>
                <td class="px-5 py-4">
                  <a href="{{ route('admin.pemesanan.index', array_merge(request()->except('edit'), ['edit' => $p->id])) }}#edit" class="hover:text-moss">
                    Edit <span aria-hidden="true">↓</span>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-5 py-8 text-center text-smoke">Tidak ada data pemesanan yang sesuai.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="flex flex-col justify-between gap-2 px-5 py-4 text-[10px] text-smoke sm:flex-row sm:items-center">
        <p>
          Menampilkan {{ $pemesananList->firstItem() ?? 0 }}–{{ $pemesananList->lastItem() ?? 0 }} dari {{ $pemesananList->total() }} pesanan
        </p>
        <div class="flex items-center gap-4">
          @if ($pemesananList->currentPage() > 1)
            <a
              href="{{ route('admin.pemesanan.index', array_merge(request()->except('page'), ['page' => $pemesananList->currentPage() - 1])) }}"
              class="hover:text-moss"
            >
              ← Sebelumnya
            </a>
          @endif
          <span>Halaman {{ $pemesananList->currentPage() }} dari {{ max(1, $pemesananList->lastPage()) }}</span>
          @if ($pemesananList->hasMorePages())
            <a
              href="{{ $pemesananList->appends(request()->except('page'))->nextPageUrl() }}"
              class="hover:text-moss">
              Berikutnya →
            </a>
          @endif
        </div>
      </div>
    </section>

    <!-- Panel Edit Pemesanan -->
    @if ($selectedPemesanan)
      <section id="edit" class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-edit">
        <h2 id="judul-edit" class="text-xl font-medium">Edit pemesanan · {{ $selectedPemesanan->nomor_invoice }}</h2>
        <p class="mt-4 text-xs text-smoke">
          {{ $selectedPemesanan->pelanggan->nama ?? '-' }}
          · {{ $selectedPemesanan->paketLayanan->nama_paket ?? '-' }}
          · {{ $selectedPemesanan->fotografer->nama ?? '-' }}
          @if ($selectedPemesanan->tanggal_pelaksanaan)
            · {{ \Carbon\Carbon::parse($selectedPemesanan->tanggal_pelaksanaan)->translatedFormat('H.i') }} WIB
          @endif
        </p>

        <form action="{{ route('admin.pemesanan.update', $selectedPemesanan->id) }}" method="POST" class="mt-5 grid gap-5 lg:grid-cols-[1.6fr_1fr_auto] lg:items-end">
          @csrf
          @method('PUT')

          <fieldset>
            <legend class="mb-2 text-[11px] font-medium">Status booking</legend>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
              @foreach (['menunggu', 'aktif', 'selesai', 'ditolak'] as $st)
                <label class="cursor-pointer">
                  <input
                    type="radio"
                    name="status_booking"
                    value="{{ $st }}"
                    class="peer sr-only"
                    @checked(old('status_booking', $selectedPemesanan->status_booking) === $st)
                  />
                  <span class="block rounded-md border border-stone bg-white px-6 py-3 text-center text-xs transition hover:bg-linen peer-checked:border-olive peer-checked:bg-olive peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-moss">
                    {{ $st }}
                  </span>
                </label>
              @endforeach
            </div>
          </fieldset>

          <div>
            <label for="tgl" class="mb-2 block text-[11px] font-medium">Tanggal sesi</label>
            <input
              id="tgl"
              name="tanggal_pelaksanaan"
              type="date"
              value="{{ old('tanggal_pelaksanaan', $selectedPemesanan->tanggal_pelaksanaan ? \Carbon\Carbon::parse($selectedPemesanan->tanggal_pelaksanaan)->format('Y-m-d') : '') }}"
              class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
            />
          </div>

          <button type="submit" class="rounded-md bg-olive px-6 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus:visible:ring-moss focus-visible:ring-offset-2">
            Simpan perubahan
          </button>
        </form>
      </section>
    @endif

  </main>

</div>
</body>
</html>