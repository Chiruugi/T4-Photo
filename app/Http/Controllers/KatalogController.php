<?php

namespace App\Http\Controllers;

use App\Models\ProfilFotografer;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /**
     * Menampilkan daftar fotografer aktif dengan paket aktif.
     * Mendukung pencarian nama, filter jenis_layanan, harga_min, harga_max.
     */
    public function index(Request $request)
    {
        // Ambil distinct jenis_layanan untuk dropdown filter
        $jenisLayananList = ProfilFotografer::whereHas('user', fn($q) => $q->where('is_active', true))
            ->whereHas('paketLayanan', fn($q) => $q->where('status_paket', 'aktif'))
            ->whereNotNull('jenis_layanan')
            ->distinct()
            ->pluck('jenis_layanan')
            ->sort()
            ->values();

        $query = ProfilFotografer::with(['user', 'paketLayanan' => fn($q) => $q->where('status_paket', 'aktif')])
            ->whereHas('user', fn($q) => $q->where('is_active', true))
            ->whereHas('paketLayanan', fn($q) => $q->where('status_paket', 'aktif'));

        // Filter: nama fotografer
        if ($request->filled('nama')) {
            $query->whereHas('user', fn($q) => $q->where('nama', 'like', '%' . $request->nama . '%'));
        }

        // Filter: jenis_layanan
        if ($request->filled('jenis_layanan')) {
            $query->where('jenis_layanan', $request->jenis_layanan);
        }

        // Filter: rentang harga paket
        if ($request->filled('harga_min') || $request->filled('harga_max')) {
            $query->whereHas('paketLayanan', function ($q) use ($request) {
                $q->where('status_paket', 'aktif');
                if ($request->filled('harga_min')) {
                    $q->where('harga', '>=', $request->harga_min);
                }
                if ($request->filled('harga_max')) {
                    $q->where('harga', '<=', $request->harga_max);
                }
            });
        }

        $fotografers = $query->paginate(12)->withQueryString();

        return view('katalog.index', compact('fotografers', 'jenisLayananList'));
    }

    /**
     * Menampilkan detail profil fotografer beserta paket aktif.
     * NO_WHATSAPP tidak ditampilkan di halaman ini.
     */
    public function show($id)
    {
        $profil = ProfilFotografer::with([
            'user',
            'paketLayanan' => fn($q) => $q->where('status_paket', 'aktif')->orderBy('harga'),
        ])
            ->whereHas('user', fn($q) => $q->where('is_active', true))
            ->findOrFail($id);

        return view('katalog.show', compact('profil'));
    }
}
