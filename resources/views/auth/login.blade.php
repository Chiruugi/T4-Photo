<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Masuk — T4 Photo</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet" />
  @include('layouts.favicons')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-paper font-sans text-ink antialiased">
<div class="grid min-h-screen lg:grid-cols-[45%_55%]">

  <!-- ============ PANEL GAMBAR (kiri) ============ -->
  <aside class="relative isolate hidden overflow-hidden bg-stone lg:block">
    @if(file_exists(public_path('assets/images/auth.png')))
      <img src="{{ asset('assets/images/auth.png') }}" alt="T4 Photo" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-deep/40 via-deep/10 to-deep/70"></div>

    <div class="flex h-full flex-col justify-between p-12 text-white">
      <a href="{{ route('home') }}" class="font-serif text-3xl">t4 photo.</a>
      <div>
        <p class="font-serif text-5xl leading-tight">Untuk momen<br />yang tak terulang.</p>
        <p class="mt-6 text-sm text-white/90">Simpan cerita Anda bersama fotografer pilihan.</p>
      </div>
    </div>
  </aside>

  <!-- ============ PANEL FORM (kanan) ============ -->
  <main class="flex flex-col px-6 py-10 sm:px-12 lg:px-20">
    <a href="{{ route('home') }}" class="flex items-center gap-2 text-[11px] text-ink/80 hover:text-moss">
      <span aria-hidden="true">←</span> Kembali ke beranda
    </a>

    <div class="mx-auto flex w-full max-w-[520px] flex-1 flex-col justify-center py-12">
      <h1 class="font-serif text-4xl">Masuk ke akun Anda</h1>
      <p class="mt-3 text-sm text-ink/70">Masuk untuk melanjutkan cerita Anda.</p>

      <!-- Tab Daftar / Masuk -->
      <nav class="mt-8 flex gap-3" aria-label="Pilih halaman akun">
        <a href="{{ route('register') }}" class="flex-1 rounded-md border border-stone bg-paper px-4 py-3 text-center text-xs hover:bg-linen">Daftar</a>
        <a href="{{ route('login') }}" class="flex-1 rounded-md bg-olive px-4 py-3 text-center text-xs text-white" aria-current="page">Masuk</a>
      </nav>

      @if(session('status'))
        <div class="mt-6 rounded-md border border-moss/30 bg-linen px-4 py-3 text-xs text-moss">
          {{ session('status') }}
        </div>
      @endif

      <form action="{{ route('login') }}" method="post" class="mt-10">
        @csrf

        <div>
          <label for="email" class="text-[11px] font-medium">Alamat email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required autofocus
                 class="mt-2 w-full rounded-md border border-stone bg-white px-4 py-3 text-xs placeholder:text-ink/60 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          @error('email')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="mt-6">
          <label for="password" class="text-[11px] font-medium">Kata sandi</label>
          <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi Anda" required
                 class="mt-2 w-full rounded-md border border-stone bg-white px-4 py-3 text-xs placeholder:text-ink/60 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          @error('password')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        @php
          $waAdminRaw = \App\Models\User::where('role', 'admin')
              ->where('is_active', true)
              ->value('no_whatsapp') ?? '6281200000001';
          $waAdmin = preg_replace('/[^0-9]/', '', $waAdminRaw);
          if (str_starts_with($waAdmin, '0')) {
              $waAdmin = '62' . substr($waAdmin, 1);
          }
          $infoEmail = old('email') ? ' (Email: ' . old('email') . ')' : '';
          $pesanLupaSandi = urlencode("Halo Admin T4 Photo, saya lupa kata sandi akun saya{$infoEmail}. Mohon bantuan untuk reset kata sandi.");
        @endphp

        <div class="mt-5 flex items-center justify-between text-[11px]">
          <label class="flex items-center gap-2 text-ink/80">
            <input type="checkbox" name="remember" class="check shrink-0" />
            <span>Ingat saya</span>
          </label>
          <a href="https://wa.me/{{ $waAdmin }}?text={{ $pesanLupaSandi }}"
             target="_blank"
             rel="noopener noreferrer"
             class="text-moss hover:underline">
            Lupa kata sandi?
          </a>
        </div>

        <button type="submit" class="mt-6 flex w-full items-center justify-between rounded-md bg-olive px-4 py-3.5 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
          <span>Masuk</span> <span aria-hidden="true">→</span>
        </button>
      </form>
    </div>
  </main>

</div>
</body>
</html>