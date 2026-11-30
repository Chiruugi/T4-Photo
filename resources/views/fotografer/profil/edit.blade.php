<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kelola profil &amp; layanan — Ruang Fotografer T4 Photo</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet" />
  @include('layouts.favicons')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-paper font-sans text-ink antialiased">
<div class="lg:grid lg:min-h-screen lg:grid-cols-[213px_1fr]">

  @include('fotografer.partials.sidebar')

  <main class="space-y-5 px-6 py-8 lg:px-8">
    @php
      $pakets      = $pakets->take(2); // setiap fotografer hanya punya 2 paket
      $portofolio = $profil->portofolio_tersedia;
      $dpMin    = \App\Models\PaketLayanan::DP_MIN;
      $dpMax    = \App\Models\PaketLayanan::DP_MAX;
      $dpLangkah = \App\Models\PaketLayanan::DP_LANGKAH;
      $inputClass  = 'w-full rounded-md border border-stone bg-paper px-4 py-3 text-xs placeholder:text-ink/70 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive';
    @endphp

    <div class="mb-8 flex items-start justify-between gap-4">
      <div>
        <h1 class="font-serif text-3xl">Kelola profil &amp; layanan</h1>
      </div>
      <button type="submit" form="form-profil"
              class="shrink-0 rounded-md bg-olive px-9 py-3 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2">
        Simpan perubahan
      </button>
    </div>

    @if (session('success'))
      <div class="rounded-md bg-leaf px-4 py-3 text-xs text-moss" role="status">{{ session('success') }}</div>
    @endif

    @if (session('error'))
      <div class="rounded-md bg-linen px-4 py-3 text-xs text-clay" role="alert">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
      <div class="rounded-md bg-linen px-4 py-3 text-xs text-clay" role="alert">
        Perubahan belum tersimpan. Periksa kembali isian yang bertanda merah di bawah.
      </div>
    @endif

    <form id="form-profil" action="{{ route('fotografer.profil.update') }}" method="post" enctype="multipart/form-data" class="space-y-5">
      @csrf
      @method('PUT')

      {{-- ===== Informasi profil ===== --}}
      <section class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-profil">
        <h2 id="judul-profil" class="text-xl font-medium">Informasi profil</h2>

        <div class="mt-5 flex items-center gap-4">
          <div class="h-16 w-16 shrink-0 overflow-hidden rounded-full bg-stone">
            @if ($profil->foto_profil_url)
              <img src="{{ $profil->foto_profil_url }}" alt="Foto profil" class="h-full w-full object-cover" />
            @endif
          </div>
          <label class="cursor-pointer rounded-md border border-stone bg-paper px-5 py-3 text-xs transition hover:bg-linen focus-within:ring-2 focus-within:ring-moss">
            Ubah foto profil
            <input type="file" name="foto_profil" accept="image/*" class="sr-only" />
          </label>
        </div>
        @error('foto_profil')
          <p class="mt-2 text-[11px] text-clay">{{ $message }}</p>
        @enderror

        <div class="mt-5 grid gap-5 md:grid-cols-3">
          <div>
            <label for="nama" class="mb-2 block text-[11px] font-medium">Nama fotografer</label>
            <input id="nama" name="nama" type="text" value="{{ old('nama', auth()->user()->nama) }}" class="{{ $inputClass }}" />
            @error('nama') <p class="mt-2 text-[11px] text-clay">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="lokasi_domisili" class="mb-2 block text-[11px] font-medium">Domisili</label>
            <input id="lokasi_domisili" name="lokasi_domisili" type="text" value="{{ old('lokasi_domisili', $profil->lokasi_domisili) }}" class="{{ $inputClass }}" />
            @error('lokasi_domisili') <p class="mt-2 text-[11px] text-clay">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="no_whatsapp" class="mb-2 block text-[11px] font-medium">Nomor WhatsApp aktif</label>
            <input id="no_whatsapp" name="no_whatsapp" type="tel" inputmode="tel" value="{{ old('no_whatsapp', auth()->user()->no_whatsapp) }}" class="{{ $inputClass }}" />
            @error('no_whatsapp') <p class="mt-2 text-[11px] text-clay">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="mt-5 grid gap-5 md:grid-cols-[1fr_1fr_2fr]">
          <div>
            <label for="pengalaman" class="mb-2 block text-[11px] font-medium">Pengalaman</label>
            <input id="pengalaman" name="pengalaman" type="text" value="{{ old('pengalaman', $profil->pengalaman) }}" class="{{ $inputClass }}" />
            @error('pengalaman') <p class="mt-2 text-[11px] text-clay">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="gaya_foto" class="mb-2 block text-[11px] font-medium">Gaya foto</label>
            <input id="gaya_foto" name="gaya_foto" type="text" value="{{ old('gaya_foto', $profil->gaya_foto) }}" class="{{ $inputClass }}" />
            @error('gaya_foto') <p class="mt-2 text-[11px] text-clay">{{ $message }}</p> @enderror
          </div>
          <div>
            <label for="deskripsi_bio" class="mb-2 block text-[11px] font-medium">Bio fotografer</label>
            <textarea id="deskripsi_bio" name="deskripsi_bio" rows="3" class="{{ $inputClass }}">{{ old('deskripsi_bio', $profil->deskripsi_bio) }}</textarea>
            @error('deskripsi_bio') <p class="mt-2 text-[11px] text-clay">{{ $message }}</p> @enderror
          </div>
        </div>
      </section>

      {{-- ===== Portofolio ===== --}}
      <section class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-portofolio">
        <h2 id="judul-portofolio" class="text-xl font-medium">Portofolio</h2>

        <div class="mt-5 grid gap-5 md:grid-cols-3">
          @for ($i = 0; $i < 3; $i++)
            @php $path = $portofolio[$i] ?? null; @endphp
            <figure class="overflow-hidden rounded-lg border border-stone bg-paper" data-slot-portofolio>
              <div class="aspect-[16/9] bg-stone">
                <img @if ($path) src="{{ asset('storage/' . $path) }}" @endif
                    alt="Portofolio {{ $i + 1 }}"
                    class="h-full w-full object-cover {{ $path ? '' : 'hidden' }}"
                    data-preview />
              </div>
              <figcaption class="grid grid-cols-2 gap-3 p-2.5">
                <label class="cursor-pointer rounded-md border border-stone bg-paper px-3 py-3 text-xs transition hover:bg-linen focus-within:ring-2 focus-within:ring-moss">
                  {{ $path ? 'Ganti foto' : 'Tambah foto' }}
                  <input type="file" name="portofolio[{{ $i }}]" accept="image/jpeg,image/png,image/webp" class="sr-only" data-input-portofolio />
                </label>
                @if ($path)
                  <button type="submit" form="hapus-portofolio-{{ $i }}"
                          onclick="return confirm('Hapus foto portofolio ini?')"
                          class="rounded-md border border-stone bg-paper px-3 py-3 text-left text-xs text-clay transition hover:bg-linen">
                    Hapus
                  </button>
                @endif
              </figcaption>
              @error('portofolio.' . $i)
                <p class="px-2.5 pb-2.5 text-[11px] text-clay">{{ $message }}</p>
              @enderror
            </figure>
          @endfor
        </div>

        <p class="mt-4 text-[10px] text-smoke">JPG, PNG, WEBP · Maks. 5 MB/foto · 3 foto. Perubahan portofolio tidak mengubah tautan hasil pesanan.</p>
      </section>

      {{-- ===== Paket layanan ===== --}}
      <section class="rounded-lg border border-stone bg-white p-6" aria-labelledby="judul-paket">
        <h2 id="judul-paket" class="text-xl font-medium">Paket layanan</h2>
        <p class="mt-2 text-[11px] text-smoke">Dua paket layanan Anda. Hanya paket aktif yang tampil pada profil publik.</p>

        <div class="mt-5 grid gap-5 lg:grid-cols-2">
          @forelse ($pakets as $paket)
            @php
              $id          = $paket->id;
              $aktif       = $paket->status_paket === 'aktif';
              $hargaTampil = 'Rp' . number_format((float) old("paket.$id.harga", $paket->harga), 0, ',', '.');
              $dpTerpilih = (int) old("paket.$id.persentase_dp", $paket->persentase_dp);
              $dpValid    = $dpTerpilih >= $dpMin && $dpTerpilih <= $dpMax;
              $opsiDp     = collect(range($dpMin, $dpMax, $dpLangkah));
              if ($dpValid && ! $opsiDp->contains($dpTerpilih)) {
                  $opsiDp = $opsiDp->push($dpTerpilih)->sort()->values();
              }
            @endphp
            <article class="rounded-lg border border-stone bg-paper p-5 {{ $aktif ? '' : 'opacity-70' }}">
              <div class="flex items-center justify-between gap-3">
                <h3 class="font-serif text-2xl">{{ $paket->nama_paket }}</h3>
                @unless ($aktif)
                  <span class="rounded-md bg-linen px-3 py-1 text-[10px] text-smoke">Nonaktif</span>
                @endunless
              </div>

              <div class="mt-4 grid grid-cols-[1.6fr_1fr_1fr] gap-3">
                <div>
                  <label for="paket-{{ $id }}-harga" class="mb-2 block text-[11px] font-medium">Harga paket</label>
                  <input id="paket-{{ $id }}-harga" name="paket[{{ $id }}][harga]" type="text" inputmode="numeric"
                         value="{{ $hargaTampil }}" class="{{ $inputClass }}" />
                </div>
                <div>
                  <label for="paket-{{ $id }}-jam" class="mb-2 block text-[11px] font-medium">Durasi (jam)</label>
                  <input id="paket-{{ $id }}-jam" name="paket[{{ $id }}][durasi_jam]" type="number" min="1"
                         value="{{ old("paket.$id.durasi_jam", $paket->durasi_jam) }}" class="{{ $inputClass }}" />
                </div>
                <div>
                  <label for="paket-{{ $id }}-foto" class="mb-2 block text-[11px] font-medium">Foto edit</label>
                  <input id="paket-{{ $id }}-foto" name="paket[{{ $id }}][jumlah_foto_edit]" type="number" min="1"
                         value="{{ old("paket.$id.jumlah_foto_edit", $paket->jumlah_foto_edit) }}" class="{{ $inputClass }}" />
                </div>
              </div>

              <div class="mt-4 w-40">
                <label for="paket-{{ $id }}-dp" class="mb-2 block text-[11px] font-medium">Persentase DP</label>
                <div class="mt-4 w-40">
                  <label for="paket-{{ $id }}-dp" class="mb-2 block text-[11px] font-medium">Persentase DP</label>
                  <select id="paket-{{ $id }}-dp" name="paket[{{ $id }}][persentase_dp]" required class="{{ $inputClass }}">
                    @unless ($dpValid)
                      <option value="" selected disabled>Pilih DP</option>
                    @endunless
                    @foreach ($opsiDp as $opsi)
                      <option value="{{ $opsi }}" @selected($dpValid && $dpTerpilih === $opsi)>{{ $opsi }}%</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="mt-4">
                <label for="paket-{{ $id }}-desc" class="mb-2 block text-[11px] font-medium">Deskripsi paket</label>
                <textarea id="paket-{{ $id }}-desc" name="paket[{{ $id }}][deskripsi]" rows="3" class="{{ $inputClass }}">{{ old("paket.$id.deskripsi", $paket->deskripsi) }}</textarea>
              </div>

              @foreach (['harga', 'durasi_jam', 'jumlah_foto_edit', 'persentase_dp', 'deskripsi'] as $kolom)
                @error("paket.$id.$kolom")
                  <p class="mt-2 text-[11px] text-clay">{{ $message }}</p>
                @enderror
              @endforeach

              <button type="submit" form="form-status-{{ $id }}"
                      class="mt-4 w-full rounded-md border border-stone bg-paper px-6 py-3 text-xs transition hover:bg-linen focus:outline-none focus-visible:ring-2 focus-visible:ring-moss">
                {{ $aktif ? 'Nonaktifkan' : 'Aktifkan' }}
              </button>
            </article>
          @empty
            <p class="text-xs text-smoke">Paket layanan belum tersedia.</p>
          @endforelse
        </div>

        <p class="mt-4 text-[10px] text-smoke">Harga wajib lebih dari Rp0. DP ditetapkan {{ $dpMin }}%–{{ $dpMax }}% dari harga paket. Paket nonaktif tidak dapat dipesan, tetapi pesanan yang sedang berjalan tetap dapat diselesaikan.</p>      </section>
    </form>

    {{-- Form tersembunyi di luar form utama (tombol memakai atribut form="...") --}}
    @foreach ($pakets as $paket)
      <form id="form-status-{{ $paket->id }}" action="{{ route('fotografer.paket.toggleStatus', $paket->id) }}" method="post" class="hidden">
        @csrf
        @method('PATCH')
      </form>
    @endforeach

    @foreach (array_slice($portofolio, 0, 3, true) as $i => $path)
      <form id="hapus-portofolio-{{ $i }}" action="{{ route('fotografer.profil.deletePortofolio') }}" method="post" class="hidden">
        @csrf
        @method('DELETE')
        <input type="hidden" name="path" value="{{ $path }}" />
      </form>
    @endforeach
  </main>

</div>
<script>
  document.querySelectorAll('[data-slot-portofolio]').forEach(function (slot) {
    var input = slot.querySelector('[data-input-portofolio]');
    var img = slot.querySelector('[data-preview]');

    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file) return;
      img.src = URL.createObjectURL(file);
      img.classList.remove('hidden');
    });
  });
</script>
</body>
</html>