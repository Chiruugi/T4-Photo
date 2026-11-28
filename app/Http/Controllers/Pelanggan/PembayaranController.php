<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\TransaksiPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function store(Request $request, $pemesanan_id)
    {
        $pemesanan = Pemesanan::where('pelanggan_id', auth()->id())
            ->where('status_booking', 'aktif')
            ->findOrFail($pemesanan_id);

        $request->validate([
            'total_bayar'     => ['required', 'numeric', 'min:1'],
            'tanggal_transfer' => ['required', 'date'],
            'bukti_transfer'  => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'total_bayar.required'      => 'Jumlah pembayaran wajib diisi.',
            'total_bayar.min'           => 'Jumlah pembayaran tidak valid.',
            'tanggal_transfer.required' => 'Tanggal transfer wajib diisi.',
            'bukti_transfer.required'   => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.mimes'      => 'Format file harus JPG, PNG, atau PDF.',
            'bukti_transfer.max'        => 'Ukuran file maksimal 2MB.',
        ]);

        if ($pemesanan->status_invoice === 'belum_bayar') {
            $jenisPembayaran = 'dp';
        } elseif ($pemesanan->status_invoice === 'menunggu_pelunasan') {
            $jenisPembayaran = 'pelunasan';
        } elseif ($pemesanan->status_invoice === 'dp') {
            return back()->with('error', 'Hasil foto sedang menunggu pemeriksaan Admin. Pelunasan dapat diunggah setelah tagihan pelunasan diterbitkan.');
        } else {
            return back()->with('error', 'Status pembayaran tidak sesuai untuk melakukan upload bukti.');
        }

        $path = $request->file('bukti_transfer')->store('payments', 'public');

        TransaksiPembayaran::create([
            'pemesanan_id'      => $pemesanan->id,
            'jenis_pembayaran'  => $jenisPembayaran,
            'total_bayar'       => $request->total_bayar,
            'path_bukti_transfer' => $path,
            'tanggal_transfer'  => $request->tanggal_transfer,
            'status_pembayaran' => 'menunggu_verifikasi',
        ]);

        return redirect()->route('pelanggan.pemesanan.show', $pemesanan->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi dari admin.');
    }
}
