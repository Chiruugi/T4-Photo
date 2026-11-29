@extends('layouts.public')

@section('title', 'Detail & pembayaran — T4 Photo')
@section('header_class', 'border-b border-stone bg-paper')

@section('content')
@php
  // Tentukan tahap pembayaran aktif berdasarkan status_invoice
  $tahapAktif = in_array($pemesanan->status_invoice, ['belum_bayar', 'ditolak']) ? 'dp' : 'pelunasan';
  $nominalTagihan = $tahapAktif === 'dp' ? $pemesanan->total_dp : $pemesanan->pelunasan;
  $labelTagihan = $tahapAktif === 'dp' ? 'DP' : 'sisa pelunasan';

  // Cek apakah sudah ada bukti untuk tahap ini yang sedang menunggu verifikasi admin
  $adaMenungguVerifikasi = $pemesanan->transaksiPembayaran
      ->where('jenis_pembayaran', $tahapAktif)
      ->where('status_pembayaran', 'menunggu_verifikasi')
      ->isNotEmpty();

  // Format nomor WA fotografer ke 62xxx
  $waRaw = preg_replace('/[^0-9]/', '', $pemesanan->fotografer->no_whatsapp ?? '');
  if (str_starts_with($waRaw, '0')) {
      $waRaw = '62' . substr($waRaw, 1);
  }
  $pesanWa = urlencode("Halo {$pemesanan->fotografer->nama}, saya {$pemesanan->pelanggan->nama} telah mengajukan pemesanan {$pemesanan->nomor_invoice} ({$pemesanan->paketLayanan->nama_paket}) di T4 Photo. Mohon konfirmasi detail jadwal & lokasinya.");
@endphp

<main class="mx-auto max-w-[1120px] space-y-5 px-6 pb-12">
  <div class="flex flex-wrap items-end justify-between gap-4 pt-12">
    <h1 class="font-serif text-3xl md:text-4xl">Detail &amp; pembayaran</h1>
    <a href="{{ route('pelanggan.pesanan.index') }}" class="text-xs text-ink/70 hover:text-moss">
      ← Kembali ke riwayat pesanan
    </a>
  </div>

  @if (session('success'))
    <div class="rounded-lg border border-moss/30 bg-linen px-4 py-3 text-xs text-ink">
      {{ session('success') }}
    </div>
  @endif

  @if (session('error'))
    <div class="rounded-lg border border-clay/30 bg-clay/10 px-4 py-3 text-xs text-clay">
      {{ session('error') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="rounded-lg border border-clay/30 bg-clay/10 px-4 py-3 text-xs text-clay">
      <ul class="list-inside list-disc space-y-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Banner status khusus (Menunggu konfirmasi / Ditolak / Hasil foto siap) --}}
  @if ($pemesanan->status_booking === 'menunggu')
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-stone bg-linen px-6 py-4 text-xs">
      <div>
        <p class="font-semibold text-ink">Menunggu konfirmasi fotografer</p>
        <p class="mt-1 text-[11px] text-ink/80">
          Silakan hubungi fotografer melalui WhatsApp untuk menyepakati jadwal dan lokasi final sebelum melakukan pembayaran DP.
        </p>
      </div>
      @if ($waRaw)
        <a href="https://wa.me/{{ $waRaw }}?text={{ $pesanWa }}" target="_blank" rel="noopener"
           class="rounded-md bg-olive px-4 py-2.5 text-xs text-white transition hover:bg-moss">
          Hubungi via WhatsApp →
        </a>
      @endif
    </div>
  @elseif ($pemesanan->status_booking === 'ditolak')
    <div class="rounded-lg border border-clay/30 bg-clay/10 px-6 py-4 text-xs text-clay">
      <p class="font-semibold">Pesanan ditolak oleh fotografer</p>
      @if ($pemesanan->alasan_tolak)
        <p class="mt-1 text-[11px]">Alasan: {{ $pemesanan->alasan_tolak }}</p>
      @endif
    </div>
  @elseif ($pemesanan->status_invoice === 'lunas' && $pemesanan->link_hasil)
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-moss/30 bg-linen px-6 py-4 text-xs">
      <div>
        <p class="font-semibold text-moss">Pembayaran lunas · Hasil foto tersedia</p>
        <p class="mt-1 text-[11px] text-ink/80">Tautan Google Drive hasil pemotretan Anda sudah dapat diakses.</p>
      </div>
      <a href="{{ $pemesanan->link_hasil }}" target="_blank" rel="noopener"
         class="rounded-md bg-olive px-4 py-2.5 text-xs text-white transition hover:bg-moss">
        Buka hasil foto →
      </a>
    </div>
  @endif

  <!-- ============ DETAIL PESANAN + RINCIAN INVOICE ============ -->
  <section class="grid rounded-lg border border-stone bg-white md:grid-cols-2" aria-label="Detail pesanan dan rincian invoice">
    <div class="p-6">
      <div class="flex items-center justify-between gap-2">
        <h2 class="font-serif text-xl">Detail pesanan</h2>
        <span class="rounded-full bg-wheat/40 px-3 py-1 text-[10px] font-medium text-ink">
          {{ ucfirst($pemesanan->status_booking) }} · Invoice {{ str_replace('_', ' ', $pemesanan->status_invoice) }}
        </span>
      </div>
      <p class="mt-4 text-[10px] text-ink/70">{{ $pemesanan->nomor_invoice }}</p>
      <p class="mt-3 text-base font-semibold">{{ $pemesanan->paketLayanan->nama_paket ?? '-' }}</p>
      <ul class="mt-3 space-y-4 text-[11px] text-ink/80">
        <li>{{ $pemesanan->fotografer->nama ?? '-' }}</li>
        <li>{{ $pemesanan->tanggal_pelaksanaan ? \Carbon\Carbon::parse($pemesanan->tanggal_pelaksanaan)->translatedFormat('d F Y · H.i') . ' WIB' : '-' }}</li>
        <li>{{ $pemesanan->lokasi_rencana }}</li>
        @if ($pemesanan->catatan)
          <li>{{ $pemesanan->catatan }}</li>
        @endif
      </ul>
    </div>

    <div class="border-t border-fog p-6 md:border-l md:border-t-0">
      <h2 class="font-serif text-xl">Rincian invoice</h2>
      <dl class="mt-6 text-xs">
        <div class="flex items-center justify-between py-3">
          <dt>Total layanan</dt>
          <dd class="font-medium">Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}</dd>
        </div>
        <div class="flex items-center justify-between py-3">
          <dt>DP</dt>
          <dd class="font-medium">Rp{{ number_format($pemesanan->total_dp, 0, ',', '.') }}</dd>
        </div>
        <div class="mt-3 flex items-center justify-between border-t border-fog pt-5">
          <dt>Sisa pelunasan</dt>
          <dd class="text-lg font-medium">Rp{{ number_format($pemesanan->pelunasan, 0, ',', '.') }}</dd>
        </div>
      </dl>
      <p class="mt-5 text-[10px] text-ink/70">Total layanan dikurangi DP.</p>
    </div>
  </section>

  @if ($pemesanan->status_booking === 'aktif' && $pemesanan->status_invoice !== 'lunas')
    <!-- ============ PEMBAYARAN ============ -->
    <section class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-pembayaran">
      <h2 id="judul-pembayaran" class="font-serif text-xl">Pembayaran</h2>
      <p class="mt-3 text-[11px] text-ink/80">
        Pilih salah satu metode untuk membayar {{ $labelTagihan }} Rp{{ number_format($nominalTagihan, 0, ',', '.') }}.
      </p>

      <div class="mt-5 grid gap-4 md:grid-cols-2">
        <!-- QRIS -->
        <article class="flex items-center justify-between gap-4 rounded-lg border border-stone p-4">
          <div class="self-start">
            <h3 class="text-xs font-semibold text-moss">QRIS</h3>
            <p class="mt-3 text-[10px] text-ink/70">Pindai lewat bank atau e-wallet.</p>
          </div>
          @if (file_exists(public_path('img/qris.png')))
            <img src="{{ asset('img/qris.png') }}" alt="Kode QRIS T4 Photo" class="h-32 w-32 shrink-0 rounded object-contain" />
          @else
            <div class="h-32 w-32 shrink-0 rounded bg-stone" role="img" aria-label="Kode QRIS (placeholder)"></div>
          @endif
        </article>

        <!-- Rekening bank -->
        <article class="rounded-lg border border-stone p-4">
          <h3 class="text-xs font-semibold text-moss">Rekening bank</h3>
          <p class="mt-3 text-[10px] text-ink/70">Transfer sesuai total {{ $labelTagihan }}.</p>
          <div class="mt-4 rounded-md bg-linen p-3">
            <p class="text-[10px] font-medium">BCA</p>
            <p class="mt-3 text-lg font-medium tracking-wide text-night">000 000 0000</p>
            <p class="mt-3 text-[10px] text-ink/70">T4 Photo</p>
          </div>
        </article>
      </div>

      <p class="mt-4 text-center text-[10px]">Cukup bayar satu kali melalui salah satu metode, lalu unggah bukti pembayaran.</p>
    </section>

    <!-- ============ KIRIM BUKTI PEMBAYARAN ============ -->
    <section class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-kirim">
      <h2 id="judul-kirim" class="font-serif text-xl">Kirim bukti pembayaran</h2>
      <p class="mt-3 text-[11px] text-ink/80">
        @if ($adaMenungguVerifikasi)
          Bukti pembayaran {{ $labelTagihan }} Anda sedang diperiksa oleh admin. Anda dapat mengunggah ulang jika diperlukan.
        @else
          Unggah bukti transfer {{ $labelTagihan }} agar pembayaran dapat diperiksa.
        @endif
      </p>

      <form x-data="{ fileName: '' }"
            action="{{ route('pelanggan.pembayaran.store', $pemesanan->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-5 grid gap-6 md:grid-cols-[1fr_218px] md:items-start">
        @csrf

        <label for="bukti"
               class="block cursor-pointer rounded-md border border-dashed border-stone bg-paper px-5 py-5 transition hover:bg-linen focus-within:ring-2 focus-within:ring-moss">
          <span class="flex items-center gap-3 text-xs font-medium text-moss">
            <span aria-hidden="true">↑</span>
            <span x-text="fileName ? fileName : 'Pilih atau tarik bukti transfer ke sini'">Pilih atau tarik bukti transfer ke sini</span>
          </span>
          <span class="mt-4 block text-[10px] text-ink/70">JPG, PNG, atau PDF · maksimal 2 MB</span>
          <input id="bukti"
                name="bukti"
                type="file"
                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                required
                @change="fileName = $event.target.files[0]?.name || ''"
                class="sr-only" />
        </label>

        <div>
          <button type="submit"
                  class="flex w-full items-center gap-2 rounded-md bg-olive px-4 py-3 text-left text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">
            Kirim bukti pembayaran <span aria-hidden="true">→</span>
          </button>
          <p class="mt-3 text-[10px] text-ink/70">Setelah memilih bukti, klik kirim.</p>
        </div>
      </form>
    </section>
  @endif

  <!-- ============ DAFTAR BUKTI PEMBAYARAN ============ -->
  <section class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-daftar">
    <h2 id="judul-daftar" class="font-serif text-xl">Daftar bukti pembayaran</h2>

    <div class="mt-9 overflow-x-auto rounded-md border border-stone">
      <table class="w-full min-w-[640px] text-[10px]">
        <thead class="bg-linen text-ink/80">
          <tr>
            <th scope="col" class="px-3.5 py-3 text-left font-normal">Bukti pembayaran</th>
            <th scope="col" class="px-3.5 py-3 text-center font-normal">Tahap</th>
            <th scope="col" class="px-3.5 py-3 text-center font-normal">Nominal</th>
            <th scope="col" class="px-3.5 py-3 text-center font-normal">Status</th>
            <th scope="col" class="px-3.5 py-3 text-center font-normal">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-fog">
          @forelse ($pemesanan->transaksiPembayaran as $b)
            @php
              $statusBadge = match($b->status_pembayaran) {
                'menunggu_verifikasi' => ['label' => 'Menunggu verifikasi', 'class' => 'bg-wheat/40 text-ink'],
                'terverifikasi'       => ['label' => 'Terverifikasi',       'class' => 'bg-moss/15 text-moss'],
                'ditolak'             => ['label' => 'Ditolak',             'class' => 'bg-clay/15 text-clay'],
                default               => ['label' => ucfirst($b->status_pembayaran), 'class' => 'bg-linen text-ink'],
              };
            @endphp
            <tr>
              <td class="px-3.5 py-3.5 text-left">
                <p class="font-medium text-ink">{{ basename($b->path_bukti_transfer) }}</p>
                <p class="mt-0.5 text-ink/60">
                  Diunggah {{ $b->created_at ? $b->created_at->translatedFormat('d M Y, H.i') : '-' }}
                </p>
                @if ($b->status_pembayaran === 'ditolak' && $b->catatan_penolakan)
                  <p class="mt-1 text-clay">Catatan: {{ $b->catatan_penolakan }}</p>
                @endif
              </td>
              <td class="px-3.5 py-3.5 text-center uppercase text-ink/80">
                {{ $b->jenis_pembayaran === 'dp' ? 'DP' : 'Pelunasan' }}
              </td>
              <td class="px-3.5 py-3.5 text-center font-medium text-ink">
                Rp{{ number_format($b->total_bayar, 0, ',', '.') }}
              </td>
              <td class="px-3.5 py-3.5 text-center">
                <span class="inline-block rounded-full px-3 py-1 {{ $statusBadge['class'] }}">
                  {{ $statusBadge['label'] }}
                </span>
              </td>
              <td class="px-3.5 py-3.5 text-center">
                <a href="{{ \Illuminate\Support\Facades\Storage::url($b->path_bukti_transfer) }}"
                   target="_blank"
                   rel="noopener"
                   class="text-moss underline hover:text-ink">
                  Lihat bukti
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-3.5 py-4 text-center">
                <p class="text-[11px] font-medium">Belum ada bukti pembayaran</p>
                <p class="mt-1 text-[10px] text-ink/70">Pilih bukti transfer di atas, lalu kirim untuk mulai menampilkan daftar.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</main>
@endsection