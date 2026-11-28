<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $pelangganId = auth()->id();

        $stats = [
            'menunggu' => Pemesanan::where('pelanggan_id', $pelangganId)->where('status_booking', 'menunggu')->count(),
            'aktif'    => Pemesanan::where('pelanggan_id', $pelangganId)->where('status_booking', 'aktif')->count(),
            'selesai'  => Pemesanan::where('pelanggan_id', $pelangganId)->where('status_booking', 'selesai')->count(),
            'ditolak'  => Pemesanan::where('pelanggan_id', $pelangganId)->where('status_booking', 'ditolak')->count(),
        ];

        $riwayat = Pemesanan::with(['fotografer', 'paketLayanan', 'transaksiPembayaran'])
            ->where('pelanggan_id', $pelangganId)
            ->latest('tanggal_pemesanan')
            ->take(10)
            ->get();

        return view('pelanggan.dashboard', compact('stats', 'riwayat'));
    }
}
