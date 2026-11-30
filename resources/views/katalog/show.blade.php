@extends('layouts.public')

@section('title', $fotografer->user->nama . ' — Fotografer T4 Photo')
@section('header_class', 'border-b border-stone bg-paper')

@section('content')
<style>
  .bg-anim .blob {
    position: absolute;
    z-index: -10;
    border-radius: 9999px;
    filter: blur(70px);
    opacity: .55;
    pointer-events: none;
    will-change: transform;
  }
  .bg-anim .blob-1 { width: 480px; height: 480px; top: -4%;  left: -120px;  background: #cfd9b6; animation: blobA 18s ease-in-out infinite; }
  .bg-anim .blob-2 { width: 520px; height: 520px; top: 12%;  right: -140px; background: #e8dcc0; animation: blobB 22s ease-in-out infinite; }
  .bg-anim .blob-3 { width: 480px; height: 480px; top: 50%;  left: -120px;  background: #bcc8a4; animation: blobC 26s ease-in-out infinite; }
  .bg-anim .blob-4 { width: 500px; height: 500px; top: 68%;  right: -130px; background: #cfd9b6; animation: blobA 24s ease-in-out infinite; }

  @keyframes blobA { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(120px,70px) scale(1.15); } }
  @keyframes blobB { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(-110px,60px) scale(1.2); } }
  @keyframes blobC { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(90px,-70px) scale(1.1); } }

  @media (prefers-reduced-motion: reduce) {
    .bg-anim .blob { animation: none; }
  }
</style>

<main class="bg-anim relative isolate overflow-hidden">
  <span class="blob blob-1" aria-hidden="true"></span>
  <span class="blob blob-2" aria-hidden="true"></span>
  <span class="blob blob-3" aria-hidden="true"></span>
  <span class="blob blob-4" aria-hidden="true"></span>

  <section class="mx-auto max-w-[1120px] px-6 ...">
    <h1>Cari fotografer</h1>

  <!-- ============ PROFIL ============ -->
  <section class="mx-auto max-w-[1120px] px-6 pb-14 pt-14">
    <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:gap-8">
      <div class="h-24 w-24 shrink-0 overflow-hidden rounded-full bg-stone">
        @if($fotografer->path_foto_profil)
          <img src="{{ asset('storage/' . $fotografer->path_foto_profil) }}"
               alt="Foto {{ $fotografer->user->nama }}"
               class="h-full w-full object-cover" />
        @else
          <div class="grid h-full w-full place-items-center bg-wheat font-serif text-2xl text-ink">
            {{ strtoupper(substr($fotografer->user->nama, 0, 1)) }}
          </div>
        @endif
      </div>

      <div>
        <h1 class="font-serif text-3xl md:text-4xl">{{ $fotografer->user->nama }}</h1>
        <ul class="mt-5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-ink/70">
          <li>{{ $fotografer->lokasi_domisili }}</li>
          @if($fotografer->jenis_layanan)
            <li aria-hidden="true">·</li>
            <li>{{ $fotografer->jenis_layanan }}</li>
          @endif
          @if($fotografer->gaya_foto)
            <li aria-hidden="true">·</li>
            <li>{{ $fotografer->gaya_foto }}</li>
          @endif
          @if($fotografer->pengalaman)
            <li aria-hidden="true">·</li>
            <li class="font-medium text-moss">
              {{ is_numeric($fotografer->pengalaman) ? 'Pengalaman ' . $fotografer->pengalaman . ' tahun' : $fotografer->pengalaman }}
            </li>
          @endif
        </ul>
        <p class="mt-4 max-w-xl text-[11px] leading-relaxed text-ink/80">
          {{ $fotografer->deskripsi_bio ?: 'Fotografer terverifikasi di T4 Photo yang siap mengabadikan setiap momen spesial Anda.' }}
        </p>
      </div>
    </div>

    <!-- Portofolio -->
    <h2 class="mt-14 font-serif text-2xl">Portofolio</h2>
    @php
      $portofolio = is_array($fotografer->path_portofolio) ? $fotografer->path_portofolio : [];
    @endphp

    @if(count($portofolio) > 0)
      <div class="mt-4 grid gap-4 sm:grid-cols-2 items-start">
        @foreach($portofolio as $foto)
          <div class="{{ $loop->first ? 'sm:col-span-2' : '' }} overflow-hidden rounded-lg bg-stone">
            <img src="{{ asset('storage/' . $foto) }}"
                 alt="Portofolio {{ $fotografer->user->nama }}"
                 class="w-full h-auto object-cover transition duration-300 hover:scale-105" />
          </div>
        @endforeach
      </div>
    @else
      <div class="mt-4 rounded-lg border border-stone bg-white p-6 text-xs text-ink/70">
        Fotografer ini belum mengunggah foto portofolio.
      </div>
    @endif
  </section>

  <!-- ============ PAKET ============ -->
  <section>
    <div class="mx-auto max-w-[1120px] px-6 py-12">
      <h2 class="font-serif text-3xl">Pilih paket Anda</h2>

      <div class="mt-12 grid gap-6 lg:grid-cols-2">
        @forelse($fotografer->paketLayanan as $paket)
          @php
            $isHighlight = $loop->even || stripos($paket->nama_paket, 'premium') !== false;
            $persenDp = $paket->persentase_dp ?? 50;
          @endphp

          <article class="flex flex-col overflow-hidden rounded-lg border border-stone bg-white sm:flex-row">
            <div class="relative h-40 shrink-0 overflow-hidden {{ $isHighlight ? 'bg-forest' : 'bg-stone' }} sm:h-auto sm:w-28">
              @php $gambarPaket = $isHighlight ? 'paket-premium.png' : 'paket-standard.png'; @endphp
              @if(file_exists(public_path('assets/images/' . $gambarPaket)))
                <img src="{{ asset('assets/images/' . $gambarPaket) }}" alt="{{ $paket->nama_paket }}"
                     class="absolute inset-0 h-full w-full object-cover" />
              @endif

              <p class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-forest/70 to-transparent px-3 pb-3 pt-8 text-[8px] uppercase leading-snug text-white">
                {!! $isHighlight ? 'CERITA LENGKAP,<br />TANPA TERLEWAT' : 'UNTUK MOMEN<br />PERSONAL' !!}
              </p>
            </div>

            <div class="flex flex-1 flex-col p-5">
              <h3 class="font-serif text-xl">{{ $paket->nama_paket }}</h3>
              <p class="mt-3 font-serif text-xl text-moss">Rp{{ number_format($paket->harga, 0, ',', '.') }}</p>
              <p class="mt-3 text-[11px] leading-relaxed text-ink/70">
                {{ $paket->deskripsi }}
              </p>

              <ul class="mt-4 space-y-2 border-t border-fog pt-4 text-[11px]">
                <li class="flex items-center gap-2"><span aria-hidden="true">✓</span> {{ $paket->durasi_jam }} jam pemotretan</li>
                <li class="flex items-center gap-2"><span aria-hidden="true">✓</span> {{ $paket->jumlah_foto_edit }} foto hasil edit</li>
                <li class="flex items-center gap-2"><span aria-hidden="true">✓</span> DP {{ $persenDp }}% (Pelunasan {{ 100 - $persenDp }}%)</li>
              </ul>

              @if(auth()->check() && auth()->user()->role !== 'pelanggan')
                <span class="mt-6 flex items-center justify-between rounded-md bg-stone px-4 py-3 text-xs text-ink/60">
                  <span>Login sebagai Pelanggan untuk memesan</span>
                </span>
              @else
                <a href="{{ route('pelanggan.pemesanan.create', $paket->id) }}"
                   class="mt-6 flex items-center justify-between rounded-md bg-olive px-4 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">
                  <span>Pilih {{ $paket->nama_paket }}</span><span aria-hidden="true">→</span>
                </a>
              @endif
            </div>
          </article>
        @empty
          <div class="col-span-full rounded-lg border border-stone bg-white p-6 text-xs text-ink/70">
            Fotografer ini belum memiliki paket layanan yang aktif.
          </div>
        @endforelse
      </div>

      <p class="mt-3 text-[10px] text-ink/70">
        {{ $fotografer->paketLayanan->count() }} pilihan paket tersedia untuk cerita Anda. Harga final disepakati bersama fotografer.
      </p>
    </div>
  </section>

  <!-- ============ SEBELUM MENGAJUKAN ============ -->
  <section class="mx-auto max-w-[1120px] px-6 py-12">
    <div class="grid gap-8 md:grid-cols-2">
      <div>
        <h2 class="font-serif text-2xl">Sebelum mengajukan</h2>
        <p class="mt-5 text-[11px] text-ink/80">Permintaan belum mengikat sampai DP diverifikasi admin.</p>
      </div>
      <ol class="space-y-1.5 text-[11px] text-ink/80">
        <li class="flex gap-3"><span class="text-ink/60">01</span> Kirim permintaan, lalu sepakati jadwal dan detail melalui WhatsApp.</li>
        <li class="flex gap-3"><span class="text-ink/60">02</span> Setelah sesi, hasil diperiksa sebelum tagihan pelunasan.</li>
        <li class="flex gap-3"><span class="text-ink/60">03</span> Hasil dikirim oleh admin setelah pelunasan terverifikasi.</li>
      </ol>
    </div>
  </section>
</main>
@endsection