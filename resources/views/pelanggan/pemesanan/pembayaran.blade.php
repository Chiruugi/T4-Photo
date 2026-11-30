@extends('layouts.public')

@section('title', 'Detail & pembayaran — T4 Photo')
@section('header_class', 'border-b border-stone bg-paper')
@include('layouts.favicons')
@section('content')
@php
  // Cek status keseluruhan apakah sudah lunas atau selesai
  $isLunasAtauSelesai = $pemesanan->status_invoice === 'lunas' || $pemesanan->status_booking === 'selesai';

  // Cek apakah pembayaran DP sudah terverifikasi
  $dpSudahTerverifikasi = $pemesanan->status_invoice === 'dp'
      || $isLunasAtauSelesai
      || $pemesanan->transaksiPembayaran
          ->where('jenis_pembayaran', 'dp')
          ->where('status_pembayaran', 'terverifikasi')
          ->isNotEmpty();

  // Pelunasan hanya dibuka setelah fotografer mengirim hasil & tidak sedang revisi
  $hasilSiapDilunasi = ! empty($pemesanan->link_hasil) && empty($pemesanan->catatan_revisi_hasil);

  // Tentukan tipe tagihan aktif saat ini
  if ($isLunasAtauSelesai) {
      $tahapAktif = 'selesai';
      $nominalTagihan = 0;
      $judulTagihan = 'Pembayaran Lunas (Selesai)';
      $deskripsiTagihan = 'Seluruh tagihan DP dan pelunasan telah terverifikasi.';
  } elseif ($dpSudahTerverifikasi && $hasilSiapDilunasi) {
      $tahapAktif = 'pelunasan';
      $nominalTagihan = $pemesanan->pelunasan;
      $judulTagihan = 'Tagihan Pelunasan (Sisa Pembayaran)';
      $deskripsiTagihan = 'Hasil pemotretan sudah diunggah fotografer. Silakan selesaikan pembayaran sisa pelunasan.';
  } elseif ($dpSudahTerverifikasi) {
      $tahapAktif = 'menunggu_hasil';
      $nominalTagihan = $pemesanan->pelunasan;
      $judulTagihan = 'Menunggu Hasil Pemotretan';
      $deskripsiTagihan = 'Pembayaran DP telah terverifikasi. Tagihan pelunasan akan dibuka setelah fotografer mengirimkan hasil pemotretan.';
  } else {
      $tahapAktif = 'dp';
      $nominalTagihan = $pemesanan->total_dp;
      $judulTagihan = 'Tagihan DP (Uang Muka)';
      $deskripsiTagihan = 'Tahap pertama pembayaran untuk mengunci jadwal sesi pemotretan Anda.';
  }

  // Cek apakah sudah ada bukti untuk tahap aktif yang sedang menunggu verifikasi admin
  $adaMenungguVerifikasi = in_array($tahapAktif, ['dp', 'pelunasan'], true)
      && $pemesanan->transaksiPembayaran
          ->where('jenis_pembayaran', $tahapAktif)
          ->where('status_pembayaran', 'menunggu_verifikasi')
          ->isNotEmpty();

  // Cek apakah bukti terakhir pada tahap aktif ditolak oleh admin (dan belum ada unggahan baru yang menunggu verifikasi)
  $buktiDitolakTerakhir = (in_array($tahapAktif, ['dp', 'pelunasan'], true) && ! $adaMenungguVerifikasi)
      ? $pemesanan->transaksiPembayaran
          ->where('jenis_pembayaran', $tahapAktif)
          ->where('status_pembayaran', 'ditolak')
          ->sortByDesc('id')
          ->first()
      : null;

  // Kunci form upload jika sedang menunggu verifikasi admin, menunggu hasil foto, ATAU pesanan sudah selesai/lunas
  $uploadTerkunci = $adaMenungguVerifikasi || $isLunasAtauSelesai || $tahapAktif === 'menunggu_hasil';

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

  {{-- Banner status khusus (Menunggu konfirmasi / Ditolak / Menunggu hasil / Lunas & Selesai) --}}
  @if ($pemesanan->status_booking === 'menunggu')
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-stone bg-linen px-6 py-4 text-xs">
      <div>
        <p class="font-semibold text-ink">Menunggu konfirmasi fotografer</p>
        <p class="mt-1 text-[11px] text-ink/80">
          Silakan hubungi fotografer melalui WhatsApp untuk menyepakati jadwal dan lokasi final sebelum melakukan pembayaran Tagihan DP.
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
  @elseif ($tahapAktif === 'menunggu_hasil')
    <div class="rounded-lg border border-moss/30 bg-linen px-6 py-4 text-xs">
      <p class="font-semibold text-moss">Pembayaran DP terverifikasi · Menunggu hasil pemotretan</p>
      <p class="mt-1 text-[11px] text-ink/80">
        Jadwal sesi pemotretan Anda sudah terkunci. Form pembayaran dan unggah bukti <strong>Tagihan Pelunasan</strong> akan otomatis dibuka setelah fotografer mengirimkan hasil pemotretan.
      </p>
    </div>
  @elseif ($isLunasAtauSelesai)
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-moss/40 bg-linen px-6 py-4 text-xs">
      <div>
        <div class="flex items-center gap-2">
          <span class="rounded-full bg-moss/15 px-2.5 py-0.5 text-[10px] font-semibold text-moss">Lunas &amp; Selesai</span>
          <p class="font-semibold text-moss">Seluruh pembayaran telah terverifikasi</p>
        </div>
        <p class="mt-1.5 text-[11px] text-ink/80">
          @if ($pemesanan->link_hasil)
            Tagihan DP dan Pelunasan sudah lunas. Tautan Google Drive hasil pemotretan Anda sudah dapat diakses.
          @else
            Tagihan DP dan Pelunasan sudah lunas. Tautan hasil foto sedang disiapkan oleh fotografer/admin.
          @endif
        </p>
      </div>
      @if ($pemesanan->link_hasil)
        <a href="{{ $pemesanan->link_hasil }}" target="_blank" rel="noopener"
           class="rounded-md bg-olive px-4 py-2.5 text-xs text-white transition hover:bg-moss">
          Buka hasil foto →
        </a>
      @endif
    </div>
  @endif

  <!-- ============ DETAIL PESANAN + RINCIAN INVOICE ============ -->
  <section class="grid rounded-lg border border-stone bg-white md:grid-cols-2" aria-label="Detail pesanan dan rincian invoice">
    <div class="p-6">
      <h2 class="font-serif text-xl">Detail pesanan</h2>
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
      <div class="flex items-center justify-between gap-2">
        <h2 class="font-serif text-xl">Rincian invoice</h2>
        @if ($pemesanan->status_booking === 'aktif' || $isLunasAtauSelesai)
          <span class="rounded-md px-2.5 py-1 text-[10px] font-medium {{ $isLunasAtauSelesai ? 'bg-moss/15 text-moss' : 'bg-linen text-ink' }}">
            @if ($isLunasAtauSelesai)
              Status: Lunas
            @elseif ($tahapAktif === 'menunggu_hasil')
              DP Terverifikasi · Menunggu Hasil
            @else
              Aktif: {{ $judulTagihan }}
            @endif
          </span>
        @endif
      </div>

      <dl class="mt-6 text-xs">
        <div class="flex items-center justify-between py-3">
          <dt class="text-ink/80">Total biaya layanan</dt>
          <dd class="font-medium">Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}</dd>
        </div>

        <div class="flex items-center justify-between py-3 {{ $tahapAktif === 'dp' && $pemesanan->status_booking === 'aktif' ? 'rounded-md bg-linen/70 px-3' : '' }}">
          <div>
            <dt class="font-medium text-ink">Tagihan DP (Uang Muka)</dt>
            <dd class="mt-0.5 text-[10px] {{ $dpSudahTerverifikasi ? 'text-moss' : 'text-ink/60' }}">
              @if ($dpSudahTerverifikasi)
                ✓ Sudah dibayar &amp; terverifikasi
              @elseif ($adaMenungguVerifikasi && $tahapAktif === 'dp')
                Menunggu verifikasi admin
              @else
                Tahap 1 · Wajib dibayar setelah konfirmasi jadwal
              @endif
            </dd>
          </div>
          <dd class="font-medium {{ $dpSudahTerverifikasi ? 'text-moss' : 'text-ink' }}">
            Rp{{ number_format($pemesanan->total_dp, 0, ',', '.') }}
          </dd>
        </div>

        <div class="mt-3 flex items-center justify-between border-t border-fog pt-4 {{ $tahapAktif === 'pelunasan' && $pemesanan->status_booking === 'aktif' ? 'rounded-md bg-linen/70 px-3 pb-3' : '' }}">
          <div>
            <dt class="font-medium text-ink">Tagihan Pelunasan (Sisa Biaya)</dt>
            <dd class="mt-0.5 text-[10px] {{ $isLunasAtauSelesai ? 'text-moss' : 'text-ink/60' }}">
              @if ($isLunasAtauSelesai)
                ✓ Sudah lunas &amp; terverifikasi
              @elseif ($adaMenungguVerifikasi && $tahapAktif === 'pelunasan')
                Menunggu verifikasi admin
              @elseif ($tahapAktif === 'pelunasan')
                Tahap 2 · Tagihan aktif saat ini
              @elseif ($dpSudahTerverifikasi)
                Tahap 2 · Dibuka setelah fotografer mengirimkan hasil foto
              @else
                Tahap 2 · Dibayarkan setelah DP terverifikasi
              @endif
            </dd>
          </div>
          <dd class="text-lg font-medium {{ $isLunasAtauSelesai ? 'text-moss' : 'text-ink' }}">
            Rp{{ number_format($pemesanan->pelunasan, 0, ',', '.') }}
          </dd>
        </div>
      </dl>
      <p class="mt-5 text-[10px] text-ink/70">Sisa pelunasan dihitung dari total biaya layanan dikurangi DP.</p>
    </div>
  </section>

  @if (($pemesanan->status_booking === 'aktif' && ! $isLunasAtauSelesai) || $isLunasAtauSelesai)
    @if (! $isLunasAtauSelesai && $tahapAktif !== 'menunggu_hasil')
      <!-- ============ PEMBAYARAN ============ -->
      <section class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-pembayaran">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <span class="inline-block rounded-md bg-wheat/40 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-ink">
              {{ $tahapAktif === 'dp' ? 'Tahap 1 · Tagihan DP' : 'Tahap 2 · Tagihan Pelunasan' }}
            </span>
            <h2 id="judul-pembayaran" class="mt-2 font-serif text-xl">Pembayaran {{ $judulTagihan }}</h2>
          </div>
          <div class="rounded-md bg-linen px-4 py-2.5 text-right">
            <p class="text-[10px] text-ink/70">Nominal {{ $judulTagihan }}</p>
            <p class="text-base font-semibold text-olive">Rp{{ number_format($nominalTagihan, 0, ',', '.') }}</p>
          </div>
        </div>

        <p class="mt-3 text-[11px] text-ink/80">
          {{ $deskripsiTagihan }} Pilih salah satu metode di bawah ini untuk membayar sebesar
          <strong class="font-semibold text-ink">Rp{{ number_format($nominalTagihan, 0, ',', '.') }}</strong>.
        </p>

        <div class="mt-5 grid gap-4 md:grid-cols-2">
          <!-- QRIS -->
          <article class="flex items-center justify-between gap-4 rounded-lg border border-stone p-4">
            <div class="self-start">
              <h3 class="text-xs font-semibold text-moss">QRIS</h3>
              <p class="mt-3 text-[10px] text-ink/70">Pindai lewat bank atau e-wallet sesuai nominal {{ strtolower($judulTagihan) }}.</p>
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
            <p class="mt-3 text-[10px] text-ink/70">Transfer sesuai nominal {{ strtolower($judulTagihan) }}.</p>
            <div class="mt-4 rounded-md bg-linen p-3">
              <p class="text-[10px] font-medium">BCA</p>
              <p class="mt-3 text-lg font-medium tracking-wide text-night">000 000 0000</p>
              <p class="mt-3 text-[10px] text-ink/70">T4 Photo</p>
            </div>
          </article>
        </div>

        <p class="mt-4 text-center text-[10px]">Cukup bayar satu kali melalui salah satu metode, lalu unggah bukti pembayaran pada kolom di bawah.</p>
      </section>
    @endif

    <!-- ============ KIRIM BUKTI PEMBAYARAN ============ -->
    <section class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-kirim">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 id="judul-kirim" class="font-serif text-xl">
          @if ($isLunasAtauSelesai)
            Status bukti pembayaran
          @elseif ($tahapAktif === 'menunggu_hasil')
            Kirim bukti tagihan pelunasan
          @else
            Kirim bukti {{ strtolower($judulTagihan) }}
          @endif
        </h2>
        <span class="rounded-full px-3 py-1 text-[10px] font-medium {{ $isLunasAtauSelesai ? 'bg-moss/15 text-moss' : ($adaMenungguVerifikasi ? 'bg-wheat/40 text-ink' : 'bg-linen text-ink') }}">
          @if ($isLunasAtauSelesai)
            Lunas &amp; Selesai
          @elseif ($tahapAktif === 'menunggu_hasil')
            Menunggu Hasil Foto
          @elseif ($adaMenungguVerifikasi)
            Menunggu Verifikasi Admin
          @else
            {{ $judulTagihan }}
          @endif
        </span>
      </div>

      @if ($isLunasAtauSelesai)
        <div class="mt-3 rounded-md border border-moss/30 bg-linen px-4 py-3 text-[11px] text-ink/85">
          Pembayaran <strong class="font-semibold text-moss">DP</strong> dan <strong class="font-semibold text-moss">Pelunasan</strong> untuk pesanan ini telah selesai dan terverifikasi lunas. Unggah bukti pembayaran sudah ditutup.
        </div>
      @elseif ($tahapAktif === 'menunggu_hasil')
        <div class="mt-3 rounded-md border border-stone bg-linen px-4 py-3 text-[11px] text-ink/85">
          <p class="font-medium text-ink">Tagihan pelunasan belum dibuka.</p>
          <p class="mt-1 text-ink/75">Form unggah bukti pelunasan akan otomatis terbuka setelah fotografer mengirimkan hasil pemotretan.</p>
        </div>
      @elseif ($adaMenungguVerifikasi)
        <div class="mt-3 rounded-md border border-stone bg-wheat/25 px-4 py-3 text-[11px] text-ink">
          <p class="font-medium">Bukti pembayaran untuk {{ $judulTagihan }} sudah terkirim dan sedang diperiksa oleh admin.</p>
          <p class="mt-1 text-ink/75">Anda tidak dapat mengunggah bukti baru hingga bukti saat ini selesai diverifikasi atau ditolak oleh admin.</p>
        </div>
      @elseif ($buktiDitolakTerakhir)
        <div class="mt-3 rounded-md border border-clay/30 bg-clay/10 px-4 py-3 text-[11px] text-clay">
          <p class="font-medium">Bukti pembayaran {{ $judulTagihan }} sebelumnya ditolak oleh admin.</p>
          @if ($buktiDitolakTerakhir->catatan_penolakan)
            <p class="mt-1">Catatan admin: {{ $buktiDitolakTerakhir->catatan_penolakan }}</p>
          @endif
          <p class="mt-1 text-ink/80">Silakan unggah kembali bukti transfer {{ strtolower($judulTagihan) }} yang valid.</p>
        </div>
      @else
        <p class="mt-3 text-[11px] text-ink/80">
          Unggah bukti transfer untuk <strong class="font-semibold text-ink">{{ $judulTagihan }}</strong> sebesar
          <strong class="font-semibold text-ink">Rp{{ number_format($nominalTagihan, 0, ',', '.') }}</strong> agar dapat segera diperiksa admin.
        </p>
      @endif

      <form x-data="{ fileName: '' }"
            action="{{ route('pelanggan.pembayaran.store', $pemesanan->id) }}"
            method="POST"
            enctype="multipart/form-data"
            @if ($uploadTerkunci) onsubmit="return false;" @endif
            class="mt-5 grid gap-6 md:grid-cols-[1fr_230px] md:items-start">
        @csrf

        <label for="bukti"
               class="block rounded-md border border-dashed border-stone px-5 py-5 transition {{ $uploadTerkunci ? 'cursor-not-allowed bg-linen/60 opacity-60' : 'cursor-pointer bg-paper hover:bg-linen focus-within:ring-2 focus-within:ring-moss' }}">
          <span class="flex items-center gap-3 text-xs font-medium {{ $uploadTerkunci ? 'text-ink/50' : 'text-moss' }}">
            <span aria-hidden="true">↑</span>
            @if ($isLunasAtauSelesai)
              <span>Pembayaran telah lunas &amp; selesai</span>
            @elseif ($tahapAktif === 'menunggu_hasil')
              <span>Unggahan terkunci hingga hasil foto dikirim</span>
            @elseif ($adaMenungguVerifikasi)
              <span>Unggahan terkunci selama proses verifikasi</span>
            @else
              <span x-text="fileName ? fileName : 'Pilih atau tarik bukti transfer {{ strtolower($judulTagihan) }} ke sini'">
                Pilih atau tarik bukti transfer {{ strtolower($judulTagihan) }} ke sini
              </span>
            @endif
          </span>
          <span class="mt-4 block text-[10px] text-ink/70">JPG, PNG, atau PDF · maksimal 2 MB</span>
          <input id="bukti"
                 name="bukti"
                 type="file"
                 accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                 @disabled($uploadTerkunci)
                 @required(! $uploadTerkunci)
                 @change="fileName = $event.target.files[0]?.name || ''"
                 class="sr-only" />
        </label>

        <div>
          <button type="submit"
                  @disabled($uploadTerkunci)
                  class="flex w-full items-center justify-between gap-2 rounded-md bg-olive px-4 py-3 text-left text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:bg-stone disabled:text-ink/50 disabled:hover:bg-stone">
            @if ($isLunasAtauSelesai)
              <span>Pembayaran selesai</span>
            @elseif ($tahapAktif === 'menunggu_hasil')
              <span>Menunggu hasil foto</span>
            @elseif ($adaMenungguVerifikasi)
              <span>Menunggu verifikasi</span>
            @else
              <span>Kirim bukti {{ $tahapAktif === 'dp' ? 'DP' : 'pelunasan' }}</span>
              <span aria-hidden="true">→</span>
            @endif
          </button>
          <p class="mt-3 text-[10px] text-ink/70">
            @if ($isLunasAtauSelesai)
              Tombol unggah dinonaktifkan karena pesanan sudah selesai.
            @elseif ($tahapAktif === 'menunggu_hasil')
              Tombol unggah aktif setelah fotografer mengirimkan hasil pemotretan.
            @elseif ($adaMenungguVerifikasi)
              Tombol unggah aktif kembali jika bukti ditolak admin.
            @else
              Setelah memilih bukti transfer, klik tombol kirim.
            @endif
          </p>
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
            <th scope="col" class="px-3.5 py-3 text-center font-normal">Tipe tagihan</th>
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
                  <p class="mt-1 text-clay">Catatan penolakan: {{ $b->catatan_penolakan }}</p>
                @endif
              </td>
              <td class="px-3.5 py-3.5 text-center font-medium text-ink/85">
                {{ $b->jenis_pembayaran === 'dp' ? 'Tagihan DP' : 'Tagihan Pelunasan' }}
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