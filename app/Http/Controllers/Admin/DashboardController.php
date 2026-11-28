<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\TransaksiPembayaran;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFotograferAktif = User::where('role', 'fotografer')->where('is_active', true)->count();
        $totalPelanggan       = User::where('role', 'pelanggan')->count();
        $menungguVerifikasi   = TransaksiPembayaran::where('status_pembayaran', 'menunggu_verifikasi')->count();
        $menungguCekHasil     = Pemesanan::where('status_invoice', 'dp')->whereNotNull('link_hasil')->count();
        $menungguPelunasan    = Pemesanan::where('status_invoice', 'menunggu_pelunasan')->count();
        $siapKirimHasil       = Pemesanan::where('status_invoice', 'lunas')->where('status_booking', 'aktif')->count();
        $totalPendapatan      = TransaksiPembayaran::where('status_pembayaran', 'terverifikasi')->sum('total_bayar');

        $pesananAktif = Pemesanan::with(['pelanggan', 'fotografer', 'paketLayanan'])
            ->where('status_booking', 'aktif')
            ->orderBy('tanggal_pelaksanaan')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalFotograferAktif',
            'totalPelanggan',
            'menungguVerifikasi',
            'menungguCekHasil',
            'menungguPelunasan',
            'siapKirimHasil',
            'totalPendapatan',
            'pesananAktif'
        ));
    }
}
