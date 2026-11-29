<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Verifikasi pembayaran — Ruang Admin T4 Photo</title>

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
      <h1 class="font-serif text-3xl">Verifikasi pembayaran</h1>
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
        <p class="text-[10px] text-white/90">Total perlu diverifikasi</p>
        <p class="mt-5 text-3xl font-semibold text-white">{{ str_pad((string) $totalMenunggu, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg border border-stone bg-white p-4">
        <p class="text-[10px] text-ink/80">DP perlu diverifikasi</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $dpMenunggu, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
      <div class="rounded-lg border border-stone bg-white p-4">
        <p class="text-[10px] text-ink/80">Pelunasan perlu diverifikasi</p>
        <p class="mt-5 text-3xl font-semibold text-olive">{{ str_pad((string) $pelunasanMenunggu, 2, '0', STR_PAD_LEFT) }}</p>
      </div>
    </section>

    <!-- Antrean Verifikasi -->
    <section class="rounded-lg border border-stone bg-white" aria-labelledby="judul-antrean">
      <div class="p-5">
        <form action="{{ route('admin.pembayaran.index') }}" method="get" class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
          <input type="hidden" name="jenis" value="{{ $jenisFilter }}">
          <h2 id="judul-antrean" class="text-xl font-medium">Antrean verifikasi</h2>
          <div class="w-full sm:w-72">
            <label for="cari" class="sr-only">Cari</label>
            <input
              id="cari"
              name="cari"
              type="search"
              value="{{ request('cari') }}"
              placeholder="Cari kode pesanan atau nama…"
              class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
            />
          </div>
        </form>

        <nav class="mt-3 flex flex-wrap gap-3" aria-label="Filter jenis">
          <a
            href="{{ route('admin.pembayaran.index', array_filter(['cari' => request('cari')])) }}"
            @if($jenisFilter === 'semua') aria-current="true" @endif
            class="rounded-md border px-5 py-2.5 text-xs {{ $jenisFilter === 'semua' ? 'border-olive bg-olive text-white' : 'border-stone bg-paper hover:bg-linen' }}"
          >
            Semua ({{ $totalMenunggu }})
          </a>
          <a
            href="{{ route('admin.pembayaran.index', array_filter(['jenis' => 'dp', 'cari' => request('cari')])) }}"
            @if($jenisFilter === 'dp') aria-current="true" @endif
            class="rounded-md border px-5 py-2.5 text-xs {{ $jenisFilter === 'dp' ? 'border-olive bg-olive text-white' : 'border-stone bg-paper hover:bg-linen' }}"
          >
            DP ({{ $dpMenunggu }})
          </a>
          <a
            href="{{ route('admin.pembayaran.index', array_filter(['jenis' => 'pelunasan', 'cari' => request('cari')])) }}"
            @if($jenisFilter === 'pelunasan') aria-current="true" @endif
            class="rounded-md border px-5 py-2.5 text-xs {{ $jenisFilter === 'pelunasan' ? 'border-olive bg-olive text-white' : 'border-stone bg-paper hover:bg-linen' }}"
          >
            Pelunasan ({{ $pelunasanMenunggu }})
          </a>
        </nav>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[800px] text-left text-xs">
          <thead class="bg-linen text-smoke">
            <tr>
              <th scope="col" class="px-5 py-4 font-normal">Pesanan / pelanggan</th>
              <th scope="col" class="px-5 py-4 font-normal">Jenis</th>
              <th scope="col" class="px-5 py-4 font-normal">Diunggah</th>
              <th scope="col" class="px-5 py-4 font-normal">Nominal</th>
              <th scope="col" class="px-5 py-4 font-normal">Bukti pembayaran</th>
              <th scope="col" class="px-5 py-4 font-normal">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone">
            @forelse ($antrean as $t)
              @php
                $isSelected = $selectedTransaksi && $selectedTransaksi->id === $t->id;
                $buktiUrl = $t->path_bukti_transfer
                    ? (\Illuminate\Support\Str::startsWith($t->path_bukti_transfer, ['http://', 'https://'])
                        ? $t->path_bukti_transfer
                        : \Illuminate\Support\Facades\Storage::url($t->path_bukti_transfer))
                    : null;
              @endphp
              <tr class="{{ $isSelected ? 'bg-mint' : 'hover:bg-mint' }}">
                <td class="px-5 py-4">
                  <p class="font-semibold">{{ $t->pemesanan->nomor_invoice ?? '-' }}</p>
                  <p class="mt-1 text-[11px] text-smoke">{{ $t->pemesanan->pelanggan->nama ?? '-' }}</p>
                </td>
                <td class="px-5 py-4">{{ $t->jenis_pembayaran === 'dp' ? 'DP' : 'Pelunasan' }}</td>
                <td class="px-5 py-4 text-smoke">
                  {{ $t->created_at ? \Carbon\Carbon::parse($t->created_at)->translatedFormat('j M · H.i') . ' WIB' : '-' }}
                </td>
                <td class="px-5 py-4 font-medium">Rp{{ number_format((float) $t->total_bayar, 0, ',', '.') }}</td>
                <td class="px-5 py-4">
                  @if ($buktiUrl)
                    <a href="{{ $buktiUrl }}" target="_blank" rel="noopener" class="text-moss underline underline-offset-2 hover:text-ink">
                      Buka bukti <span aria-hidden="true">↗</span>
                    </a>
                  @else
                    <span class="text-smoke">-</span>
                  @endif
                </td>
                <td class="px-5 py-4">
                  <a
                    href="{{ route('admin.pembayaran.index', array_filter(['jenis' => $jenisFilter, 'cari' => request('cari'), 'periksa' => $t->id])) }}#periksa"
                    class="text-moss underline underline-offset-2 hover:text-ink"
                  >
                    Periksa <span aria-hidden="true">↓</span>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-5 py-8 text-center text-smoke">Tidak ada bukti pembayaran yang perlu diverifikasi.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    <!-- Panel Periksa Pembayaran -->
    @if ($selectedTransaksi)
      @php
        $tagihanAcuan = $selectedTransaksi->jenis_pembayaran === 'dp'
            ? ($selectedTransaksi->pemesanan->total_dp ?? $selectedTransaksi->total_bayar)
            : ($selectedTransaksi->pemesanan->pelunasan ?? $selectedTransaksi->total_bayar);
      @endphp
      <section id="periksa" class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-periksa">
        <h2 id="judul-periksa" class="text-xl font-medium">Periksa pembayaran</h2>
        <p class="mt-2 text-[11px] text-smoke">
          #{{ str_pad((string) ($selectedTransaksi->pemesanan->id ?? $selectedTransaksi->id), 5, '0', STR_PAD_LEFT) }}
          · {{ $selectedTransaksi->pemesanan->nomor_invoice ?? '-' }}
          · {{ $selectedTransaksi->pemesanan->paketLayanan->nama_paket ?? '-' }}
        </p>

        <dl class="mt-4 grid gap-5 border-t border-stone pt-5 sm:grid-cols-2 lg:grid-cols-4">
          <div>
            <dt class="text-[10px] text-smoke">Pelanggan</dt>
            <dd class="mt-2 text-xs font-medium">{{ $selectedTransaksi->pemesanan->pelanggan->nama ?? '-' }}</dd>
          </div>
          <div>
            <dt class="text-[10px] text-smoke">Fotografer</dt>
            <dd class="mt-2 text-xs font-medium">{{ $selectedTransaksi->pemesanan->fotografer->nama ?? '-' }}</dd>
          </div>
          <div>
            <dt class="text-[10px] text-smoke">Jenis pembayaran</dt>
            <dd class="mt-2 text-xs font-medium">
              {{ $selectedTransaksi->jenis_pembayaran === 'dp' ? 'Down payment (DP)' : 'Pelunasan' }}
            </dd>
          </div>
          <div>
            <dt class="text-[10px] text-smoke">Tanggal transfer</dt>
            <dd class="mt-2 text-xs font-medium">
              {{ $selectedTransaksi->tanggal_transfer ? \Carbon\Carbon::parse($selectedTransaksi->tanggal_transfer)->translatedFormat('j M Y · H.i') . ' WIB' : '-' }}
            </dd>
          </div>
        </dl>

        <dl class="mt-6 grid gap-4 rounded-lg border border-stone bg-paper p-4 sm:grid-cols-2">
          <div>
            <dt class="text-[10px] text-smoke">Nominal tagihan</dt>
            <dd class="mt-2 text-2xl font-semibold text-olive">Rp{{ number_format((float) $tagihanAcuan, 0, ',', '.') }}</dd>
          </div>
          <div>
            <dt class="text-[10px] text-smoke">Nominal pada bukti</dt>
            <dd class="mt-2 text-2xl font-semibold text-olive">Rp{{ number_format((float) $selectedTransaksi->total_bayar, 0, ',', '.') }}</dd>
          </div>
        </dl>

        <form action="{{ route('admin.pembayaran.verifikasi', $selectedTransaksi->id) }}" method="POST" class="mt-8">
          @csrf
          <input type="hidden" name="jenis" value="{{ $jenisFilter }}">
          <input type="hidden" name="cari" value="{{ request('cari') }}">

          <label for="catatan" class="mb-2 block text-[11px] font-medium">Catatan penolakan</label>
          <textarea
            id="catatan"
            name="catatan"
            rows="1"
            placeholder="Tuliskan alasan penolakan jika pembayaran tidak disetujui…"
            class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
          >{{ old('catatan') }}</textarea>

          <div class="mt-3 flex flex-wrap justify-end gap-3">
            <button
              type="submit"
              name="aksi"
              value="tolak"
              class="rounded-md border border-stone bg-white px-6 py-3 text-xs transition hover:bg-linen focus:outline-none focus-visible:ring-2 focus-visible:ring-moss"
            >
              Tolak pembayaran
            </button>
            <button
              type="submit"
              name="aksi"
              value="setujui"
              class="rounded-md bg-olive px-6 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2"
            >
              Setujui pembayaran
            </button>
          </div>
        </form>
      </section>
    @endif

  </main>

</div>
</body>
</html>