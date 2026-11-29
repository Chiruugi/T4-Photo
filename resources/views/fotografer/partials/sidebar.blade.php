<aside class="flex flex-col bg-linen px-3 py-6 lg:sticky lg:top-0 lg:h-screen">
  <div class="px-3">
    <a href="{{ route('home') }}" class="font-serif text-3xl text-olive">t4 photo.</a>
    <p class="mt-4 text-[10px] font-medium uppercase tracking-wide text-ink/80">Ruang fotografer</p>
  </div>

  <nav class="mt-6 text-xs" aria-label="Menu fotografer">
    <ul class="space-y-2">
      <li>
        <a href="{{ route('fotografer.dashboard') }}"
           @if (request()->routeIs('fotografer.dashboard')) aria-current="page" @endif
           class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('fotografer.dashboard') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}">
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <rect x="4" y="4" width="6.5" height="6.5" rx="1"/>
            <rect x="13.5" y="4" width="6.5" height="6.5" rx="1"/>
            <rect x="4" y="13.5" width="6.5" height="6.5" rx="1"/>
            <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1"/>
          </svg>
          Riwayat layanan
        </a>
      </li>
      <li>
        <a href="{{ route('fotografer.pemesanan.index') }}"
           @if (request()->routeIs('fotografer.pemesanan.*')) aria-current="page" @endif
           class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('fotografer.pemesanan.*') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}">
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="2"/>
            <path d="M3 7l9 6 9-6"/>
          </svg>
          Permintaan &amp; pesanan
        </a>
      </li>
      <li>
       <a href="{{ route('fotografer.hasilpesan.index') }}"
          @if (request()->routeIs('fotografer.hasilpesan.*')) aria-current="page" @endif
          class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('fotografer.hasilpesan.*') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}"><svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <rect x="5" y="3" width="14" height="18" rx="2"/>
            <path d="M9 8h6M9 12h6M9 16h4"/>
          </svg>
          Pesanan &amp; hasil
        </a>
      </li>
      <li>
        <a href="{{ route('fotografer.profil.edit') }}"
          @if (request()->routeIs('fotografer.profil.*', 'fotografer.paket.*')) aria-current="page" @endif
          class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('fotografer.profil.*', 'fotografer.paket.*') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}">
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21c0-4 3.5-7 8-7s8 3 8 7"/>
          </svg>
          Profil &amp; layanan
        </a>
      </li>
    </ul>
  </nav>

  <div class="mt-10 border-t border-stone px-3 pt-5 lg:mx-1 lg:mt-auto">
    <p class="text-xs font-semibold">{{ auth()->user()->nama }}</p>
    <p class="mt-2 text-[11px] text-smoke">Fotografer</p>
    <form action="{{ route('logout') }}" method="post" class="mt-6">
      @csrf
      <button type="submit" class="flex items-center gap-2 text-[11px] text-smoke hover:text-moss">
        Keluar akun <span aria-hidden="true">↗</span>
      </button>
    </form>
  </div>
</aside>