<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\TransaksiPembayaran;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pesananBulanIni = Pemesanan::whereMonth('tanggal_pemesanan', now()->month)
            ->whereYear('tanggal_pemesanan', now()->year)
            ->count();

        $perluVerifikasi = TransaksiPembayaran::where('status_pembayaran', 'menunggu_verifikasi')
            ->count();

        $fotograferAktif = User::where('role', 'fotografer')
            ->where('is_active', true)
            ->count();

        $pembayaranTerverifikasi = TransaksiPembayaran::where('status_pembayaran', 'terverifikasi')
            ->sum('total_bayar');

        $pesananTerbaru = Pemesanan::with(['pelanggan', 'fotografer'])
            ->latest('created_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'pesananBulanIni',
            'perluVerifikasi',
            'fotograferAktif',
            'pembayaranTerverifikasi',
            'pesananTerbaru'
        ));
    }
}