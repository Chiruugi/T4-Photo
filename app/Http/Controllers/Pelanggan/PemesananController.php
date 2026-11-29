<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemesananController extends Controller
{
    public function create(int $paket_id): View
    {
        $paket = PaketLayanan::with(['profilFotografer.user'])
            ->where('status_paket', 'aktif')
            ->whereHas('profilFotografer.user', fn ($q) => $q->where('is_active', true))
            ->findOrFail($paket_id);

        return view('pelanggan.pemesanan.create', compact('paket'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'paket_id'            => ['required', 'exists:paket_layanan,id'],
            'tanggal_pelaksanaan' => ['required', 'date', 'after_or_equal:today'],
            'lokasi_rencana'      => ['required', 'string', 'max:500'],
            'catatan'             => ['nullable', 'string', 'max:1000'],
        ], [
            'paket_id.required'                  => 'Paket tidak ditemukan.',
            'paket_id.exists'                    => 'Paket tidak valid.',
            'tanggal_pelaksanaan.required'       => 'Tanggal pelaksanaan wajib diisi.',
            'tanggal_pelaksanaan.after_or_equal' => 'Tanggal pelaksanaan minimal hari ini.',
            'lokasi_rencana.required'            => 'Lokasi rencana wajib diisi.',
        ]);

        $paket = PaketLayanan::with('profilFotografer.user')
            ->where('status_paket', 'aktif')
            ->findOrFail($validated['paket_id']);

        $sudahAda = Pemesanan::where('pelanggan_id', auth()->id())
            ->where('paket_id', $paket->id)
            ->whereDate('tanggal_pelaksanaan', date('Y-m-d', strtotime($validated['tanggal_pelaksanaan'])))
            ->whereIn('status_booking', ['menunggu', 'aktif'])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->with('error', 'Anda sudah memiliki pesanan aktif untuk paket dan tanggal yang sama.');
        }

        $nomorInvoice = 'INV-' . now()->format('Y') . '-' . str_pad((string) ((Pemesanan::max('id') ?? 0) + 1), 5, '0', STR_PAD_LEFT);

        $persenDp = $paket->persentase_dp ?? 50;
        $totalHarga = $paket->harga;
        $totalDp = round($totalHarga * ($persenDp / 100));
        $pelunasan = $totalHarga - $totalDp;

        $pemesanan = Pemesanan::create([
            'pelanggan_id'        => auth()->id(),
            'fotografer_id'       => $paket->profilFotografer->user_id,
            'paket_id'            => $paket->id,
            'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'],
            'lokasi_rencana'      => $validated['lokasi_rencana'],
            'catatan'             => $validated['catatan'] ?? null,
            'status_booking'      => 'menunggu',
            'nomor_invoice'       => $nomorInvoice,
            'total_harga'         => $totalHarga,
            'persentase_dp'       => $persenDp,
            'total_dp'            => $totalDp,
            'pelunasan'           => $pelunasan,
            'tanggal_pemesanan'   => now(),
            'status_invoice'      => 'belum_bayar',
        ]);

        return redirect()->route('pelanggan.pemesanan.show', $pemesanan->id)
            ->with('success', 'Pesanan berhasil dikirim! Silakan hubungi fotografer via WhatsApp untuk koordinasi lebih lanjut.');
    }

    public function show(int $id): View
    {
        $pemesanan = Pemesanan::with(['fotografer.profilFotografer', 'paketLayanan'])
            ->where('pelanggan_id', auth()->id())
            ->findOrFail($id);

        $nomor = preg_replace('/[^0-9]/', '', $pemesanan->fotografer->no_whatsapp ?? '');
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        $pesan = urlencode("Halo {$pemesanan->fotografer->nama}, saya ingin koordinasi pemesanan T4 Photo dengan kode invoice *{$pemesanan->nomor_invoice}*.");
        $whatsappUrl = "https://wa.me/{$nomor}?text={$pesan}";

        return view('pelanggan.pemesanan.show', compact('pemesanan', 'whatsappUrl'));
    }

    public function pembayaran(int $id): View
    {
        $pemesanan = Pemesanan::with(['pelanggan', 'fotografer', 'paketLayanan', 'transaksiPembayaran'])
            ->where('pelanggan_id', auth()->id())
            ->findOrFail($id);

        return view('pelanggan.pemesanan.pembayaran', compact('pemesanan'));
    }
}