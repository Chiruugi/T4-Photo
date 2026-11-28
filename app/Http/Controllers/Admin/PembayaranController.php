<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\TransaksiPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index()
    {
        $menunggu = TransaksiPembayaran::with(['pemesanan.pelanggan', 'pemesanan.fotografer', 'pemesanan.paketLayanan'])
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->oldest()
            ->get();

        $cekHasil = Pemesanan::with(['pelanggan', 'fotografer', 'paketLayanan'])
            ->where('status_invoice', 'dp')
            ->whereNotNull('link_hasil')
            ->oldest('updated_at')
            ->get();

        $siapKirim = Pemesanan::with(['pelanggan', 'fotografer', 'paketLayanan'])
            ->where('status_invoice', 'lunas')
            ->where('status_booking', 'aktif')
            ->whereNotNull('link_hasil')
            ->oldest('updated_at')
            ->get();

        $riwayat = TransaksiPembayaran::with(['pemesanan.pelanggan', 'pemesanan.fotografer'])
            ->whereIn('status_pembayaran', ['terverifikasi', 'ditolak'])
            ->latest('updated_at')
            ->paginate(15);

        return view('admin.pembayaran.index', compact('menunggu', 'cekHasil', 'siapKirim', 'riwayat'));
    }

    public function verifikasi(Request $request, $id)
    {
        $transaksi = TransaksiPembayaran::with('pemesanan')
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->findOrFail($id);

        $request->validate([
            'aksi'              => ['required', 'in:terverifikasi,ditolak'],
            'catatan_penolakan' => ['required_if:aksi,ditolak', 'nullable', 'string', 'max:1000'],
        ], [
            'aksi.required'                 => 'Aksi verifikasi wajib dipilih.',
            'catatan_penolakan.required_if' => 'Catatan penolakan wajib diisi jika pembayaran ditolak.',
        ]);

        DB::transaction(function () use ($request, $transaksi) {
            $transaksi->update([
                'status_pembayaran' => $request->aksi,
                'catatan_penolakan' => $request->aksi === 'ditolak' ? $request->catatan_penolakan : null,
            ]);

            if ($request->aksi === 'terverifikasi') {
                if ($transaksi->jenis_pembayaran === 'dp') {
                    $transaksi->pemesanan->update([
                        'status_invoice' => 'dp',
                    ]);
                } elseif ($transaksi->jenis_pembayaran === 'pelunasan') {
                    $transaksi->pemesanan->update([
                        'status_invoice' => 'lunas',
                    ]);
                }
            }
        });

        $pesan = $request->aksi === 'terverifikasi'
            ? 'Pembayaran berhasil diverifikasi.'
            : 'Pembayaran berhasil ditolak.';

        return redirect()->route('admin.pembayaran.index')->with('success', $pesan);
    }

    public function cekHasil(Request $request, $id)
    {
        $pemesanan = Pemesanan::where('status_invoice', 'dp')
            ->whereNotNull('link_hasil')
            ->findOrFail($id);

        $request->validate([
            'aksi' => ['required', 'in:sesuai,revisi'],
        ], [
            'aksi.required' => 'Aksi pemeriksaan hasil wajib dipilih.',
        ]);

        if ($request->aksi === 'sesuai') {
            $pemesanan->update([
                'status_invoice' => 'menunggu_pelunasan',
            ]);

            return redirect()->route('admin.pembayaran.index')
                ->with('success', "Hasil foto {$pemesanan->nomor_invoice} sesuai. Tagihan pelunasan telah diterbitkan ke pelanggan.");
        }

        $pemesanan->update([
            'link_hasil' => null,
        ]);

        return redirect()->route('admin.pembayaran.index')
            ->with('success', "Permintaan revisi hasil foto {$pemesanan->nomor_invoice} berhasil dikirim. Fotografer dapat mengunggah ulang tautan.");
    }

    public function kirimHasil($id)
    {
        $pemesanan = Pemesanan::where('status_invoice', 'lunas')
            ->where('status_booking', 'aktif')
            ->whereNotNull('link_hasil')
            ->findOrFail($id);

        $pemesanan->update([
            'status_booking' => 'selesai',
        ]);

        return redirect()->route('admin.pembayaran.index')
            ->with('success', "Link hasil foto {$pemesanan->nomor_invoice} berhasil dikirim ke pelanggan dan pesanan selesai.");
    }
}
