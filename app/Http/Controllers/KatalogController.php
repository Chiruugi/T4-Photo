<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use App\Models\ProfilFotografer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function home(): View
    {
        $fotograferPilihan = ProfilFotografer::with(['user', 'paketLayanan' => fn ($q) => $q->where('status_paket', 'aktif')])
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->whereHas('paketLayanan', fn ($q) => $q->where('status_paket', 'aktif'))
            ->latest()
            ->take(3)
            ->get();

        $listLayanan = ['Wisuda', 'Keluarga', 'Pernikahan', 'Komersial'];
        $listDomisili = ProfilFotografer::whereHas('user', fn ($q) => $q->where('is_active', true))
            ->pluck('lokasi_domisili')
            ->filter()
            ->unique()
            ->values();
        $listGaya = ProfilFotografer::whereHas('user', fn ($q) => $q->where('is_active', true))
            ->pluck('gaya_foto')
            ->filter()
            ->unique()
            ->values();

        return view('home', compact('fotograferPilihan', 'listLayanan', 'listDomisili', 'listGaya'));
    }

    public function index(Request $request): View
    {
        $query = ProfilFotografer::with(['user', 'paketLayanan' => fn ($q) => $q->where('status_paket', 'aktif')])
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->whereHas('paketLayanan', fn ($q) => $q->where('status_paket', 'aktif'));

        // Pencarian nama fotografer (?q=...)
        if ($request->filled('q')) {
            $query->whereHas('user', fn ($q) => $q->where('nama', 'like', '%' . $request->q . '%'));
        }

        // Filter jenis layanan (mendukung ?layanan=Wisuda dari beranda maupun ?layanan[]=... dari checkbox katalog)
        $selectedLayanan = array_filter((array) $request->input('layanan', []), fn ($v) => $v && $v !== 'semua');
        if (! empty($selectedLayanan)) {
            $query->whereIn('jenis_layanan', $selectedLayanan);
        }

        // Filter domisili (?kota=...)
        if ($request->filled('kota') && $request->kota !== 'Semua kota') {
            $query->where('lokasi_domisili', 'like', '%' . $request->kota . '%');
        }

        // Filter gaya foto (?gaya=... dari form pencarian beranda)
        if ($request->filled('gaya') && $request->gaya !== 'Pilih Jenis Foto') {
            $query->where('gaya_foto', 'like', '%' . $request->gaya . '%');
        }

        $totalPaket = PaketLayanan::where('status_paket', 'aktif')
            ->whereIn('fotografer_id', (clone $query)->pluck('id'))
            ->count();

        $fotografers = $query->paginate(9)->withQueryString();

        $listLayanan = ['Pernikahan', 'Wisuda', 'Keluarga', 'Komersial'];
        $listDomisili = ['Jakarta Selatan', 'Depok', 'Bogor', 'Tangerang', 'Bekasi'];

        return view('katalog.index', compact('fotografers', 'totalPaket', 'listLayanan', 'listDomisili', 'selectedLayanan'));
    }

    public function show(int $id): View
    {
        $fotografer = ProfilFotografer::with([
            'user',
            'paketLayanan' => fn ($q) => $q->where('status_paket', 'aktif'),
        ])
        ->whereHas('user', fn ($q) => $q->where('is_active', true))
        ->findOrFail($id);
        return view('katalog.show', compact('fotografer'));
    }
}