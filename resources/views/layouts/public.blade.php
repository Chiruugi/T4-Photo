<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'T4 Photo — Momen berlalu. Kenangan tinggal.')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet" />

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-paper font-sans text-ink antialiased">

  <!-- ============ NAVBAR ============ -->
  <header class="@yield('header_class', 'bg-paper')">
    <nav class="mx-auto flex max-w-[1120px] items-center justify-between px-6 py-4">
      <a href="{{ route('home') }}" class="flex items-baseline gap-2" aria-label="T4 Photo">
        <span class="font-serif text-2xl">t4</span>
        <span class="text-[10px] font-semibold tracking-widest">PHOTO</span>
      </a>

      <ul class="hidden items-center gap-10 text-xs md:flex">
        <li>
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'font-medium' : 'hover:text-moss' }}">
            Beranda
          </a>
        </li>
        <li>
          <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') ? 'font-medium' : 'hover:text-moss' }}">
            Cari fotografer
          </a>
        </li>
        <li>
          <a href="{{ route('home') }}#tentang" class="hover:text-moss">Tentang kami</a>
        </li>
      </ul>

      <div class="flex items-center gap-6 text-xs">
        @guest
          <a href="{{ route('login') }}" class="hover:text-moss">Masuk</a>
          <a href="{{ route('register') }}" class="rounded-md bg-olive px-6 py-2.5 text-white transition hover:bg-moss">Daftar</a>
        @else
          <div x-data="{ open: false }" class="relative">
            <button type="button" @click="open = ! open" @click.outside="open = false"
                    class="inline-flex items-center gap-1.5 rounded-md border border-line bg-white px-4 py-2 text-xs font-medium text-ink transition hover:bg-mist">
              <span>{{ auth()->user()->nama }}</span>
              <svg class="h-3.5 w-3.5 text-ink/60" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
              </svg>
            </button>
            <div x-show="open" x-transition style="display: none;"
                 class="absolute right-0 z-50 mt-2 w-52 rounded-lg border border-stone bg-white py-1.5 shadow-lg">
              @if(auth()->user()->role === 'pelanggan')
                <a href="{{ route('pelanggan.pesanan.index') }}"
                   class="block px-4 py-2 text-xs {{ request()->routeIs('pelanggan.pesanan.*') ? 'bg-linen font-medium text-olive' : 'hover:bg-linen' }}">
                  Pesanan Saya
                </a>
                <a href="{{ route('pelanggan.dashboard') }}"
                   class="block px-4 py-2 text-xs {{ request()->routeIs('pelanggan.dashboard') ? 'bg-linen font-medium text-olive' : 'hover:bg-linen' }}">
                  Profil Akun
                </a>
              @elseif(auth()->user()->role === 'fotografer')
                <a href="{{ route('fotografer.dashboard') }}" class="block px-4 py-2 text-xs hover:bg-linen">Dashboard</a>
                <a href="{{ route('fotografer.profil.edit') }}" class="block px-4 py-2 text-xs hover:bg-linen">Profil &amp; Portofolio</a>
                <a href="{{ route('fotografer.paket.index') }}" class="block px-4 py-2 text-xs hover:bg-linen">Paket Layanan</a>
                <a href="{{ route('fotografer.pemesanan.index') }}" class="block px-4 py-2 text-xs hover:bg-linen">Pesanan Masuk</a>
              @elseif(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-xs hover:bg-linen">Dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-xs hover:bg-linen">Kelola Pengguna</a>
                <a href="{{ route('admin.pembayaran.index') }}" class="block px-4 py-2 text-xs hover:bg-linen">Verifikasi Pembayaran</a>
                <a href="{{ route('admin.rekap.index') }}" class="block px-4 py-2 text-xs hover:bg-linen">Rekap Transaksi</a>
              @endif

              <div class="my-1 border-t border-line"></div>

              @if(auth()->user()->role !== 'pelanggan')
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-xs hover:bg-linen">Profil Akun</a>
              @endif

              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full px-4 py-2 text-left text-xs text-clay hover:bg-linen">
                  Keluar
                </button>
              </form>
            </div>
          </div>
        @endguest
      </div>
    </nav>
  </header>

  @yield('content')

  <!-- ============ FOOTER ============ -->
  <footer class="bg-linen">
    <div class="mx-auto grid max-w-[1120px] gap-10 px-6 py-12 md:grid-cols-[1fr_auto_auto] md:gap-24">
      <div>
        <p class="font-serif text-2xl text-olive">t4 photo.</p>
        <p class="mt-3 text-[11px] leading-relaxed text-ink/70">Setiap momen, punya cerita.<br />Temukan fotografer untuk mengabadikannya.</p>
      </div>
      <div>
        <h4 class="text-xs font-semibold">Jelajahi</h4>
        <ul class="mt-4 space-y-3 text-[11px] text-ink/70">
          <li><a href="{{ route('katalog.index') }}" class="hover:text-moss">Cari fotografer</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-xs font-semibold">Informasi</h4>
        <ul class="mt-4 space-y-3 text-[11px] text-ink/70">
          <li><a href="{{ route('home') }}#tentang" class="hover:text-moss">Tentang kami</a></li>
          <li><a href="{{ route('home') }}#faq" class="hover:text-moss">Bantuan &amp; FAQ</a></li>
          <li><a href="https://wa.me/6281200000001" target="_blank" class="hover:text-moss">Hubungi admin</a></li>
        </ul>
      </div>
    </div>
  </footer>

</body>
</html>