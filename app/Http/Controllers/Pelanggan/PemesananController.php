<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function create($paket_id)
    {
        $paket = PaketLayanan::with(['profilFotografer.user'])
            ->where('status_paket', 'aktif')
            ->findOrFail($paket_id);

        return view('pelanggan.pemesanan.create', compact('paket'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'paket_id'            => ['required', 'integer', 'exists:paket_layanan,id'],
            'tanggal_pelaksanaan' => ['required', 'date', 'after:now'],
            'lokasi_rencana'      => ['required', 'string', 'max:500'],
            'catatan'             => ['required', 'string', 'max:2000'],
        ], [
            'paket_id.required'            => 'Paket tidak ditemukan.',
            'paket_id.exists'              => 'Paket tidak valid.',
            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan wajib diisi.',
            'tanggal_pelaksanaan.after'    => 'Tanggal pelaksanaan harus setelah hari ini.',
            'lokasi_rencana.required'      => 'Lokasi rencana wajib diisi.',
            'catatan.required'             => 'Catatan wajib diisi.',
        ]);

        $paket = PaketLayanan::with('profilFotografer.user')
            ->where('status_paket', 'aktif')
            ->findOrFail($request->paket_id);

        $sudahAda = Pemesanan::where('pelanggan_id', auth()->id())
            ->where('paket_id', $paket->id)
            ->whereDate('tanggal_pelaksanaan', date('Y-m-d', strtotime($request->tanggal_pelaksanaan)))
            ->whereIn('status_booking', ['menunggu', 'aktif'])
            ->where('status_invoice', 'belum_bayar')
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'tanggal_pelaksanaan' => 'Kamu sudah memiliki pesanan aktif untuk paket dan tanggal yang sama.',
            ]);
        }

        $rincian = Pemesanan::hitungRincianTagihan((float) $paket->harga, $paket->persentase_dp);

        $tahun       = date('Y');
        $urutTerakhir = Pemesanan::whereYear('tanggal_pemesanan', $tahun)->count() + 1;
        $nomorInvoice = 'INV-' . $tahun . '-' . str_pad($urutTerakhir, 5, '0', STR_PAD_LEFT);

        $pemesanan = Pemesanan::create([
            'pelanggan_id'        => auth()->id(),
            'fotografer_id'       => $paket->profilFotografer->user_id,
            'paket_id'            => $paket->id,
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'lokasi_rencana'      => $request->lokasi_rencana,
            'catatan'             => $request->catatan,
            'status_booking'      => 'menunggu',
            'nomor_invoice'       => $nomorInvoice,
            'total_harga'         => $paket->harga,
            'persentase_dp'       => $paket->persentase_dp,
            'total_dp'            => $rincian['total_dp'],
            'pelunasan'           => $rincian['pelunasan'],
            'tanggal_pemesanan'   => now(),
            'status_invoice'      => 'belum_bayar',
        ]);

        return redirect()->route('pelanggan.pemesanan.show', $pemesanan->id)
            ->with('success', 'Pesanan berhasil dikirim! Silakan hubungi fotografer via WhatsApp untuk koordinasi lebih lanjut.');
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::with(['fotografer', 'paketLayanan.profilFotografer', 'transaksiPembayaran'])
            ->where('pelanggan_id', auth()->id())
            ->findOrFail($id);

        $adaBuktiMenunggu = $pemesanan->transaksiPembayaran
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->isNotEmpty();

        return view('pelanggan.pemesanan.show', compact('pemesanan', 'adaBuktiMenunggu'));
    }
}
