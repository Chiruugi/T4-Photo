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
        $pemesanan = Pemesanan::with('transaksiPembayaran')
            ->where('pelanggan_id', auth()->id())
            ->findOrFail($pemesanan_id);

        // Cegah unggah jika pesanan sudah selesai, lunas, atau belum aktif
        if (
            $pemesanan->status_booking === 'selesai' ||
            $pemesanan->status_invoice === 'lunas' ||
            $pemesanan->status_booking !== 'aktif'
        ) {
            return back()->with('error', 'Tagihan pesanan ini sudah lunas/selesai atau tidak sedang dalam tahap pembayaran.');
        }

        // Tentukan jenis tagihan aktif: jika DP sudah terverifikasi (atau status_invoice = dp), maka tahap berikutnya adalah pelunasan
        $dpSudahTerverifikasi = $pemesanan->status_invoice === 'dp' ||
            $pemesanan->transaksiPembayaran
                ->where('jenis_pembayaran', 'dp')
                ->where('status_pembayaran', 'terverifikasi')
                ->isNotEmpty();

        // Pelunasan hanya boleh diunggah setelah fotografer mengirim hasil & tidak sedang revisi
        $hasilSiapDilunasi = ! empty($pemesanan->link_hasil) && empty($pemesanan->catatan_revisi_hasil);

        if ($dpSudahTerverifikasi && ! $hasilSiapDilunasi) {
            return back()->with('error', 'Tagihan pelunasan belum tersedia. Pelunasan baru dapat dibayarkan setelah fotografer mengirimkan hasil pemotretan.');
        }

        $jenisPembayaran = $dpSudahTerverifikasi ? 'pelunasan' : 'dp';
        $labelJenis = $jenisPembayaran === 'dp' ? 'Tagihan DP' : 'Tagihan Pelunasan';

        // Cegah pelanggan mengunggah ulang jika bukti untuk tahap ini masih menunggu verifikasi admin
        $sedangMenungguVerifikasi = $pemesanan->transaksiPembayaran
            ->where('jenis_pembayaran', $jenisPembayaran)
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->isNotEmpty();

        if ($sedangMenungguVerifikasi) {
            return back()->with('error', "Bukti pembayaran untuk {$labelJenis} sudah dikirim dan sedang menunggu verifikasi admin. Anda baru dapat mengunggah kembali jika bukti tersebut ditolak.");
        }

        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'bukti.required' => 'Bukti transfer wajib diunggah.',
            'bukti.file'     => 'Berkas bukti transfer tidak valid.',
            'bukti.mimes'    => 'Format bukti transfer harus JPG, PNG, atau PDF.',
            'bukti.max'      => 'Ukuran file bukti transfer maksimal 2 MB.',
        ]);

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

        

        return back()->with('success', "Bukti pembayaran {$labelJenis} berhasil dikirim dan sedang menunggu verifikasi admin.");
    }
}