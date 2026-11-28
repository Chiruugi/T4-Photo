<?php

namespace App\Http\Controllers\Fotografer;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $fotograferId = auth()->id();

        $stats = [
            'menunggu' => Pemesanan::where('fotografer_id', $fotograferId)->where('status_booking', 'menunggu')->count(),
            'aktif'    => Pemesanan::where('fotografer_id', $fotograferId)->where('status_booking', 'aktif')->count(),
            'selesai'  => Pemesanan::where('fotografer_id', $fotograferId)->where('status_booking', 'selesai')->count(),
        ];

        $jadwalTerdekat = Pemesanan::with(['pelanggan', 'paketLayanan'])
            ->where('fotografer_id', $fotograferId)
            ->where('status_booking', 'aktif')
            ->where('tanggal_pelaksanaan', '>=', now())
            ->orderBy('tanggal_pelaksanaan')
            ->take(5)
            ->get();

        $pesananMenunggu = Pemesanan::with(['pelanggan', 'paketLayanan'])
            ->where('fotografer_id', $fotograferId)
            ->where('status_booking', 'menunggu')
            ->latest('tanggal_pemesanan')
            ->take(5)
            ->get();

        return view('fotografer.dashboard', compact('stats', 'jadwalTerdekat', 'pesananMenunggu'));
    }
}
