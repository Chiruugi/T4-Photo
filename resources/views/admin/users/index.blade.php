<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kelola akun — Ruang Admin T4 Photo</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet" />
  @include('layouts.favicons')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-paper font-sans text-ink antialiased">
<div class="lg:grid lg:min-h-screen lg:grid-cols-[213px_1fr]">

  <!-- ============ SIDEBAR ADMIN ============ -->
  @include('admin.partials.sidebar')

  <!-- ============ KONTEN ============ -->
  <main class="space-y-5 px-6 py-8 lg:px-8">
    <div class="mb-9 flex items-center justify-between gap-4">
      <h1 class="font-serif text-3xl">Kelola akun</h1>
      <a href="#tambah" class="shrink-0 rounded-md bg-olive px-8 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">+ Tambah akun</a>
    </div>

    {{-- Notifikasi Sukses / Error --}}
    @if (session('success'))
      <div class="rounded-lg border border-moss/30 bg-leaf px-4 py-3 text-xs text-moss">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="rounded-lg border border-clay/30 bg-red-50 px-4 py-3 text-xs text-clay">
        {{ session('error') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="rounded-lg border border-clay/30 bg-red-50 px-4 py-3 text-xs text-clay">
        <ul class="list-disc space-y-1 pl-4">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Filter & Pencarian --}}
    <form action="{{ route('admin.users.index') }}" method="get" class="rounded-lg border border-stone bg-white p-4" role="search">
      <div class="grid gap-4 md:grid-cols-[1fr_210px]">
        <div>
          <label for="cari" class="mb-2 block text-[11px] font-medium">Cari nama / email</label>
          <input
            id="cari"
            name="cari"
            type="search"
            value="{{ request('cari') }}"
            placeholder="Ketik nama atau email…"
            class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
          />
        </div>
        <div>
          <label for="role" class="mb-2 block text-[11px] font-medium">Role</label>
          <select
            id="role"
            name="role"
            onchange="this.form.submit()"
            class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive"
          >
            <option value="">Semua role</option>
            <option value="pelanggan" @selected(request('role') === 'pelanggan')>Pelanggan</option>
            <option value="fotografer" @selected(request('role') === 'fotografer')>Fotografer</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
          </select>
        </div>
      </div>
    </form>

    {{-- Daftar Pengguna (Maksimal 10 per halaman) --}}
    <section class="rounded-lg border border-stone bg-white" aria-labelledby="judul-daftar">
      <div class="flex items-center justify-between p-5">
        <h2 id="judul-daftar" class="text-xl font-medium">Daftar pengguna</h2>
        <span class="text-[11px] text-smoke">
          Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} akun
        </span>
      </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left text-xs">
          <thead class="bg-linen text-smoke">
            <tr>
              <th scope="col" class="px-5 py-4 font-normal">Nama</th>
              <th scope="col" class="px-5 py-4 font-normal">Email</th>
              <th scope="col" class="px-5 py-4 font-normal">No. WhatsApp</th>
              <th scope="col" class="px-5 py-4 font-normal">Role</th>
              <th scope="col" class="px-5 py-4 font-normal">Status</th>
              <th scope="col" class="px-5 py-4 font-normal">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone">
            @forelse ($users as $user)
              <tr class="hover:bg-mint {{ $editUser && $editUser->id === $user->id ? 'bg-mint' : '' }}">
                <td class="px-5 py-4">
                  <p class="font-medium">{{ $user->nama }}</p>
                  @if ($user->role === 'fotografer' && $user->profilFotografer)
                    <p class="mt-1 text-[10px] text-smoke">
                      {{ $user->profilFotografer->jenis_layanan ?? $user->profilFotografer->gaya_foto ?? 'Fotografer' }} · {{ $user->profilFotografer->lokasi_domisili }}
                    </p>
                  @endif
                </td>
                <td class="px-5 py-4">{{ $user->email }}</td>
                <td class="px-5 py-4">{{ $user->no_whatsapp }}</td>
                <td class="px-5 py-4 capitalize">{{ $user->role }}</td>
                <td class="px-5 py-4">
                  @if ($user->role !== 'admin')
                    @if ($user->is_active)
                      <span class="block w-[64px] rounded-md bg-leaf py-1.5 text-center text-[10px] text-moss">Aktif</span>
                    @else
                      <span class="block w-[64px] rounded-md bg-linen py-1.5 text-center text-[10px] text-clay">Nonaktif</span>
                    @endif
                  @else
                    <span class="text-[11px] text-smoke">—</span>
                  @endif
                </td>
                <td class="px-5 py-4">
                  @if ($user->role !== 'admin')
                    <div class="flex items-center gap-3">
                      <a
                        href="{{ route('admin.users.index', array_merge(request()->query(), ['edit' => $user->id])) }}#edit"
                        class="text-olive hover:underline"
                      >
                        Edit
                      </a>

                      <span class="text-stone">|</span>

                      <form action="{{ route('admin.users.toggleStatus', $user->id) }}" method="post" onsubmit="return confirm('Ubah status akun {{ $user->nama }}?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="{{ $user->is_active ? 'text-clay' : 'text-moss' }} hover:underline">
                          {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                      </form>
                    </div>
                  @else
                    <span class="text-[11px] text-smoke">Dilindungi</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-5 py-8 text-center text-smoke">Tidak ada pengguna yang sesuai dengan pencarian.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
    </div>

      {{-- Navigasi Halaman --}}
      @if ($users->hasPages())
        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-stone px-5 py-4 text-xs">
          <p class="text-[11px] text-smoke">
            Halaman <span class="font-medium text-ink">{{ $users->currentPage() }}</span> dari <span class="font-medium text-ink">{{ $users->lastPage() }}</span>
          </p>

          <div class="flex items-center gap-1.5">
            @if ($users->onFirstPage())
              <span class="cursor-not-allowed rounded-md border border-stone bg-paper px-3 py-1.5 text-smoke/50">← Sebelumnya</span>
            @else
              <a href="{{ $users->previousPageUrl() }}" class="rounded-md border border-stone bg-white px-3 py-1.5 text-ink transition hover:bg-linen">← Sebelumnya</a>
            @endif

            @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
              @if ($page == $users->currentPage())
                <span class="rounded-md bg-olive px-3 py-1.5 font-medium text-white">{{ $page }}</span>
              @else
                <a href="{{ $url }}" class="rounded-md border border-stone bg-white px-3 py-1.5 text-ink transition hover:bg-linen">{{ $page }}</a>
              @endif
            @endforeach

            @if ($users->hasMorePages())
              <a href="{{ $users->nextPageUrl() }}" class="rounded-md border border-stone bg-white px-3 py-1.5 text-ink transition hover:bg-linen">Selanjutnya →</a>
            @else
              <span class="cursor-not-allowed rounded-md border border-stone bg-paper px-3 py-1.5 text-smoke/50">Selanjutnya →</span>
            @endif
          </div>
        </div>
      @endif
    </section>

    {{-- Form Edit Akun & Reset Password (Muncul saat tombol Edit diklik) --}}
    @if ($editUser)
      <section id="edit" class="rounded-lg border-2 border-olive bg-white p-6" aria-labelledby="judul-edit">
        <div class="flex items-center justify-between gap-4">
          <div>
            <h2 id="judul-edit" class="text-xl font-medium">Edit akun: {{ $editUser->nama }}</h2>
            <p class="mt-1 text-[11px] text-smoke">Kosongkan kolom kata sandi baru jika pengguna tidak meminta reset password.</p>
          </div>
          <span class="rounded-md bg-linen px-4 py-1.5 text-[11px] capitalize text-smoke">Role: {{ $editUser->role }}</span>
        </div>

        <form action="{{ route('admin.users.update', $editUser->id) }}" method="post" class="mt-5">
          @csrf
          @method('PUT')

          <div class="grid gap-4 md:grid-cols-3">
            <div>
              <label for="e-nama" class="mb-2 block text-[11px] font-medium">Nama</label>
              <input id="e-nama" name="nama" type="text" value="{{ old('nama', $editUser->nama) }}" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
            </div>
            <div>
              <label for="e-email" class="mb-2 block text-[11px] font-medium">Email</label>
              <input id="e-email" name="email" type="email" value="{{ old('email', $editUser->email) }}" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
            </div>
            <div>
              <label for="e-wa" class="mb-2 block text-[11px] font-medium">No. WhatsApp</label>
              <input id="e-wa" name="no_whatsapp" type="tel" value="{{ old('no_whatsapp', $editUser->no_whatsapp) }}" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
            </div>
          </div>

          @if ($editUser->role === 'fotografer')
            <div class="mt-5 grid gap-4 md:grid-cols-2">
              <div>
                <label for="e-domisili" class="mb-2 block text-[11px] font-medium">Lokasi domisili</label>
                <input id="e-domisili" name="lokasi_domisili" type="text" value="{{ old('lokasi_domisili', $editUser->profilFotografer->lokasi_domisili ?? '') }}" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
              </div>
              <div>
                <label for="e-layanan" class="mb-2 block text-[11px] font-medium">Jenis layanan / spesialisasi</label>
                <input id="e-layanan" name="jenis_layanan" type="text" value="{{ old('jenis_layanan', $editUser->profilFotografer->jenis_layanan ?? $editUser->profilFotografer->gaya_foto ?? '') }}" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
              </div>
            </div>
          @endif

          <div class="mt-5 grid gap-4 md:grid-cols-3 md:items-end">
            <div>
              <label for="e-pass" class="mb-2 block text-[11px] font-medium">Kata sandi baru (opsional)</label>
              <div class="relative">
                <input id="e-pass" name="password" minlength="8" autocomplete="new-password" type="password" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-md border border-stone bg-paper py-3 pl-4 pr-10 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
                <button type="button" onclick="togglePassword('e-pass', this)" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute inset-y-0 right-0 flex items-center px-3 text-smoke hover:text-ink focus:outline-none">
                  <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                  </svg>
                </button>
              </div>
            </div>
            <div>
              <label for="e-pass-confirm" class="mb-2 block text-[11px] font-medium">Konfirmasi kata sandi baru</label>
              <div class="relative">
                <input id="e-pass-confirm" name="password_confirmation" minlength="8" autocomplete="new-password" type="password" placeholder="Ulangi kata sandi baru" class="w-full rounded-md border border-stone bg-paper py-3 pl-4 pr-10 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
                <button type="button" onclick="togglePassword('e-pass-confirm', this)" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" class="absolute inset-y-0 right-0 flex items-center px-3 text-smoke hover:text-ink focus:outline-none">
                  <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                  </svg>
                </button>
              </div>
            </div>
            <div class="flex gap-3">
              <a href="{{ route('admin.users.index', request()->except('edit')) }}" class="rounded-md border border-stone bg-white px-8 py-3 text-center text-xs transition hover:bg-linen">Batal</a>
              <button type="submit" class="flex-1 rounded-md bg-olive px-6 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">Simpan perubahan</button>
            </div>
          </div>
        </form>
      </section>
    @endif

    {{-- Form Tambah Akun Fotografer --}}
    <section id="tambah" class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-tambah">
      <div class="flex items-center justify-between gap-4">
        <h2 id="judul-tambah" class="text-xl font-medium">Tambah akun</h2>
        <span class="rounded-md bg-linen px-4 py-1.5 text-[11px] text-smoke">Role: Fotografer</span>
      </div>

      <form action="{{ route('admin.users.store') }}" method="post" class="mt-5">
        @csrf
        <div class="grid gap-4 md:grid-cols-3">
          <div>
            <label for="t-nama" class="mb-2 block text-[11px] font-medium">Nama</label>
            <input id="t-nama" name="nama" type="text" value="{{ $editUser ? '' : old('nama') }}" placeholder="Nama lengkap" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          </div>
          <div>
            <label for="t-email" class="mb-2 block text-[11px] font-medium">Email</label>
            <input id="t-email" name="email" type="email" value="{{ $editUser ? '' : old('email') }}" placeholder="Alamat email" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          </div>
          <div>
            <label for="t-wa" class="mb-2 block text-[11px] font-medium">No. WhatsApp</label>
            <input id="t-wa" name="no_whatsapp" type="tel" value="{{ $editUser ? '' : old('no_whatsapp') }}" placeholder="Contoh: 6281234567890" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          </div>
        </div>

        <div class="mt-5 grid gap-4 md:grid-cols-2">
          <div>
            <label for="t-domisili" class="mb-2 block text-[11px] font-medium">Lokasi domisili</label>
            <input id="t-domisili" name="lokasi_domisili" type="text" value="{{ $editUser ? '' : old('lokasi_domisili') }}" placeholder="Contoh: Depok & Jakarta Selatan" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          </div>
          <div>
            <label for="t-layanan" class="mb-2 block text-[11px] font-medium">Jenis layanan / spesialisasi</label>
            <input id="t-layanan" name="jenis_layanan" type="text" value="{{ $editUser ? '' : old('jenis_layanan') }}" placeholder="Contoh: Wisuda & Prewedding" required class="w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          </div>
        </div>

        <div class="mt-5 grid gap-4 md:grid-cols-3 md:items-end">
          <div>
            <label for="t-pass" class="mb-2 block text-[11px] font-medium">Kata sandi awal</label>
            <div class="relative">
              <input id="t-pass" name="password" minlength="8" autocomplete="new-password" type="password" placeholder="Minimal 8 karakter" required class="w-full rounded-md border border-stone bg-paper py-3 pl-4 pr-10 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
              <button type="button" onclick="togglePassword('t-pass', this)" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute inset-y-0 right-0 flex items-center px-3 text-smoke hover:text-ink focus:outline-none">
                <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
              </button>
            </div>
          </div>
          <div>
            <label for="t-pass-confirm" class="mb-2 block text-[11px] font-medium">Konfirmasi kata sandi</label>
            <div class="relative">
              <input id="t-pass-confirm" name="password_confirmation" minlength="8" autocomplete="new-password" type="password" placeholder="Ulangi kata sandi" required class="w-full rounded-md border border-stone bg-paper py-3 pl-4 pr-10 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
              <button type="button" onclick="togglePassword('t-pass-confirm', this)" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" class="absolute inset-y-0 right-0 flex items-center px-3 text-smoke hover:text-ink focus:outline-none">
                <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
              </button>
            </div>
          </div>
          <div class="flex gap-3">
            <button type="reset" class="rounded-md border border-stone bg-white px-8 py-3 text-xs transition hover:bg-linen focus:outline-none focus-visible:ring-2 focus-visible:ring-moss">Batal</button>
            <button type="submit" class="flex-1 rounded-md bg-olive px-6 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">Buat akun</button>
          </div>
        </div>
      </form>
    </section>

  </main>

</div>
<script>
  function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const eyeOpen = btn.querySelector('[data-eye-open]');
    const eyeClosed = btn.querySelector('[data-eye-closed]');

    if (input.type === 'password') {
      input.type = 'text';
      eyeOpen.classList.add('hidden');
      eyeClosed.classList.remove('hidden');
    } else {
      input.type = 'password';
      eyeOpen.classList.remove('hidden');
      eyeClosed.classList.add('hidden');
    }
  }
</script>
</body>
</html>