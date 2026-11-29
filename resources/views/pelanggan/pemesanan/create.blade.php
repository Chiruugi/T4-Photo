@extends('layouts.public')

@section('title', 'Ajukan pemesanan — T4 Photo')
@section('header_class', 'border-b border-stone bg-paper')

@section('content')
<main class="mx-auto max-w-[1120px] px-6">
  <h1 class="pb-4 pt-4 font-serif text-4xl md:text-5xl">Ajukan pemesanan</h1>

  @if(session('error'))
    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
      {{ session('error') }}
    </div>
  @endif

  <div class="grid items-start gap-8 pb-4 lg:grid-cols-[minmax(0,1.9fr)_minmax(0,1fr)]">

    <!-- ============ FORM ============ -->
    <section class="rounded-lg border border-stone bg-white p-6 md:p-7">
      <h2 class="text-lg font-semibold">Detail pemotretan</h2>

      <form action="{{ route('pelanggan.pemesanan.store') }}" method="post" class="mt-8">
        @csrf
        <input type="hidden" name="paket_id" value="{{ $paket->id }}" />

        <div>
          <label for="tanggal_pelaksanaan" class="text-[11px] font-medium">Tanggal Pelaksanaan</label>
          <input id="tanggal_pelaksanaan" name="tanggal_pelaksanaan" type="date"
                 value="{{ old('tanggal_pelaksanaan') }}"
                 min="{{ now()->format('Y-m-d') }}"
                 required aria-describedby="tanggal-hint"
                 class="mt-2 block w-full max-w-[350px] rounded-md border border-stone bg-white px-4 py-3 text-xs focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          <p id="tanggal-hint" class="mt-3 text-[10px] text-ink/70">Jadwal masih berupa usulan, bukan konfirmasi ketersediaan.</p>
          @error('tanggal_pelaksanaan')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="mt-6">
          <label for="lokasi_rencana" class="text-[11px] font-medium">Lokasi pemotretan <span aria-hidden="true">*</span></label>
          <input id="lokasi_rencana" name="lokasi_rencana" type="text"
                 value="{{ old('lokasi_rencana') }}"
                 required placeholder="Taman Mini Indonesia Indah, Jakarta Timur"
                 class="mt-2 w-full rounded-md border border-stone bg-white px-4 py-3 text-xs placeholder:text-ink/60 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive" />
          @error('lokasi_rencana')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="mt-5">
          <label for="catatan" class="text-[11px] font-medium">Catatan tambahan</label>
          <textarea id="catatan" name="catatan" rows="3"
                    placeholder="Ceritakan detail atau kebutuhan khusus Anda…"
                    class="mt-2 w-full resize-y rounded-md border border-stone bg-white px-4 py-3 text-xs placeholder:text-ink/60 focus:border-olive focus:outline-none focus:ring-1 focus:ring-olive">{{ old('catatan') }}</textarea>
          @error('catatan')
            <p class="mt-1.5 text-[11px] text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="mt-6 flex justify-center">
          <button type="submit"
                  class="w-full rounded-md bg-olive px-8 py-3.5 text-xs text-white transition hover:bg-moss focus:outline-none focus-visible:ring-2 focus-visible:ring-moss focus-visible:ring-offset-2 sm:w-[234px]">
            Kirim Pemesanan
          </button>
        </div>
      </form>
    </section>

    <!-- ============ RINGKASAN PAKET ============ -->
    <aside class="rounded-lg bg-linen p-6 lg:sticky lg:top-6 lg:mt-4" aria-label="Ringkasan paket">
      <p class="text-xl font-semibold uppercase text-olive">{{ $paket->nama_paket }}</p>
      <p class="mt-1 font-serif text-2xl">{{ $paket->profilFotografer->user->nama }}</p>
      <p class="mt-3 text-[11px] text-ink/70">{{ $paket->profilFotografer->lokasi_domisili }}</p>

      <dl class="mt-6 space-y-0.5 text-xs text-ink/80">
        <dt>Durasi Sesi</dt>
        <dd>{{ $paket->durasi_jam }} jam</dd>
        <dt>Jumlah Foto Edit</dt>
        <dd>{{ $paket->jumlah_foto_edit }} foto</dd>
      </dl>

      <div class="mt-14">
        <p class="text-[10px] text-ink/70">Harga</p>
        <p class="mt-1 font-serif text-2xl text-olive">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>
      </div>
    </aside>

  </div>
</main>
@endsection