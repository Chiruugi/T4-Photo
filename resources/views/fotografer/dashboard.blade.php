<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Riwayat layanan — Ruang Fotografer T4 Photo</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet" />
  @include('layouts.favicons')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-paper font-sans text-ink antialiased">
<div class="lg:grid lg:min-h-screen lg:grid-cols-[213px_1fr]">

  <!-- ============ SIDEBAR FOTOGRAFER ============ -->
  @include('fotografer.partials.sidebar')

  <!-- ============ KONTEN ============ -->
  <main class="space-y-5 px-6 py-8 lg:px-8">
    <div class="mb-8 flex items-start justify-between gap-4">
      <div>
        <h1 class="font-serif text-3xl">Riwayat layanan</h1>
        <p class="mt-3 text-xs text-smoke">Lihat riwayat permintaan dan layanan Anda dalam satu daftar.</p>
      </div>
    </div>

    {{-- Statistik --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Statistik">
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Permintaan baru</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $statistik['permintaan_baru'], 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Pesanan aktif</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $statistik['pesanan_aktif'], 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Hasil belum diinput</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $statistik['menunggu_hasil'], 2, '0', STR_PAD_LEFT) }}</p>
      </div>
    </section>

    {{-- Form Filter --}}
    <form action="{{ route('fotografer.dashboard') }}" method="get" class="grid gap-4 px-4 py-2 md:grid-cols-[1.6fr_1fr_1fr_auto] md:items-center" role="search">
      @if (request()->filled('status'))
        <input type="hidden" name="status" value="{{ request('status') }}" />
      @endif

      <label class="sr-only" for="q">Cari</label>
      <input
        id="q"
        name="q"
        type="search"
        value="{{ request('q') }}"
        placeholder="Cari kode / nama pelanggan…"
        class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
      />

      <label class="sr-only" for="periode">Periode</label>
      <select
        id="periode"
        name="periode"
        class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
      >
        <option value="">Semua periode</option>
        @foreach ($periodeTersedia as $periode)
          <option value="{{ $periode['value'] }}" @selected(request('periode') === $periode['value'])>
            {{ $periode['label'] }}
          </option>
        @endforeach
      </select>

      <label class="sr-only" for="paket">Paket</label>
      <select
        id="paket"
        name="paket"
        class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
      >
        <option value="">Semua paket</option>
        @foreach ($daftarPaket as $paket)
          <option value="{{ $paket->id }}" @selected((string) request('paket') === (string) $paket->id)>
            {{ $paket->nama_paket }}
          </option>
        @endforeach
      </select>

      <button
        type="submit"
        class="rounded-md bg-olive px-6 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2 md:min-w-[125px] md:text-left"
      >
        Terapkan
      </button>
    </form>

    {{-- Daftar Riwayat Layanan --}}
    <section class="rounded-lg border border-stone bg-white" aria-label="Riwayat layanan">
      @php $statusAktif = request('status'); @endphp
      <nav class="flex flex-wrap items-center gap-2 p-5" aria-label="Filter status">
        <a
          href="{{ route('fotografer.dashboard', request()->except('status', 'page', 'detail')) }}"
          aria-current="{{ blank($statusAktif) ? 'true' : 'false' }}"
          class="rounded-md px-6 py-2.5 text-xs {{ blank($statusAktif) ? 'bg-olive text-white' : 'text-smoke hover:bg-linen' }}"
        >
          Semua
        </a>
        <a
          href="{{ route('fotografer.dashboard', array_merge(request()->except('page', 'detail'), ['status' => 'selesai'])) }}"
          aria-current="{{ $statusAktif === 'selesai' ? 'true' : 'false' }}"
          class="rounded-md px-6 py-2.5 text-xs {{ $statusAktif === 'selesai' ? 'bg-olive text-white' : 'text-smoke hover:bg-linen' }}"
        >
          Selesai ({{ $statistik['selesai_count'] }})
        </a>
        <a
          href="{{ route('fotografer.dashboard', array_merge(request()->except('page', 'detail'), ['status' => 'ditolak'])) }}"
          aria-current="{{ $statusAktif === 'ditolak' ? 'true' : 'false' }}"
          class="rounded-md px-6 py-2.5 text-xs {{ $statusAktif === 'ditolak' ? 'bg-olive text-white' : 'text-smoke hover:bg-linen' }}"
        >
          Ditolak ({{ $statistik['ditolak_count'] }})
        </a>
      </nav>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[820px] text-left text-xs">
          <thead class="bg-linen text-smoke">
            <tr>
              <th scope="col" class="px-5 py-4 font-normal">Pelanggan / kode</th>
              <th scope="col" class="px-3 py-4 font-normal">Paket</th>
              <th scope="col" class="px-3 py-4 font-normal">Tanggal sesi</th>
              <th scope="col" class="px-3 py-4 font-normal">Selesai pada</th>
              <th scope="col" class="px-3 py-4 font-normal">Status</th>
              <th scope="col" class="px-3 py-4 font-normal">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone">
            @forelse ($riwayat as $item)
              @php
                $isSelected = $detailPesanan && $detailPesanan->id === $item->id;
                $waktuSesi = optional($item->tanggal_pelaksanaan)->timezone('Asia/Jakarta');
                $waktuUpdate = $item->status_booking === 'selesai'
                    ? optional($item->updated_at)->timezone('Asia/Jakarta')?->format('d M Y')
                    : '—';
              @endphp
              <tr class="{{ $isSelected ? 'bg-mint' : 'hover:bg-mint' }}">
                <td class="px-5 py-4">
                  <p class="font-medium">{{ $item->pelanggan->nama ?? 'Pelanggan' }}</p>
                  <p class="mt-1 text-[10px] text-smoke">{{ $item->nomor_invoice }}</p>
                </td>
                <td class="px-3 py-4">{{ $item->paketLayanan->nama_paket ?? '-' }}</td>
                <td class="px-3 py-4 text-smoke">
                  {{ $waktuSesi ? $waktuSesi->format('d M Y · H.i') . ' WIB' : '-' }}
                </td>
                <td class="px-3 py-4 text-smoke">{{ $waktuUpdate }}</td>
                <td class="px-3 py-4">
                  @if ($item->status_booking === 'selesai')
                    <span class="block w-[96px] rounded-md bg-leaf px-3 py-2 text-center text-[11px] text-moss">Selesai</span>
                  @elseif ($item->status_booking === 'aktif')
                    <span class="block w-[96px] rounded-md bg-leaf px-3 py-2 text-center text-[11px] text-moss">Aktif</span>
                  @elseif ($item->status_booking === 'ditolak')
                    <span class="block w-[96px] rounded-md bg-linen px-3 py-2 text-center text-[11px] text-clay">Ditolak</span>
                  @else
                    <span class="block w-[96px] rounded-md bg-butter px-3 py-2 text-center text-[11px] text-bronze">Menunggu</span>
                  @endif
                </td>
                <td class="px-3 py-4">
                  <a
                    href="{{ route('fotografer.dashboard', array_merge(request()->query(), ['detail' => $item->id])) }}#detail"
                    class="hover:text-moss"
                  >
                    Detail <span aria-hidden="true">↓</span>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-5 py-8 text-center text-smoke">Belum ada riwayat layanan yang sesuai.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="flex flex-col justify-between gap-2 px-5 py-4 text-[10px] text-smoke sm:flex-row">
        <p>
          Menampilkan {{ $riwayat->firstItem() ?? 0 }}–{{ $riwayat->lastItem() ?? 0 }} dari {{ $riwayat->total() }} riwayat layanan
        </p>

        @if ($riwayat->hasPages())
          <div class="flex items-center gap-3">
            @if ($riwayat->onFirstPage())
              <span class="text-smoke/40">← Sebelumnya</span>
            @else
              <a href="{{ $riwayat->previousPageUrl() }}" class="text-ink hover:text-moss">← Sebelumnya</a>
            @endif

            @if ($riwayat->hasMorePages())
              <a href="{{ $riwayat->nextPageUrl() }}" class="text-ink hover:text-moss">Selanjutnya →</a>
            @else
              <span class="text-smoke/40">Selanjutnya →</span>
            @endif
          </div>
        @endif
      </div>
    </section>

    {{-- Detail Layanan Terpilih --}}
    @if ($detailPesanan)
      @php
        $detailWaktu = optional($detailPesanan->tanggal_pelaksanaan)->timezone('Asia/Jakarta');
      @endphp
      <section id="detail" class="rounded-lg border border-stone bg-white p-5" aria-labelledby="judul-detail">
        <div class="flex items-start justify-between gap-4">
          <div>
            <p class="text-[11px] text-smoke">{{ $detailPesanan->nomor_invoice }}</p>
            <h2 id="judul-detail" class="mt-2 font-serif text-2xl">{{ $detailPesanan->pelanggan->nama ?? 'Pelanggan' }}</h2>
          </div>

          @if ($detailPesanan->status_booking === 'selesai')
            <span class="rounded-md bg-leaf px-6 py-2 text-[11px] text-moss"><span aria-hidden="true">✓</span> Selesai</span>
          @elseif ($detailPesanan->status_booking === 'aktif')
            <span class="rounded-md bg-leaf px-6 py-2 text-[11px] text-moss">Aktif</span>
          @elseif ($detailPesanan->status_booking === 'ditolak')
            <span class="rounded-md bg-linen px-6 py-2 text-[11px] text-clay">Ditolak</span>
          @else
            <span class="rounded-md bg-butter px-6 py-2 text-[11px] text-bronze">Menunggu</span>
          @endif
        </div>

        <dl class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          <div>
            <dt class="text-[10px] text-smoke">Paket &amp; durasi</dt>
            <dd class="mt-2 text-xs font-medium">
              {{ $detailPesanan->paketLayanan->nama_paket ?? '-' }} · {{ $detailPesanan->paketLayanan->durasi_jam ?? 0 }} jam
            </dd>
          </div>
          <div>
            <dt class="text-[10px] text-smoke">Jumlah hasil edit</dt>
            <dd class="mt-2 text-xs font-medium">{{ $detailPesanan->paketLayanan->jumlah_foto_edit ?? 0 }} foto</dd>
          </div>
          <div>
            <dt class="text-[10px] text-smoke">Tanggal &amp; jam sesi</dt>
            <dd class="mt-2 text-xs font-medium">
              {{ $detailWaktu ? $detailWaktu->format('d M Y · H.i') . ' WIB' : '-' }}
            </dd>
          </div>
          <div>
            <dt class="text-[10px] text-smoke">Total layanan</dt>
            <dd class="mt-2 text-xs font-medium">Rp{{ number_format((float) $detailPesanan->total_harga, 0, ',', '.') }}</dd>
          </div>
        </dl>

        <p class="mt-6 text-[11px] leading-relaxed text-smoke">
          Lokasi sesi: {{ $detailPesanan->lokasi_rencana }} · Status pembayaran: <span class="capitalize">{{ str_replace('_', ' ', $detailPesanan->status_invoice) }}</span>
          @if ($detailPesanan->link_hasil)
            <br />Tautan hasil: <a href="{{ $detailPesanan->link_hasil }}" target="_blank" rel="noopener noreferrer" class="text-olive underline">{{ $detailPesanan->link_hasil }}</a>
          @endif
          @if ($detailPesanan->status_booking === 'ditolak' && $detailPesanan->alasan_penolakan)
            <br />Alasan penolakan: {{ $detailPesanan->alasan_penolakan }}
          @endif
        </p>
      </section>
    @endif

    <p class="text-[11px] text-smoke">
      Riwayat ini hanya menampilkan permintaan dan layanan milik {{ auth()->user()->nama }}.
    </p>
  </main>

</div>
</body>
</html>