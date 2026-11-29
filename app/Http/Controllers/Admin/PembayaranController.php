<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransaksiPembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $totalMenunggu = TransaksiPembayaran::where('status_pembayaran', 'menunggu_verifikasi')->count();
        $dpMenunggu = TransaksiPembayaran::where('status_pembayaran', 'menunggu_verifikasi')
            ->where('jenis_pembayaran', 'dp')
            ->count();
        $pelunasanMenunggu = TransaksiPembayaran::where('status_pembayaran', 'menunggu_verifikasi')
            ->where('jenis_pembayaran', 'pelunasan')
            ->count();

        $jenisFilter = $request->get('jenis', 'semua');
        if (! in_array($jenisFilter, ['semua', 'dp', 'pelunasan'], true)) {
            $jenisFilter = 'semua';
        }

        $query = TransaksiPembayaran::with([
            'pemesanan.pelanggan',
            'pemesanan.fotografer',
            'pemesanan.paketLayanan',
        ])->where('status_pembayaran', 'menunggu_verifikasi');

        if ($jenisFilter !== 'semua') {
            $query->where('jenis_pembayaran', $jenisFilter);
        }

        if ($request->filled('cari')) {
            $keyword = $request->string('cari')->trim();
            $query->whereHas('pemesanan', function ($p) use ($keyword) {
                $p->where('nomor_invoice', 'like', "%{$keyword}%")
                    ->orWhereHas('pelanggan', fn ($u) => $u->where('nama', 'like', "%{$keyword}%"));
            });
        }

        $antrean = $query->latest('created_at')->get();

        $selectedTransaksi = null;
        if ($request->filled('periksa')) {
            $selectedTransaksi = TransaksiPembayaran::with([
                'pemesanan.pelanggan',
                'pemesanan.fotografer',
                'pemesanan.paketLayanan',
            ])->find($request->periksa);
        }

        if (! $selectedTransaksi) {
            $selectedTransaksi = $antrean->first();
        }

        return view('admin.pembayaran.index', compact(
            'totalMenunggu',
            'dpMenunggu',
            'pelunasanMenunggu',
            'jenisFilter',
            'antrean',
            'selectedTransaksi'
        ));
    }

    public function verifikasi(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'aksi'    => ['required', 'in:setujui,tolak'],
            'catatan' => ['nullable', 'string', 'max:1000', 'required_if:aksi,tolak'],
        ], [
            'aksi.required'       => 'Tindakan verifikasi wajib dipilih.',
            'aksi.in'             => 'Tindakan verifikasi tidak valid.',
            'catatan.required_if' => 'Catatan penolakan wajib diisi jika pembayaran ditolak.',
        ]);

        $transaksi = TransaksiPembayaran::with('pemesanan')->findOrFail($id);
        $pemesanan = $transaksi->pemesanan;

        DB::transaction(function () use ($validated, $transaksi, $pemesanan) {
            if ($validated['aksi'] === 'setujui') {
                $transaksi->update([
                    'status_pembayaran' => 'terverifikasi',
                    'catatan_penolakan' => null,
                ]);

                if ($pemesanan) {
                    if ($transaksi->jenis_pembayaran === 'dp') {
                        $pemesanan->update([
                            'status_invoice' => 'dp',
                            'status_booking' => 'aktif',
                        ]);
                    } elseif ($transaksi->jenis_pembayaran === 'pelunasan') {
                        $pemesanan->update([
                            'status_invoice' => 'lunas',
                            'status_booking' => 'selesai',
                        ]);
                    }
                }
            } else {
                $transaksi->update([
                    'status_pembayaran' => 'ditolak',
                    'catatan_penolakan' => $validated['catatan'],
                ]);

                if ($pemesanan && $transaksi->jenis_pembayaran === 'dp' && $pemesanan->status_invoice === 'belum_bayar') {
                    $pemesanan->update([
                        'status_invoice' => 'ditolak',
                    ]);
                }
            }
        });

        $pesanSukses = $validated['aksi'] === 'setujui'
            ? "Pembayaran {$transaksi->jenis_pembayaran} untuk invoice {$pemesanan?->nomor_invoice} berhasil disetujui."
            : "Pembayaran {$transaksi->jenis_pembayaran} untuk invoice {$pemesanan?->nomor_invoice} telah ditolak.";

        return redirect()
            ->route('admin.pembayaran.index', array_filter([
                'jenis' => $request->get('jenis', 'semua'),
                'cari'  => $request->get('cari'),
            ]))
            ->with('success', $pesanSukses);
    }
}
