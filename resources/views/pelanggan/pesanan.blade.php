@extends('layouts.public')
@include('layouts.favicons')
@section('title', 'Riwayat Pesanan — T4 Photo')
@section('header_class', 'border-b border-stone bg-paper')

@section('content')
<main class="mx-auto max-w-[1120px] px-6">
  <h1 class="pb-4 pt-4 font-serif text-4xl md:text-5xl">Riwayat Pesanan</h1>

  @if (session('success'))
    <div class="mb-4 rounded-lg border border-moss/30 bg-linen px-4 py-3 text-xs text-ink">
      {{ session('success') }}
    </div>
  @endif

  <div class="grid items-start gap-6 pb-16 lg:grid-cols-[240px_1fr]">
    @include('pelanggan.partials.sidebar')

    <section class="overflow-hidden rounded-lg border border-stone bg-white" aria-labelledby="judul-riwayat">
      <h2 id="judul-riwayat" class="px-6 py-5 text-base font-semibold">Riwayat Pesanan</h2>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-xs">
          <thead class="bg-linen text-[10px] text-ink/70">
            <tr>
              <th scope="col" class="px-6 py-3 font-normal">Kode / Pelanggan</th>
              <th scope="col" class="px-3 py-3 font-normal">Fotografer</th>
              <th scope="col" class="px-3 py-3 font-normal">Paket</th>
              <th scope="col" class="px-3 py-3 font-normal">Tanggal sesi</th>
              <th scope="col" class="px-3 py-3 font-normal">Status</th>
              <th scope="col" class="px-6 py-3 font-normal">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-fog">
            @forelse ($pemesanan as $item)
              @php
                $badgeBooking = match($item->status_booking) {
                  'menunggu' => ['label' => 'Menunggu', 'class' => 'bg-linen text-olive'],
                  'aktif'    => ['label' => 'Aktif',    'class' => 'bg-wheat/40 text-ink'],
                  'selesai'  => ['label' => 'Selesai',  'class' => 'bg-moss/15 text-moss'],
                  'ditolak'  => ['label' => 'Ditolak',  'class' => 'bg-clay/15 text-clay'],
                  default    => ['label' => ucfirst($item->status_booking), 'class' => 'bg-linen text-ink'],
                };
              @endphp
              <tr>
                <td class="px-6 py-5 text-night">
                  {{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }} · {{ auth()->user()->nama }}
                </td>
                <td class="px-3 py-5 text-ink/70">{{ $item->fotografer->nama ?? '-' }}</td>
                <td class="px-3 py-5 text-ink/70">{{ $item->paketLayanan->nama_paket ?? '-' }}</td>
                <td class="px-3 py-5 text-ink/70">
                  {{ $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->translatedFormat('d M Y') : '-' }}
                </td>
                <td class="px-3 py-5">
                  <span class="inline-block rounded-full px-3 py-1 text-[11px] {{ $badgeBooking['class'] }}">
                    {{ $badgeBooking['label'] }}
                  </span>
                </td>
                <td class="px-6 py-5">
                  <a href="{{ route('pelanggan.pemesanan.pembayaran', $item->id) }}" class="hover:text-moss">
                    Detail <span aria-hidden="true">→</span>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-6 py-10 text-center text-ink/70">
                  <p class="font-medium text-ink">Belum ada pesanan</p>
                  <p class="mt-1 text-[11px]">Jelajahi katalog fotografer untuk membuat pemesanan pertama Anda.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="h-24" aria-hidden="true"></div>
    </section>
  </div>
</main>
@endsection