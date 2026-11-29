<aside class="flex flex-col bg-linen px-3 py-6 lg:sticky lg:top-0 lg:h-screen">
  <div class="px-3">
    <a href="{{ route('admin.dashboard') }}" class="font-serif text-3xl text-olive">t4 photo.</a>
    <p class="mt-4 text-[10px] font-medium uppercase tracking-wide text-ink/80">Ruang admin</p>
  </div>

  <nav class="mt-6 text-xs" aria-label="Menu admin">
    <ul class="space-y-2">
      <li>
        <a
          href="{{ route('admin.dashboard') }}"
          @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif
          class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}"
        >
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="4" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1"/></svg>
          Ringkasan
        </a>
      </li>
      <li>
        <a
          href="{{ Route::has('admin.pemesanan.index') ? route('admin.pemesanan.index') : '#' }}"
          @if(request()->routeIs('admin.pemesanan.*')) aria-current="page" @endif
          class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('admin.pemesanan.*') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}"
        >
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/></svg>
          Semua pesanan
        </a>
      </li>
      <li>
        <a
          href="{{ Route::has('admin.pembayaran.index') ? route('admin.pembayaran.index') : '#' }}"
          @if(request()->routeIs('admin.pembayaran.*')) aria-current="page" @endif
          class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('admin.pembayaran.*') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}"
        >
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/></svg>
          Verifikasi pembayaran
        </a>
      </li>
      <li>
        <a
          href="{{ Route::has('admin.hasil.index') ? route('admin.hasil.index') : '#' }}"
          @if(request()->routeIs('admin.hasil.*')) aria-current="page" @endif
          class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('admin.hasil.*') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}"
        >
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="M4 18l5-5 4 4 3-3 4 4"/></svg>
          Pemeriksaan hasil
        </a>
      </li>
      <li>
      <li>
        <a
          href="{{ Route::has('admin.rekap.index') ? route('admin.rekap.index') : '#' }}"
          @if(request()->routeIs('admin.rekap.index*')) aria-current="page" @endif
          class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('admin.rekap.index*') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}"
        >
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="4" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1"/></svg>
          Rekap transaksi
        </a>
      </li>
      <li>
        <a
          href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}"
          @if(request()->routeIs('admin.users.*')) aria-current="page" @endif
          class="flex items-center gap-3 rounded-md px-3 py-3 {{ request()->routeIs('admin.users.*') ? 'bg-olive text-white' : 'text-smoke hover:bg-cream' }}"
        >
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="4" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1"/></svg>
          Kelola akun
        </a>
      </li>
    </ul>
  </nav>

  <!-- Profil admin + keluar -->
  <div class="mt-10 border-t border-stone px-3 pt-5 lg:mt-auto lg:mx-1">
    <p class="text-xs font-semibold">{{ auth()->user()->nama ?? 'Admin T4 Photo' }}</p>
    <p class="mt-2 text-[11px] text-smoke">Administrator</p>
    <form action="{{ route('logout') }}" method="POST" class="mt-6">
      @csrf
      <button type="submit" class="flex items-center gap-2 text-[11px] text-smoke hover:text-moss">
        Keluar akun <span aria-hidden="true">↗</span>
      </button>
    </form>
  </div>
</aside>