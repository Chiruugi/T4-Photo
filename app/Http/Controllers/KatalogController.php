<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use App\Models\ProfilFotografer;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class KatalogController extends Controller
{
    /**
     * Memecah teks gabungan (mis. "Jakarta & Bandung", "Wisuda, Keluarga")
     * menjadi daftar pilihan tunggal yang rapi dan unik.
     */
    public static function ekstrakOpsiUnik(iterable $kumpulanTeks, array $opsiBawaan = []): array
    {
        return collect($opsiBawaan)
            ->merge($kumpulanTeks)
            ->filter()
            ->flatMap(function ($teks) {
                return preg_split('/\s*(?:&|,|\/|\bdan\b)\s*/i', (string) $teks, -1, PREG_SPLIT_NO_EMPTY);
            })
            ->map(fn ($item) => Str::title(Str::lower(trim($item))))
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    public function home()
    {
        $profilAktif = ProfilFotografer::whereHas('user', fn ($q) => $q->where('is_active', true))
            ->get(['lokasi_domisili', 'jenis_layanan']);

        $listLayanan = self::ekstrakOpsiUnik(
            $profilAktif->pluck('jenis_layanan'),
            ['Wisuda', 'Keluarga', 'Pernikahan', 'Komersial']
        );

        $listDomisili = self::ekstrakOpsiUnik(
            $profilAktif->pluck('lokasi_domisili')
        );

        $fotograferPilihan = ProfilFotografer::with('user')
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('listLayanan', 'listDomisili', 'fotograferPilihan'));
    }

    public function index(Request $request)
    {
        $profilAktif = ProfilFotografer::whereHas('user', fn ($q) => $q->where('is_active', true))
            ->get(['lokasi_domisili', 'jenis_layanan']);

        $listLayanan = self::ekstrakOpsiUnik(
            $profilAktif->pluck('jenis_layanan'),
            ['Wisuda', 'Keluarga', 'Pernikahan', 'Komersial']
        );

        $listDomisili = self::ekstrakOpsiUnik(
            $profilAktif->pluck('lokasi_domisili')
        );

        $selectedLayanan = collect(Arr::wrap($request->input('layanan', [])))
            ->filter(fn ($val) => filled($val) && $val !== 'semua')
            ->values()
            ->all();

        $query = ProfilFotografer::with(['user', 'paketLayanan' => fn ($q) => $q->where('status_paket', 'aktif')])
            ->whereHas('user', fn ($q) => $q->where('is_active', true));

        if (! empty($selectedLayanan)) {
            $query->where(function ($q) use ($selectedLayanan) {
                foreach ($selectedLayanan as $layanan) {
                    $q->orWhere('jenis_layanan', 'like', '%' . trim($layanan) . '%');
                }
            });
        }

        if ($request->filled('kota')) {
            $kota = trim((string) $request->kota);
            $query->where('lokasi_domisili', 'like', "%{$kota}%");
        }

        if ($request->filled('q')) {
            $keyword = trim((string) $request->q);
            $query->whereHas('user', fn ($q) => $q->where('nama', 'like', "%{$keyword}%"));
        }

        $fotografers = $query->paginate(9)->withQueryString();
        $totalPaket = PaketLayanan::where('status_paket', 'aktif')->count();

        return view('katalog.index', compact(
            'fotografers',
            'listLayanan',
            'listDomisili',
            'selectedLayanan',
            'totalPaket'
        ));
    }

    public function show($id)
    {
        $fotografer = ProfilFotografer::with([
            'user',
            'paketLayanan' => fn ($q) => $q->where('status_paket', 'aktif')->orderBy('harga'),
        ])
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->findOrFail($id);

        return view('katalog.show', compact('fotografer'));
    }
}