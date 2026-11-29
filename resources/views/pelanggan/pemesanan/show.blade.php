@extends('layouts.public')

@section('title', 'Rincian pemesanan ' . $pemesanan->nomor_invoice . ' — T4 Photo')
@section('header_class', 'border-b border-stone bg-paper')

@section('content')
@php
  $profilFg = $pemesanan->fotografer->profilFotografer ?? null;
  $persenDp = $pemesanan->persentase_dp
      ?? ($pemesanan->total_harga > 0 ? round(($pemesanan->total_dp / $pemesanan->total_harga) * 100) : 50);

  $tglPelaksanaan = \Illuminate\Support\Carbon::parse($pemesanan->tanggal_pelaksanaan);
  $tglPemesanan = \Illuminate\Support\Carbon::parse($pemesanan->tanggal_pemesanan ?? $pemesanan->created_at);
@endphp

<main class="mx-auto max-w-[1120px] px-6">

  <h1 class="pb-5 pt-4 font-serif text-4xl md:text-5xl">Ajukan pemesanan</h1>

  @if(session('success'))
    <div class="mb-4 rounded-lg border border-moss/30 bg-white px-4 py-3 text-xs text-moss">
      {{ session('success') }}
    </div>
  @endif

  <!-- ============ RINCIAN PEMESANAN ============ -->
  <section class="mb-4 rounded-lg bg-linen p-6 md:p-7" aria-labelledby="judul-rincian">

    <!-- Kepala: judul + nomor invoice -->
    <div class="flex flex-col justify-between gap-3 border-b border-stone pb-8 sm:flex-row sm:items-start">
      <h2 id="judul-rincian" class="font-serif text-3xl">Rincian Pemesanan</h2>
      <div class="text-xs text-ink/70 sm:text-right">
        <p>{{ $pemesanan->nomor_invoice }}</p>
        <p class="mt-0.5">
          Dipesan
          <time datetime="{{ $tglPemesanan->toIso8601String() }}">
            {{ $tglPemesanan->translatedFormat('d M Y, H:i') }} WIB
          </time>
        </p>
      </div>
    </div>

    <div class="grid gap-10 pt-8 md:grid-cols-2 md:gap-12">

      <!-- Paket pilihan -->
      <div>
        <h3 class="text-[10px] font-semibold uppercase tracking-wide text-olive">Paket pilihan</h3>
        <p class="mt-5 text-xl font-semibold uppercase text-olive">{{ $pemesanan->paketLayanan->nama_paket }}</p>
        <p class="mt-3 text-lg">{{ $pemesanan->fotografer->nama }}</p>
        <p class="mt-1 text-[11px] text-ink/70">{{ $profilFg->lokasi_domisili ?? '-' }}</p>

        <dl class="mt-8 grid grid-cols-2 gap-6">
          <div>
            <dt class="text-[10px] text-ink/70">Durasi sesi</dt>
            <dd class="mt-1 text-base font-medium">{{ $pemesanan->paketLayanan->durasi_jam }} jam</dd>
          </div>
          <div>
            <dt class="text-[10px] text-ink/70">Jumlah foto edit</dt>
            <dd class="mt-1 text-base font-medium">{{ $pemesanan->paketLayanan->jumlah_foto_edit }} foto</dd>
          </div>
        </dl>
      </div>

      <!-- Detail pemotretan -->
      <div>
        <h3 class="text-[10px] font-semibold uppercase tracking-wide text-olive">Detail pemotretan</h3>
        <dl class="mt-3 space-y-7">
          <div>
            <dt class="text-[10px] text-ink/70">Tanggal pelaksanaan</dt>
            <dd class="mt-1 text-base font-medium">{{ $tglPelaksanaan->translatedFormat('d F Y') }}</dd>
          </div>
          <div>
            <dt class="text-[10px] text-ink/70">Lokasi pemotretan</dt>
            <dd class="mt-1 text-sm">{{ $pemesanan->lokasi_rencana }}</dd>
          </div>
          <div>
            <dt class="text-[10px] text-ink/70">Catatan tambahan</dt>
            <dd class="mt-1 text-sm">{{ $pemesanan->catatan ?: '-' }}</dd>
          </div>
        </dl>
      </div>
    </div>

    <!-- Rincian harga -->
    <dl class="mt-8 space-y-2 border-t border-stone pt-5 text-xs">
      <div class="flex items-center justify-between">
        <dt>Harga paket</dt>
        <dd class="font-serif text-2xl text-olive">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</dd>
      </div>
      <div class="flex items-center justify-between">
        <dt>DP ({{ $persenDp }}%)</dt>
        <dd class="font-serif text-2xl text-olive">Rp {{ number_format($pemesanan->total_dp, 0, ',', '.') }}</dd>
      </div>
      <div class="flex items-center justify-between">
        <dt>Pelunasan</dt>
        <dd class="font-serif text-2xl text-olive">Rp {{ number_format($pemesanan->pelunasan, 0, ',', '.') }}</dd>
      </div>
    </dl>

    <div class="mt-6 flex justify-center">
      <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
         class="w-full rounded-md bg-olive px-8 py-3.5 text-center text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2 focus-visible:ring-offset-linen sm:w-[204px]">
        Hubungi Fotografer
      </a>
    </div>
  </section>

</main>
@endsection