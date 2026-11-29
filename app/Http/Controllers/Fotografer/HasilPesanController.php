<?php

namespace App\Http\Controllers\Fotografer;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HasilPesanController extends Controller
{
    public function index(Request $request): View
    {
        $base = Pemesanan::with(['pelanggan', 'paketLayanan', 'transaksiPembayaran'])
            ->where('fotografer_id', auth()->id())
            ->where('status_booking', 'aktif');

        $totalAktif = (clone $base)->count();

        $daftarQuery = clone $base;

        if ($request->filled('cari')) {
            $keyword = trim((string) $request->cari);
            $daftarQuery->where(function ($q) use ($keyword) {
                $q->where('nomor_invoice', 'like', "%{$keyword}%")
                  ->orWhereHas('pelanggan', function ($p) use ($keyword) {
                      $p->where('nama', 'like', "%{$keyword}%");
                  });
            });
        }

        $pesanans = $daftarQuery
            ->orderByDesc('tanggal_pelaksanaan')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        $detail = null;
        if ($request->filled('detail')) {
            $detail = (clone $base)->find($request->detail);
        }
        $detail ??= $pesanans->first();

        return view('fotografer.hasilpesan.index', compact('totalAktif', 'pesanans', 'detail'));
    }
}