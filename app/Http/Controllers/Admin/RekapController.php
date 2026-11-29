<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        $fotograferList = User::where('role', 'fotografer')
            ->orderBy('nama')
            ->get();

        $query = Pemesanan::with([
            'pelanggan',
            'fotografer',
            'paketLayanan',
            'transaksiPembayaran' => fn ($q) => $q->where('status_pembayaran', 'terverifikasi'),
        ]);

        // Filter berdasarkan kalender periode (rentang tanggal) atau pemilihan bulan
        $labelPeriode = 'Semua periode';

        if ($request->filled('tanggal_mulai') || $request->filled('tanggal_selesai')) {
            if ($request->filled('tanggal_mulai')) {
                $query->whereDate('tanggal_pemesanan', '>=', $request->tanggal_mulai);
            }
            if ($request->filled('tanggal_selesai')) {
                $query->whereDate('tanggal_pemesanan', '<=', $request->tanggal_selesai);
            }

            $mulaiLabel = $request->filled('tanggal_mulai')
                ? Carbon::parse($request->tanggal_mulai)->translatedFormat('j M Y')
                : 'Awal';
            $selesaiLabel = $request->filled('tanggal_selesai')
                ? Carbon::parse($request->tanggal_selesai)->translatedFormat('j M Y')
                : 'Sekarang';
            $labelPeriode = "{$mulaiLabel} – {$selesaiLabel}";
        } elseif ($request->filled('bulan') && preg_match('/^\d{4}-\d{2}$/', $request->bulan)) {
            $bulan = Carbon::createFromFormat('Y-m', $request->bulan);
            $query->whereYear('tanggal_pemesanan', $bulan->year)
                ->whereMonth('tanggal_pemesanan', $bulan->month);
            $labelPeriode = $bulan->translatedFormat('F Y');
        }

        if ($request->filled('fotografer_id')) {
            $query->where('fotografer_id', $request->fotografer_id);
        }

        if ($request->filled('status_booking')) {
            $query->where('status_booking', $request->status_booking);
        }

        $pemesanans = $query->latest('tanggal_pemesanan')->get();

        $totalDpTerverifikasi = 0;
        $totalPelunasanTerverifikasi = 0;
        $subtotalPerFotografer = [];

        foreach ($pemesanans as $p) {
            $dpTerverifikasi = $p->transaksiPembayaran
                ->where('jenis_pembayaran', 'dp')
                ->sum('total_bayar');

            $pelunasanTerverifikasi = $p->transaksiPembayaran
                ->where('jenis_pembayaran', 'pelunasan')
                ->sum('total_bayar');

            $p->dp_terverifikasi = $dpTerverifikasi;
            $p->pelunasan_terverifikasi = $pelunasanTerverifikasi;
            $p->total_terverifikasi = $dpTerverifikasi + $pelunasanTerverifikasi;

            $totalDpTerverifikasi += $dpTerverifikasi;
            $totalPelunasanTerverifikasi += $pelunasanTerverifikasi;

            $fgId = $p->fotografer_id;
            if (! isset($subtotalPerFotografer[$fgId])) {
                $subtotalPerFotografer[$fgId] = [
                    'nama'            => $p->fotografer->nama ?? '-',
                    'jumlah_pesanan'  => 0,
                    'total_dp'        => 0,
                    'total_pelunasan' => 0,
                    'subtotal'        => 0,
                ];
            }

            $subtotalPerFotografer[$fgId]['jumlah_pesanan']++;
            $subtotalPerFotografer[$fgId]['total_dp']        += $dpTerverifikasi;
            $subtotalPerFotografer[$fgId]['total_pelunasan'] += $pelunasanTerverifikasi;
            $subtotalPerFotografer[$fgId]['subtotal']        += $p->total_terverifikasi;
        }

        $totalPendapatan = $totalDpTerverifikasi + $totalPelunasanTerverifikasi;

        return view('admin.rekap.index', compact(
            'pemesanans',
            'fotograferList',
            'labelPeriode',
            'totalDpTerverifikasi',
            'totalPelunasanTerverifikasi',
            'totalPendapatan',
            'subtotalPerFotografer'
        ));
    }

    public function reschedule(Request $request, int $id)
    {
        $pemesanan = Pemesanan::whereIn('status_booking', ['menunggu', 'aktif'])
            ->findOrFail($id);

        $request->validate([
            'tanggal_pelaksanaan' => ['required', 'date', 'after_or_equal:today'],
        ], [
            'tanggal_pelaksanaan.required'       => 'Tanggal pelaksanaan baru wajib diisi.',
            'tanggal_pelaksanaan.date'           => 'Format tanggal pelaksanaan tidak valid.',
            'tanggal_pelaksanaan.after_or_equal' => 'Jadwal baru minimal hari ini.',
        ]);

        $pemesanan->update([
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
        ]);

        return back()->with('success', 'Jadwal pemotretan berhasil diubah oleh Admin.');
    }
}