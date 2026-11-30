@extends('layouts.public')

@section('title', 'T4 Photo — Momen berlalu. Kenangan tinggal.')

@section('content')
<main>
  <!-- ============ HERO ============ -->
  <section class="relative isolate overflow-hidden bg-ink">
    <div class="absolute inset-0 -z-10 bg-stone">
      @if(file_exists(public_path('assets/images/hero.png')))
        <img src="{{ asset('assets/images/hero.png') }}" alt="Hero T4 Photo"
     class="h-full w-full object-cover"
     style="object-position: center top;" />
      @endif
    </div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink/80 via-ink/30 to-transparent"></div>

    <div class="mx-auto flex min-h-[220px] max-w-[1120px] flex-col justify-center px-6 py-16 text-white md:min-h-[480px]">
      <p class="mb-8 text-[10px] tracking-wider text-white/80">FOTOGRAFER PILIHAN, CERITA PILIHAN ANDA</p>
      <h1 class="font-serif text-5xl leading-tight md:text-6xl">
        Momen berlalu.<br />Kenangan tinggal.
      </h1>
      <p class="mt-6 max-w-sm text-xs leading-relaxed text-white/85">
        Dari hari wisuda hingga janji selamanya. Temukan fotografer yang memahami cerita Anda di T4 Photo.
      </p>
    </div>
  </section>

    <!-- ============ AREA BACKGROUND ANIMASI ============ -->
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

  <!-- ============ FORM PENCARIAN ============ -->
  <section class="mx-auto max-w-[1120px] px-6 py-6">
    <form class="grid items-center gap-4 rounded-lg border border-stone bg-white p-6 shadow-sm md:grid-cols-[1fr_1fr_auto] md:gap-8"
          action="{{ route('katalog.index') }}"
          method="get">
      <label class="block border-b border-stone pb-2 md:border-b-0 md:border-r md:pb-0 md:pr-6">
        <span class="block text-[10px] font-medium tracking-wider text-ink/70">JENIS LAYANAN</span>
        <div class="relative mt-2 flex items-center">
          <select name="layanan"
                  class="w-full cursor-pointer appearance-none border-0 bg-transparent bg-none p-0 pr-6 text-xs font-medium text-ink focus:ring-0">
            <option value="">Semua jenis layanan</option>
            @foreach($listLayanan as $layanan)
              <option value="{{ $layanan }}" @selected(request('layanan') === $layanan)>{{ $layanan }}</option>
            @endforeach
          </select>
          <svg class="pointer-events-none absolute right-0 h-4 w-4 text-ink/60" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
          </svg>
        </div>
      </label>

      <label class="block">
        <span class="block text-[10px] font-medium tracking-wider text-ink/70">LOKASI</span>
        <div class="relative mt-2 flex items-center">
          <select name="kota"
                  class="w-full cursor-pointer appearance-none border-0 bg-transparent bg-none p-0 pr-6 text-xs font-medium text-ink focus:ring-0">
            <option value="">Semua lokasi</option>
            @foreach($listDomisili as $kota)
              <option value="{{ $kota }}" @selected(request('kota') === $kota)>{{ $kota }}</option>
            @endforeach
          </select>
          <svg class="pointer-events-none absolute right-0 h-4 w-4 text-ink/60" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
          </svg>
        </div>
      </label>

      <button type="submit"
              class="rounded-md bg-olive px-8 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-wheat">
        Cari fotografer
      </button>
    </form>
  </section>

  <!-- ============ KEUNGGULAN ============ -->
  <section class="mx-auto max-w-[1120px] px-6 py-8">
    <ul class="grid gap-4 text-xs text-ink/90 md:grid-cols-3 md:text-center">
      <li class="flex items-center gap-2 md:justify-center">
        <svg class="h-4 w-4 text-moss" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5L16 9.5"/></svg>
        Fotografer terverifikasi
      </li>
      <li class="flex items-center gap-2 md:justify-center">
        <svg class="h-4 w-4 text-moss" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        Paket &amp; harga transparan
      </li>
      <li class="flex items-center gap-2 md:justify-center">
        <svg class="h-4 w-4 text-moss" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="7" width="18" height="13" rx="2"/><circle cx="12" cy="13.5" r="3.5"/><path d="M8 7l1.5-3h5L16 7"/></svg>
        Portofolio sebelum memesan
      </li>
    </ul>
  </section>

  <!-- ============ MOMEN SPESIAL ============ -->
  <section class="mx-auto max-w-[1120px] px-6 py-10">
    <p class="text-[10px] tracking-wider">UNTUK SETIAP CERITA</p>
    <h2 class="mt-3 font-serif text-3xl">Apa momen spesial Anda?</h2>

    <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
      @foreach(['Wisuda' => 'wisuda.png', 'Keluarga' => 'keluarga.png', 'Pernikahan' => 'pernikahan.png', 'Komersial' => 'komersial.png'] as $kategori => $gambar)
        <a href="{{ route('katalog.index', ['layanan' => $kategori]) }}" class="group block">
          <div class="aspect-[4/5] overflow-hidden rounded-lg bg-stone">
            @if(file_exists(public_path('assets/images/' . $gambar)))
              <img src="{{ asset('assets/images/' . $gambar) }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" alt="{{ $kategori }}" />
            @endif
          </div>
          <p class="mt-3 text-sm">{{ $kategori }}</p>
        </a>
      @endforeach
            </div>
  </section>

  <!-- ============ FOTOGRAFER PILIHAN ============ -->
 <section id="fotografer">
  <div class="mx-auto max-w-[1120px] px-6 py-12">
      <div class="flex items-end justify-between">
        <div>
          <p class="text-[10px] tracking-wider">KURASI T4 PHOTO</p>
          <h2 class="mt-3 font-serif text-3xl">Fotografer pilihan</h2>
        </div>
        <a href="{{ route('katalog.index') }}" class="rounded-md border border-line bg-white px-4 py-2 text-xs transition hover:bg-mist">Semua fotografer ↗</a>
      </div>

      <div class="mt-8 grid gap-6 md:grid-cols-3">
        @forelse($fotograferPilihan as $fg)
          @php
            $cover = $fg->portofolio_tersedia[0] ?? null;
          @endphp
          <article class="overflow-hidden rounded-lg border border-stone bg-white">
            <div class="aspect-[16/9] overflow-hidden bg-stone">
              @if($cover)
                <img src="{{ asset('storage/' . $cover) }}" alt="{{ $fg->user->nama }}" class="h-full w-full object-cover" />
              @endif
            </div>
            <div class="p-4">
              <div class="flex items-center gap-3">
                @if($fg->path_foto_profil)
                  <img src="{{ asset('storage/' . $fg->path_foto_profil) }}" alt="{{ $fg->user->nama }}" class="h-9 w-9 shrink-0 rounded-full object-cover" />
                @else
                  <div class="h-9 w-9 shrink-0 rounded-full bg-wheat"></div>
                @endif
                <div>
                  <h3 class="text-sm font-semibold">{{ $fg->user->nama }}</h3>
                  <p class="text-[10px] text-sand">{{ $fg->lokasi_domisili }}</p>
                </div>
              </div>
              <div class="mt-4 flex items-center justify-between border-t border-line pt-3 text-[10px]">
                <span>{{ collect([$fg->jenis_layanan, $fg->gaya_foto])->filter()->implode(' · ') ?: 'Fotografi' }}</span>
                <a href="{{ route('katalog.show', $fg->id) }}" class="hover:text-moss">Lihat profil ↗</a>
              </div>
            </div>
          </article>
        @empty
          <p class="col-span-3 text-xs text-ink/70">Belum ada fotografer aktif yang tersedia.</p>
        @endforelse
      </div>
    </div>
  </section>

  <!-- ============ CARA MEMESAN ============ -->
  <section class="mx-auto max-w-[1120px] px-6 py-14">
    <p class="text-[10px] tracking-wider">DARI RENCANA JADI KENANGAN</p>
    <h2 class="mt-3 font-serif text-3xl">Cara memesan</h2>

    <ol class="mt-10 grid gap-8 md:grid-cols-4">
      <li>
        <div class="flex items-center gap-4"><span class="font-serif text-xl text-sand">01</span><span class="h-px flex-1 bg-line"></span></div>
        <h3 class="mt-4 text-sm font-medium">Temukan &amp; ajukan</h3>
        <p class="mt-2 text-[11px] leading-relaxed text-ink/70">Pilih fotografer dan paket, lalu kirim kebutuhan pemotretan Anda.</p>
      </li>
      <li>
        <div class="flex items-center gap-4"><span class="font-serif text-xl text-sand">02</span><span class="h-px flex-1 bg-line"></span></div>
        <h3 class="mt-4 text-sm font-medium">Sepakati detail</h3>
        <p class="mt-2 text-[11px] leading-relaxed text-ink/70">Diskusikan jadwal, lokasi, dan harga melalui WhatsApp setelah mengajukan.</p>
      </li>
      <li>
        <div class="flex items-center gap-4"><span class="font-serif text-xl text-sand">03</span><span class="h-px flex-1 bg-line"></span></div>
        <h3 class="mt-4 text-sm font-medium">Bayar DP &amp; sesi foto</h3>
        <p class="mt-2 text-[11px] leading-relaxed text-ink/70">Bayar setelah invoice diterbitkan. Sesi siap setelah DP diverifikasi admin.</p>
      </li>
      <li>
        <div class="flex items-center gap-4"><span class="font-serif text-xl text-sand">04</span><span class="h-px flex-1 bg-line"></span></div>
        <h3 class="mt-4 text-sm font-medium">Lunasi &amp; terima hasil</h3>
        <p class="mt-2 text-[11px] leading-relaxed text-ink/70">Admin memeriksa hasil, menagih pelunasan, lalu mengirim tautan foto.</p>
      </li>
        </ol>
  </section>

  <!-- ============ TENTANG KAMI ============ -->
 <section id="tentang">
  <div class="mx-auto max-w-[1120px] px-6 py-14">
      <div class="grid gap-8 md:grid-cols-2">
        <div>
          <p class="text-[10px] tracking-wider">TENTANG KAMI</p>
          <h2 class="mt-6 font-serif text-4xl leading-snug">Cerita Anda di<br />Lensa yang tepat.</h2>
        </div>
        <div class="space-y-5 text-xs leading-relaxed">
          <p>T4 Photo mempertemukan Anda dengan fotografer untuk mengabadikan momen yang berarti—dari wisuda, keluarga, dan pernikahan, hingga kebutuhan komersial.</p>
          <p class="text-ink/70">Kami memudahkan Anda menemukan gaya foto yang sesuai, membandingkan paket, dan mengikuti proses pemesanan dengan lebih terarah, dari permintaan hingga hasil diterima.</p>
        </div>
      </div>

      <div class="mt-12 grid gap-8 border-t border-line pt-8 md:grid-cols-3">
        <div>
          <div class="flex items-baseline gap-4"><span class="font-serif text-lg text-sand">01</span><h3 class="text-sm font-medium">Temukan gaya Anda</h3></div>
          <p class="mt-4 text-[11px] leading-relaxed text-ink/70">Jelajahi profil dan portofolio fotografer terverifikasi sebelum memilih paket yang sesuai dengan kebutuhan Anda.</p>
        </div>
        <div>
          <div class="flex items-baseline gap-4"><span class="font-serif text-lg text-sand">02</span><h3 class="text-sm font-medium">Pesan dengan lebih jelas</h3></div>
          <p class="mt-4 text-[11px] leading-relaxed text-ink/70">Sepakati detail langsung dengan fotografer. Invoice dan verifikasi pembayaran dikelola admin agar setiap tahap mudah dipantau.</p>
        </div>
        <div>
          <div class="flex items-baseline gap-4"><span class="font-serif text-lg text-sand">03</span><h3 class="text-sm font-medium">Simpan momen berarti</h3></div>
          <p class="mt-4 text-[11px] leading-relaxed text-ink/70">Setelah sesi dan pemeriksaan hasil, admin mengirim tautan foto kepada Anda setelah pelunasan terverifikasi.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ FAQ ============ -->
  <section id="faq" class="mx-auto max-w-[1120px] px-6 py-14">
    <div class="grid gap-10 md:grid-cols-[1fr_1.4fr]">
      <div>
        <p class="text-[10px] tracking-wider">MASIH INGIN TAHU?</p>
        <h2 class="mt-5 font-serif text-4xl leading-snug">Sebelum Anda<br />memesan.</h2>
        <p class="mt-5 max-w-[200px] text-[11px] leading-relaxed text-ink/70">Jawaban untuk pertanyaan yang sering ditanyakan tentang T4 Photo.</p>
      </div>

      <div class="divide-y divide-line">
        <details open class="py-4">
          <summary class="flex cursor-pointer items-center justify-between text-xs font-medium">
            Apakah saya bisa melihat portofolio tanpa akun?
            <span class="faq-minus">−</span><span class="faq-plus">+</span>
          </summary>
          <p class="mt-3 text-[11px] leading-relaxed text-ink/70">Bisa. Jelajahi katalog dan profil secara bebas. Anda hanya perlu masuk atau mendaftar saat mengajukan pemesanan.</p>
        </details>
        <details class="py-4">
          <summary class="flex cursor-pointer items-center justify-between text-xs font-medium">
            Kapan saya bisa menghubungi fotografer?
            <span class="faq-minus">−</span><span class="faq-plus">+</span>
          </summary>
          <p class="mt-3 text-[11px] leading-relaxed text-ink/70">Setelah Anda mengirim formulir pengajuan pemesanan, tombol menuju WhatsApp fotografer akan langsung muncul di halaman detail pesanan Anda.</p>
        </details>
        <details class="py-4">
          <summary class="flex cursor-pointer items-center justify-between text-xs font-medium">
            Bagaimana pembayaran DP dan pelunasan?
            <span class="faq-minus">−</span><span class="faq-plus">+</span>
          </summary>
          <p class="mt-3 text-[11px] leading-relaxed text-ink/70">Setelah fotografer menyetujui pesanan, tagihan DP diterbitkan. Anda mengunggah bukti transfer DP untuk diverifikasi admin sebelum sesi, lalu mengunggah bukti pelunasan setelah sesi selesai.</p>
        </details>
        <details class="py-4">
          <summary class="flex cursor-pointer items-center justify-between text-xs font-medium">
            Bagaimana saya menerima hasil foto?
            <span class="faq-minus">−</span><span class="faq-plus">+</span>
          </summary>
          <p class="mt-3 text-[11px] leading-relaxed text-ink/70">Fotografer mengunggah tautan Google Drive hasil foto ke sistem. Setelah hasil diperiksa admin dan pelunasan diverifikasi, tautan unduhan akan terbuka di halaman detail pesanan Anda.</p>
                    </details>
      </div>
    </div>
  </section>
  </div>{{-- tutup background beranda --}}
</main>
@endsection