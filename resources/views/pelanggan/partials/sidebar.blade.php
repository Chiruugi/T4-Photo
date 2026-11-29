<aside class="rounded-lg border border-stone bg-white p-4 lg:min-h-[556px]" aria-label="Menu akun">
  <p class="border-b border-stone px-2 pb-3 text-base font-semibold">{{ auth()->user()->nama }}</p>

  <nav class="mt-4 text-xs">
    <ul class="space-y-2">
      <li>
        <a href="{{ route('pelanggan.dashboard') }}"
           @if(request()->routeIs('pelanggan.dashboard')) aria-current="page" @endif
           class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('pelanggan.dashboard') ? 'bg-olive text-white' : 'text-black hover:bg-linen' }}">
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.5-7 8-7s8 3 8 7"/>
          </svg>
          Profil saya
        </a>
      </li>
      <li>
        <a href="{{ route('pelanggan.pesanan.index') }}"
           @if(request()->routeIs('pelanggan.pesanan.*') || request()->routeIs('pelanggan.pemesanan.*')) aria-current="page" @endif
           class="flex items-center gap-3 rounded-md px-3 py-3 {{ (request()->routeIs('pelanggan.pesanan.*') || request()->routeIs('pelanggan.pemesanan.*')) ? 'bg-olive text-white' : 'text-black hover:bg-linen' }}">
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/>
          </svg>
          Pesanan saya
        </a>
      </li>
    </ul>

    <form action="{{ route('logout') }}" method="POST" class="mt-4 border-t border-stone pt-4">
      @csrf
      <button type="submit"
              class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-left text-clay hover:bg-linen focus:outline-none focus-visible:ring-2 focus-visible:ring-clay">
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
          <path d="M9 4H5a1 1 0 00-1 1v14a1 1 0 001 1h4"/><path d="M14 8l4 4-4 4M18 12H9"/>
        </svg>
        Keluar akun
      </button>
    </form>
  </nav>
</aside>