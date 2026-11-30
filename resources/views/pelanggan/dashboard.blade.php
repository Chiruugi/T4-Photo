@extends('layouts.public')
@include('layouts.favicons')
@section('title', 'Akun saya — T4 Photo')
@section('header_class', 'border-b border-stone bg-paper')

@section('content')
<main class="mx-auto max-w-[1120px] px-6">
  <h1 class="pb-4 pt-4 font-serif text-4xl md:text-5xl">Akun saya</h1>

  @if(session('success'))
    <div class="mb-4 rounded-lg border border-moss/30 bg-white px-4 py-3 text-xs text-moss">
      {{ session('success') }}
    </div>
  @endif

  @if(session('status') === 'password-updated')
    <div class="mb-4 rounded-lg border border-moss/30 bg-white px-4 py-3 text-xs text-moss">
      Kata sandi Anda berhasil diperbarui.
    </div>
  @endif

  <div class="grid items-start gap-6 pb-12 lg:grid-cols-[240px_1fr]">

    <!-- ============ SIDEBAR ============ -->
    @include('pelanggan.partials.sidebar')

    <!-- ============ KONTEN ============ -->
    <div class="space-y-6">

      <!-- Informasi profil -->
      <section class="rounded-lg border border-stone bg-white p-6 md:px-6 md:py-7" aria-labelledby="judul-profil">
        <h2 id="judul-profil" class="font-serif text-2xl">Informasi profil</h2>
        <p class="mt-3 text-xs text-ink/70">Pastikan informasi kontak Anda selalu terbaru.</p>

        <form action="{{ route('pelanggan.profil.update') }}" method="POST" class="mt-4 border-t border-stone pt-6">
          @csrf
          @method('PUT')

          <div class="grid gap-x-8 gap-y-6 md:grid-cols-2">
            <div>
              <label for="nama" class="text-[11px] font-medium">Nama lengkap</label>
              <input id="nama" name="nama" type="text"
                     value="{{ old('nama', $user->nama) }}"
                     autocomplete="name" required
                     class="mt-2 w-full rounded-md border border-stone bg-paper px-3.5 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
              @error('nama')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="no_whatsapp" class="text-[11px] font-medium">Nomor WhatsApp</label>
              <input id="no_whatsapp" name="no_whatsapp" type="tel" inputmode="numeric"
                     value="{{ old('no_whatsapp', $user->no_whatsapp) }}"
                     autocomplete="tel" required aria-describedby="whatsapp-hint"
                     class="mt-2 w-full rounded-md border border-stone bg-paper px-3.5 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
              @error('no_whatsapp')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="email" class="text-[11px] font-medium">Alamat email</label>
              <input id="email" name="email" type="email"
                     value="{{ old('email', $user->email) }}"
                     autocomplete="email" required
                     class="mt-2 w-full rounded-md border border-stone bg-paper px-3.5 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
              @error('email')
                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <p id="whatsapp-hint" class="mt-3 text-[10px] text-ink/70">Nomor WhatsApp digunakan untuk koordinasi detail sesi dengan fotografer.</p>

          <div class="mt-4 flex flex-col gap-4 border-t border-stone pt-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-[10px] text-ink/70">Perubahan disimpan setelah Anda menekan tombol simpan.</p>
            <button type="submit"
                    class="rounded-md bg-olive px-6 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2 sm:min-w-[178px] sm:text-left">
              Simpan perubahan
            </button>
          </div>
        </form>
      </section>

      <!-- Keamanan akun -->
      <section class="rounded-lg border border-stone bg-white p-6 md:px-6 md:py-7" aria-labelledby="judul-keamanan">
        <h2 id="judul-keamanan" class="font-serif text-2xl">Keamanan akun</h2>
        <p class="mt-3 text-xs text-ink/70">Jaga akun Anda dengan kata sandi yang hanya Anda ketahui.</p>

        <div class="mt-6 flex items-start justify-between gap-4">
          <div class="flex items-start gap-3">
            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
              <rect x="5" y="11" width="14" height="9" rx="2"/>
              <path d="M8 11V8a4 4 0 018 0v3"/>
            </svg>
            <div>
              <p class="text-xs font-medium">Kata sandi</p>
              <p class="mt-1 text-sm tracking-widest" aria-label="Kata sandi disembunyikan">••••••••••••</p>
            </div>
          </div>
          <button type="button"
                  onclick="document.getElementById('form-ubah-sandi').classList.toggle('hidden')"
                  class="rounded-md border border-stone bg-paper px-4 py-3 text-left text-xs transition hover:bg-linen sm:min-w-[178px]">
            Ubah kata sandi
          </button>
        </div>

        <!-- Form Ubah Kata Sandi (Terbuka saat tombol diklik atau saat validasi error) -->
        <form id="form-ubah-sandi"
              action="{{ route('password.update') }}"
              method="POST"
              class="{{ $errors->updatePassword->any() ? '' : 'hidden' }} mt-6 border-t border-stone pt-6">
          @csrf
          @method('PUT')

          <div class="grid gap-4 md:grid-cols-3">
            <div>
              <label for="current_password" class="text-[11px] font-medium">Kata sandi saat ini</label>
              <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                     class="mt-2 w-full rounded-md border border-stone bg-paper px-3.5 py-2.5 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
              @if($errors->updatePassword->has('current_password'))
                <p class="mt-1 text-[11px] text-red-600">{{ $errors->updatePassword->first('current_password') }}</p>
              @endif
            </div>

            <div>
              <label for="password" class="text-[11px] font-medium">Kata sandi baru</label>
              <input id="password" name="password" type="password" required autocomplete="new-password"
                     class="mt-2 w-full rounded-md border border-stone bg-paper px-3.5 py-2.5 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
              @if($errors->updatePassword->has('password'))
                <p class="mt-1 text-[11px] text-red-600">{{ $errors->updatePassword->first('password') }}</p>
              @endif
            </div>

            <div>
              <label for="password_confirmation" class="text-[11px] font-medium">Konfirmasi sandi baru</label>
              <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                     class="mt-2 w-full rounded-md border border-stone bg-paper px-3.5 py-2.5 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
            </div>
          </div>

          <div class="mt-4 flex justify-end gap-2">
            <button type="button"
                    onclick="document.getElementById('form-ubah-sandi').classList.add('hidden')"
                    class="rounded-md border border-stone bg-paper px-4 py-2.5 text-xs hover:bg-linen">
              Batal
            </button>
            <button type="submit"
                    class="rounded-md bg-olive px-5 py-2.5 text-xs text-white transition hover:bg-moss">
              Simpan kata sandi
            </button>
          </div>
        </form>

        <div class="mt-5 space-y-0.5 border-t border-stone pt-5 text-[10px] text-ink/70">
          <p>Sesi berakhir otomatis setelah 30 menit tanpa aktivitas.</p>
          <p>Jangan bagikan kata sandi atau akses akun kepada siapa pun.</p>
        </div>
      </section>
    </div>

  </div>
</main>
@endsection