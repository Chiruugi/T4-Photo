@extends('layouts.public')
@include('layouts.favicons')
@section('title', 'Cari fotografer — T4 Photo')
@section('header_class', 'border-b border-stone bg-paper')

@section('content')
  <!-- ============ AREA BACKGROUND ANIMASI (sama seperti beranda) ============ -->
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
  .bg-anim .blob-1 { width: 480px; height: 480px; top: 2%;  left: -120px;  background: #cfd9b6; animation: blobA 18s ease-in-out infinite; }
  .bg-anim .blob-2 { width: 540px; height: 540px; top: 18%; right: -150px; background: #e8dcc0; animation: blobB 22s ease-in-out infinite; }
  .bg-anim .blob-3 { width: 500px; height: 500px; top: 38%; left: -130px;  background: #bcc8a4; animation: blobC 26s ease-in-out infinite; }
  .bg-anim .blob-4 { width: 520px; height: 520px; top: 55%; right: -140px; background: #cfd9b6; animation: blobA 24s ease-in-out infinite; }
  .bg-anim .blob-5 { width: 500px; height: 500px; top: 72%; left: -120px;  background: #e8dcc0; animation: blobB 28s ease-in-out infinite; }
  .bg-anim .blob-6 { width: 480px; height: 480px; top: 88%; right: -130px; background: #bcc8a4; animation: blobC 30s ease-in-out infinite; }

  /* Pudar halus di bawah agar menyatu dengan warna footer (#FBF9F4) */
  .bg-anim::after {
    content: "";
    position: absolute;
    left: 0; right: 0; bottom: 0;
    height: 280px;
    z-index: -5;
    pointer-events: none;
    background: linear-gradient(to bottom,
      rgba(251,249,244,0) 0%,
      rgba(251,249,244,.35) 35%,
      rgba(251,249,244,.75) 70%,
      #FBF9F4 100%);
  }
  /* Pudar halus di atas agar menyatu dengan header */
  .bg-anim::before {
    content: "";
    position: absolute;
    left: 0; right: 0; top: 0;
    height: 120px;
    z-index: -5;
    pointer-events: none;
    background: linear-gradient(to top, rgba(251,249,244,0), #FBF9F4);
  }

  @keyframes blobA { 0%,100% { transform: translate(0,0) scale(1); }    50% { transform: translate(120px,70px) scale(1.15); } }
  @keyframes blobB { 0%,100% { transform: translate(0,0) scale(1); }    50% { transform: translate(-110px,60px) scale(1.2); } }
  @keyframes blobC { 0%,100% { transform: translate(0,0) scale(1); }    50% { transform: translate(90px,-70px) scale(1.1); } }

  @media (prefers-reduced-motion: reduce) {
    .bg-anim .blob { animation: none; }
  }
</style>

  <div class="bg-anim relative isolate overflow-hidden">
    <span class="blob blob-1" aria-hidden="true"></span>
    <span class="blob blob-2" aria-hidden="true"></span>
    <span class="blob blob-3" aria-hidden="true"></span>
    <span class="blob blob-4" aria-hidden="true"></span>
    <span class="blob blob-5" aria-hidden="true"></span>
    <span class="blob blob-6" aria-hidden="true"></span>

<main class="mx-auto max-w-[1120px] px-6">

  <!-- ============ JUDUL HALAMAN ============ -->
  <section class="pb-8 pt-12">
    <h1 class="font-serif text-4xl md:text-5xl">Cari fotografer</h1>
    <p class="mt-4 text-sm text-ink/70">Jelajahi fotografer terverifikasi, bandingkan portofolio, dan pilih paket yang sesuai.</p>
  </section>

  <div class="grid gap-8 pb-16 lg:grid-cols-[200px_1fr]">

    <!-- ============ FILTER ============ -->
    <aside class="self-start">
      <form class="rounded-lg border border-stone bg-white p-4" action="{{ route('katalog.index') }}" method="get">
        @if(request('q'))
          <input type="hidden" name="q" value="{{ request('q') }}" />
        @endif

        <div class="flex items-center justify-between">
          <h2 class="text-sm font-semibold">Filter pencarian</h2>
          <a href="{{ route('katalog.index') }}" class="text-[10px] hover:text-moss">Reset</a>
        </div>

        <fieldset class="mt-6">
          <legend class="text-xs font-medium">Jenis layanan</legend>
          <ul class="mt-3 space-y-3 text-[11px] text-ink/80">
            <li>
              <label class="flex items-center gap-2">
                <input type="checkbox" class="check" name="layanan[]" value="semua"
                       onchange="this.form.submit()" @checked(empty($selectedLayanan)) />
                Semua layanan
              </label>
            </li>
            @foreach($listLayanan as $layanan)
              <li>
                <label class="flex items-center gap-2">
                  <input type="checkbox" class="check" name="layanan[]" value="{{ $layanan }}"
                         onchange="this.form.submit()" @checked(in_array($layanan, $selectedLayanan)) />
                  {{ $layanan }}
                </label>
              </li>
            @endforeach
          </ul>
        </fieldset>

        <label class="mt-6 block">
          <span class="text-xs font-medium">Domisili</span>
          <select name="kota" onchange="this.form.submit()"
                  class="mt-2 w-full rounded-md border border-stone bg-linen px-3 py-2.5 text-[11px] focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive">
            <option value="">Semua kota</option>
            @foreach($listDomisili as $kota)
              <option value="{{ $kota }}" @selected(request('kota') === $kota)>{{ $kota }}</option>
            @endforeach
          </select>
        </label>
      </form>
    </aside>

    <!-- ============ HASIL ============ -->
    <section>
      <!-- Pencarian nama -->
      <form class="flex gap-4" action="{{ route('katalog.index') }}" method="get" role="search">
        @foreach($selectedLayanan as $item)
          <input type="hidden" name="layanan[]" value="{{ $item }}" />
        @endforeach
        @if(request('kota'))
          <input type="hidden" name="kota" value="{{ request('kota') }}" />
        @endif

        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama fotografer…"
               class="min-w-0 flex-1 rounded-md border border-stone bg-paper px-4 py-2.5 text-xs placeholder:text-ink focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
        <button type="submit" class="rounded-md bg-olive px-8 py-2.5 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2 focus-visible:ring-offset-paper">Cari</button>
      </form>

      <p class="mt-4 text-[11px] text-ink/70">{{ $totalPaket }} paket dari {{ $fotografers->total() }} fotografer</p>

      <!-- Grid kartu -->
      <div class="mt-4 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($fotografers as $fg)
          @php
            $cover = $fg->portofolio_tersedia[0] ?? null;
          @endphp
          <article class="flex flex-col overflow-hidden rounded-lg border border-stone bg-white">
            <div class="aspect-[4/3] overflow-hidden bg-stone">
              @if($cover)
                <img src="{{ asset('storage/' . $cover) }}" alt="{{ $fg->user->nama }}" class="h-full w-full object-cover" />
              @endif
            </div>
            <div class="flex flex-1 flex-col p-4">
              <div class="flex items-center gap-3">
                @if($fg->path_foto_profil)
                  <img src="{{ asset('storage/' . $fg->path_foto_profil) }}" alt="{{ $fg->user->nama }}" class="h-8 w-8 shrink-0 rounded-full object-cover" />
                @else
                  <div class="h-8 w-8 shrink-0 rounded-full bg-stone"></div>
                @endif
                <div>
                  <h3 class="text-sm font-semibold">{{ $fg->user->nama }}</h3>
                  <p class="text-[10px] text-ink/60">{{ $fg->lokasi_domisili }}</p>
                </div>
              </div>
              <p class="mt-4 text-[11px] text-ink/70">
                {{ collect([$fg->jenis_layanan, $fg->gaya_foto])->filter()->implode(' · ') ?: 'Fotografi' }}
              </p>
              @if($fg->pengalaman)
                <p class="mt-1.5 text-[10px] font-medium text-moss">
                  {{ is_numeric($fg->pengalaman) ? 'Pengalaman ' . $fg->pengalaman . ' tahun' : $fg->pengalaman }}
                </p>
              @endif
              <div class="mt-3 flex flex-1 items-end justify-end border-t border-stone pt-6 text-[10px]">
                <a href="{{ route('katalog.show', $fg->id) }}" class="hover:text-moss">Lihat profil ↗</a>
              </div>
            </div>
          </article>
        @empty
          <div class="col-span-full rounded-lg border border-stone bg-white p-8 text-center text-xs text-ink/70">
            Tidak ada fotografer yang sesuai dengan pencarian Anda.
          </div>
        @endforelse
      </div>

      <!-- Paginasi -->
      @if($fotografers->hasPages())
        <nav class="mt-10 flex items-center justify-center gap-3 text-xs" aria-label="Halaman">
          @foreach($fotografers->getUrlRange(1, $fotografers->lastPage()) as $page => $url)
            @if($page == $fotografers->currentPage())
              <span aria-current="page" class="grid h-8 w-10 place-items-center rounded-md bg-olive text-white">{{ $page }}</span>
            @else
              <a href="{{ $url }}" class="grid h-8 w-10 place-items-center rounded-md border border-stone bg-linen hover:bg-stone">{{ $page }}</a>
            @endif
          @endforeach

          @if($fotografers->hasMorePages())
            <a href="{{ $fotografers->nextPageUrl() }}" class="grid h-8 items-center rounded-md border border-stone bg-linen px-4 hover:bg-stone">Selanjutnya →</a>
          @endif
        </nav>
      @endif
    </section>
  </div>
</main>
  </div>{{-- tutup background animasi --}}
@endsection