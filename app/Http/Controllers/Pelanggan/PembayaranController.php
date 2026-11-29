<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\TransaksiPembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function store(Request $request, $pemesanan_id)
    {
        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'bukti.required' => 'Bukti transfer wajib diunggah.',
            'bukti.file'     => 'Berkas bukti transfer tidak valid.',
            'bukti.mimes'    => 'Format bukti transfer harus JPG, PNG, atau PDF.',
            'bukti.max'      => 'Ukuran file bukti transfer maksimal 2 MB.',
        ]);

        $pemesanan = Pemesanan::where('pelanggan_id', auth()->id())
            ->findOrFail($pemesanan_id);

        if ($pemesanan->status_booking !== 'aktif' || $pemesanan->status_invoice === 'lunas') {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu pembayaran.');
        }

        $jenisPembayaran = in_array($pemesanan->status_invoice, ['belum_bayar', 'ditolak'])
            ? 'dp'
            : 'pelunasan';

        $totalBayar = $jenisPembayaran === 'dp'
            ? $pemesanan->total_dp
            : $pemesanan->pelunasan;

        $path = $request->file('bukti')->store('payments', 'public');

        TransaksiPembayaran::create([
            'pemesanan_id'        => $pemesanan->id,
            'jenis_pembayaran'    => $jenisPembayaran,
            'total_bayar'         => $totalBayar,
            'path_bukti_transfer' => $path,
            'tanggal_transfer'    => now(),
            'status_pembayaran'   => 'menunggu_verifikasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil dikirim dan sedang menunggu verifikasi admin.');
    }
}