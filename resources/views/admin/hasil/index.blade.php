<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pemeriksaan hasil — Ruang Admin T4 Photo</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet" />

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-paper font-sans text-ink antialiased">
<div class="lg:grid lg:min-h-screen lg:grid-cols-[213px_1fr]">

  @include('admin.partials.sidebar')

  <!-- ============ KONTEN ============ -->
  <main class="space-y-5 px-6 py-8 lg:px-8">
    <div class="mb-9 flex items-center justify-between gap-4">
      <h1 class="font-serif text-3xl">Pemeriksaan hasil</h1>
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
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Statistik">
      <div class="rounded-lg bg-olive p-4">
        <p class="text-[10px] text-white/90">Perlu diperiksa</p>
        <p class="mt-5 text-3xl font-semibold text-white">{{ str_pad((string) $perluDiperiksaCount, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Perlu perbaikan</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $perluPerbaikanCount, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg bg-cream p-4">
        <p class="text-[10px] text-smoke">Lunas, siap dikirim</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $siapDikirimCount, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
    </section>

    <!-- Antrean Pemeriksaan -->
    <section class="rounded-lg border border-stone bg-white" aria-labelledby="judul-antrean">
      <form action="{{ route('admin.hasil.index') }}" method="get" class="flex flex-col justify-between gap-3 p-5 sm:flex-row sm:items-center">
        <h2 id="judul-antrean" class="text-sm font-semibold text-moss">Antrean pemeriksaan ({{ $antreanHasil->count() }})</h2>
        <div class="w-full sm:w-64">
          <label for="cari" class="sr-only">Cari</label>
          <input
            id="cari"
            name="cari"
            type="search"
            value="{{ request('cari') }}"
            placeholder="Cari kode / pelanggan…"
            class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
          />
        </div>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[780px] text-left text-xs">
          <thead class="bg-linen text-smoke">
            <tr>
              <th scope="col" class="px-5 py-4 font-normal">Pesanan / pelanggan</th>
              <th scope="col" class="px-5 py-4 font-normal">Fotografer</th>
              <th scope="col" class="px-5 py-4 font-normal">Sesi foto</th>
              <th scope="col" class="px-5 py-4 font-normal">Diserahkan</th>
              <th scope="col" class="px-5 py-4 font-normal">Hasil fotografer</th>
              <th scope="col" class="px-5 py-4 font-normal">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone">
            @forelse ($antreanHasil as $item)
              @php
                $isSelected = $selectedHasil && $selectedHasil->id === $item->id;
              @endphp
              <tr class="{{ $isSelected ? 'bg-mint' : 'hover:bg-mint' }}">
                <td class="px-5 py-4">
                  <p class="font-semibold">{{ $item->nomor_invoice }}</p>
                  <p class="mt-1 text-[11px] text-smoke">{{ $item->pelanggan->nama ?? '-' }}</p>
                </td>
                <td class="px-5 py-4">{{ $item->fotografer->nama ?? '-' }}</td>
                <td class="px-5 py-4 text-smoke">
                  {{ $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->translatedFormat('j M Y') : '-' }}
                </td>
                <td class="px-5 py-4 text-smoke">
                  {{ $item->updated_at ? \Carbon\Carbon::parse($item->updated_at)->translatedFormat('j M · H.i') . ' WIB' : '-' }}
                </td>
                <td class="px-5 py-4">
                  <a href="{{ $item->link_hasil }}" target="_blank" rel="noopener" class="text-moss underline underline-offset-2 hover:text-ink">
                    Buka hasil <span aria-hidden="true">↗</span>
                  </a>
                </td>
                <td class="px-5 py-4">
                  <a href="{{ route('admin.hasil.index', array_filter(['cari' => request('cari'), 'periksa' => $item->id])) }}#periksa" class="hover:text-moss">
                    Periksa <span aria-hidden="true">↓</span>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-5 py-8 text-center text-smoke">Tidak ada tautan hasil foto yang menunggu pemeriksaan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    <!-- Panel Pemeriksaan & Siap Dikirim -->
    <div class="grid gap-5 lg:grid-cols-[1.5fr_1fr]">
      <section id="periksa" class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-periksa">
        @if ($selectedHasil)
          <p class="text-[11px] text-smoke">#{{ str_pad((string) $selectedHasil->id, 5, '0', STR_PAD_LEFT) }} · {{ $selectedHasil->nomor_invoice }}</p>
          <h2 id="judul-periksa" class="mt-3 font-serif text-3xl">{{ $selectedHasil->pelanggan->nama ?? '-' }}</h2>
          <p class="mt-3 inline-block rounded-md bg-leaf px-3 py-1.5 text-[11px] text-moss"><span aria-hidden="true">✓</span> DP terverifikasi</p>
          <p class="mt-4 text-xs leading-relaxed text-smoke">
            {{ $selectedHasil->fotografer->nama ?? '-' }} · {{ $selectedHasil->paketLayanan->nama_paket ?? '-' }}<br />
            Sesi {{ $selectedHasil->tanggal_pelaksanaan ? \Carbon\Carbon::parse($selectedHasil->tanggal_pelaksanaan)->translatedFormat('j F Y') : '-' }}
            · {{ $selectedHasil->updated_at ? \Carbon\Carbon::parse($selectedHasil->updated_at)->translatedFormat('j F Y, H.i') . ' WIB' : '-' }}
          </p>

          <form action="{{ route('admin.hasil.periksa', $selectedHasil->id) }}" method="POST" class="mt-6">
            @csrf
            <input type="hidden" name="cari" value="{{ request('cari') }}">

            <label for="catatan" class="mb-2 block text-[11px] font-medium">Catatan pemeriksaan</label>
            <textarea
              id="catatan"
              name="catatan"
              rows="3"
              placeholder="Tulis catatan. Wajib diisi jika meminta perbaikan hasil."
              class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
            >{{ old('catatan') }}</textarea>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row">
              <button type="submit" name="aksi" value="perbaikan" class="rounded-md border border-stone bg-white px-6 py-3 text-left text-xs transition hover:bg-linen focus:outline-none focus-visible:ring-2 focus-visible:ring-moss sm:w-44">
                Minta perbaikan
              </button>
              <button type="submit" name="aksi" value="sesuai" class="flex-1 rounded-md bg-olive px-6 py-3 text-left text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">
                Hasil sesuai, tagih pelunasan
              </button>
            </div>
          </form>
        @else
          <p class="text-xs text-smoke">Pilih salah satu antrean hasil di atas untuk melakukan pemeriksaan.</p>
        @endif
      </section>

      <section class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-kirim">
        <h2 id="judul-kirim" class="font-serif text-2xl">Siap dikirim ke pelanggan</h2>

        @if ($siapDikirim)
          <p class="mt-4 inline-block rounded-md bg-leaf px-3 py-1.5 text-[11px] text-moss"><span aria-hidden="true">✓</span> Lunas</p>
          <p class="mt-6 text-xs font-semibold">#{{ str_pad((string) $siapDikirim->id, 5, '0', STR_PAD_LEFT) }} · {{ $siapDikirim->nomor_invoice }}</p>
          <p class="mt-3 text-xs leading-relaxed text-smoke">
            {{ $siapDikirim->pelanggan->nama ?? '-' }} · {{ $siapDikirim->fotografer->nama ?? '-' }}<br />
            {{ $siapDikirim->paketLayanan->nama_paket ?? '-' }} · Total Rp{{ number_format((float) $siapDikirim->total_harga, 0, ',', '.') }}
          </p>
          <p class="mt-5 border-t border-stone pt-5 text-xs leading-relaxed text-smoke">
            Hasil telah diperiksa dan seluruh pembayaran sudah terverifikasi. Tautan dapat dikirim oleh admin kepada pelanggan.
          </p>
          <form action="{{ route('admin.hasil.kirim', $siapDikirim->id) }}" method="POST" class="mt-5">
            @csrf
            <button type="submit" class="w-full rounded-md bg-olive px-6 py-3 text-left text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">
              Kirim hasil ke pelanggan <span aria-hidden="true">→</span>
            </button>
          </form>
        @else
          <p class="mt-5 text-xs leading-relaxed text-smoke">Belum ada pesanan berstatus lunas yang menunggu pengiriman tautan hasil ke pelanggan.</p>
        @endif
      </section>
    </div>

    <!-- Alur Pengiriman Hasil -->
    <section class="rounded-lg bg-linen p-6" aria-labelledby="judul-alur">
      <h2 id="judul-alur" class="text-lg font-medium">Alur pengiriman hasil</h2>
      <ol class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-smoke">
        <li>Periksa hasil fotografer</li>
        <li aria-hidden="true">→</li>
        <li>Tagih &amp; verifikasi pelunasan</li>
        <li aria-hidden="true">→</li>
        <li>Kirim hasil ke pelanggan</li>
      </ol>
      <p class="mt-4 text-[11px] text-smoke">Tautan hasil hanya ditampilkan ke pelanggan setelah pembayaran lunas dan admin mengirimkannya.</p>
    </section>

  </main>

</div>
</body>
</html>