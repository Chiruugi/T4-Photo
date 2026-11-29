<?php

namespace App\Http\Controllers\Fotografer;

use App\Http\Controllers\Controller;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $profil = $user->profilFotografer;

        $baseQuery = Pemesanan::with(['pelanggan', 'paketLayanan', 'transaksiPembayaran'])
            ->where(function ($query) use ($user, $profil) {
                $query->where('fotografer_id', $user->id);

                if ($profil) {
                    $query->orWhereHas('paketLayanan', function ($paketQuery) use ($profil) {
                        $paketQuery->where('fotografer_id', $profil->id);
                    });
                }
            });

        $statistik = [
            'permintaan_baru' => (clone $baseQuery)->where('status_booking', 'menunggu')->count(),
            'pesanan_aktif'   => (clone $baseQuery)->where('status_booking', 'aktif')->count(),
            'menunggu_hasil'  => (clone $baseQuery)
                ->where('status_booking', 'aktif')
                ->where(function ($q) {
                    $q->whereNull('link_hasil')
                      ->orWhere('link_hasil', '');
                })
                ->count(),
            'selesai_count'   => (clone $baseQuery)->where('status_booking', 'selesai')->count(),
            'ditolak_count'   => (clone $baseQuery)->where('status_booking', 'ditolak')->count(),
        ];

        $filteredQuery = clone $baseQuery;

        if ($request->filled('q')) {
            $keyword = trim((string) $request->q);
            $filteredQuery->where(function ($q) use ($keyword) {
                $q->where('nomor_invoice', 'like', "%{$keyword}%")
                  ->orWhereHas('pelanggan', function ($pelangganQuery) use ($keyword) {
                      $pelangganQuery->where('nama', 'like', "%{$keyword}%");
                  });
            });
        }

        if ($request->filled('periode')) {
            $parts = explode('-', (string) $request->periode);
            if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
                $filteredQuery->whereYear('tanggal_pelaksanaan', (int) $parts[0])
                              ->whereMonth('tanggal_pelaksanaan', (int) $parts[1]);
            }
        }

        if ($request->filled('paket')) {
            $filteredQuery->where('paket_id', $request->paket);
        }

        if ($request->filled('status') && in_array($request->status, ['menunggu', 'aktif', 'selesai', 'ditolak'], true)) {
            $filteredQuery->where('status_booking', $request->status);
        }

        $riwayat = $filteredQuery
            ->orderByDesc('tanggal_pelaksanaan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $detailPesanan = null;
        if ($request->filled('detail')) {
            $detailPesanan = (clone $baseQuery)->find($request->detail);
        }

        if (! $detailPesanan) {
            $detailPesanan = $riwayat->first();
        }

        $daftarPaket = $profil
            ? PaketLayanan::where('fotografer_id', $profil->id)
                ->orderBy('nama_paket')
                ->get()
            : collect();

        $periodeTersedia = (clone $baseQuery)
            ->whereNotNull('tanggal_pelaksanaan')
            ->orderByDesc('tanggal_pelaksanaan')
            ->pluck('tanggal_pelaksanaan')
            ->map(function ($tanggal) {
                $dt = $tanggal->copy()->timezone('Asia/Jakarta');

                return [
                    'value' => $dt->format('Y-m'),
                    'label' => $dt->translatedFormat('F Y'),
                ];
            })
            ->unique('value')
            ->values();

        return view('fotografer.dashboard', compact(
            'statistik',
            'riwayat',
            'detailPesanan',
            'daftarPaket',
            'periodeTersedia'
        ));
    }
}