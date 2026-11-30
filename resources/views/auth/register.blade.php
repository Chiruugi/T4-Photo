<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar — T4 Photo</title>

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
        <p class="mt-4 text-sm text-white/90">Simpan cerita Anda bersama fotografer pilihan.</p>
      </div>
    </div>
  </aside>

  <!-- ============ PANEL FORM (kanan) ============ -->
  <main class="flex flex-col px-6 py-5 sm:px-12 lg:px-20">
    <a href="{{ route('home') }}" class="flex items-center gap-2 text-[11px] text-ink/80 hover:text-moss">
      <span aria-hidden="true">←</span> Kembali ke beranda
    </a>

    <div class="mx-auto flex w-full max-w-[520px] flex-1 flex-col justify-center py-3">
      <h1 class="font-serif text-3xl">Buat akun pelanggan</h1>
      <p class="mt-2 text-sm text-ink/70">Buat akun pelanggan untuk memesan fotografer.</p>

      <!-- Tab Daftar / Masuk -->
      <nav class="mt-5 flex gap-3" aria-label="Pilih halaman akun">
        <a href="{{ route('register') }}" class="flex-1 rounded-md bg-olive px-4 py-3 text-center text-xs text-white" aria-current="page">Daftar</a>
        <a href="{{ route('login') }}" class="flex-1 rounded-md border border-stone bg-paper px-4 py-3 text-center text-xs hover:bg-linen">Masuk</a>
      </nav>

      <form action="{{ route('register') }}" method="post" class="mt-5">
        @csrf

        <div>
          <label for="nama" class="text-[11px] font-medium">Nama lengkap</label>
          <input id="nama" name="nama" type="text" value="{{ old('nama') }}" autocomplete="name" placeholder="Nama lengkap Anda" required autofocus
                 class="mt-1.5 w-full rounded-md border border-stone bg-white px-4 py-2.5 text-xs placeholder:text-ink/60 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          @error('nama')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="mt-4">
          <label for="email" class="text-[11px] font-medium">Alamat email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required
                 class="mt-1.5 w-full rounded-md border border-stone bg-white px-4 py-2.5 text-xs placeholder:text-ink/60 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          @error('email')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="mt-4">
          <label for="no_whatsapp" class="text-[11px] font-medium">Nomor WhatsApp Aktif</label>
          <input id="no_whatsapp" name="no_whatsapp" type="tel" inputmode="numeric" value="{{ old('no_whatsapp') }}" autocomplete="tel" placeholder="628xxxxxxxxxx" required
                 class="mt-1.5 w-full rounded-md border border-stone bg-white px-4 py-2.5 text-xs placeholder:text-ink/60 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          @error('no_whatsapp')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="mt-4">
          <label for="password" class="text-[11px] font-medium">Kata sandi</label>
          <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" placeholder="Buat kata sandi" required aria-describedby="password-hint"
                 class="mt-1.5 w-full rounded-md border border-stone bg-white px-4 py-2.5 text-xs placeholder:text-ink/60 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          <p id="password-hint" class="mt-1 text-[10px] text-ink/70">Minimal 8 karakter, kombinasi huruf dan angka.</p>
          @error('password')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="mt-4">
          <label for="password_confirmation" class="text-[11px] font-medium">Konfirmasi kata sandi</label>
          <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" placeholder="Ulangi kata sandi" required
                 class="mt-1.5 w-full rounded-md border border-stone bg-white px-4 py-2.5 text-xs placeholder:text-ink/60 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          @error('password_confirmation')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <button type="submit" class="mt-5 flex w-full items-center justify-between rounded-md bg-olive px-4 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
          <span>Buat akun pelanggan</span> <span aria-hidden="true">→</span>
        </button>

        <p class="mt-4 text-[10px] leading-relaxed text-ink/70">
          Akun fotografer dibuat oleh admin, bukan melalui pendaftaran ini.
        </p>
      </form>
    </div>
  </main>

</div>
</body>
</html>