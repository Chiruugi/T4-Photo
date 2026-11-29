<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use App\Models\ProfilFotografer;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class KatalogController extends Controller
{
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

        // Gabungkan kategori utama dengan isian layanan unik dari fotografer
        $listLayanan = self::ekstrakOpsiUnik(
            $profilAktif->pluck('jenis_layanan'),
            ['Wisuda', 'Keluarga', 'Pernikahan', 'Komersial']
        );

        // Pecah "Kota & Kota" menjadi pilihan kota satuan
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

        // Mendukung ?layanan=Wisuda (dari beranda) maupun ?layanan[]=Wisuda (dari sidebar katalog)
        $selectedLayanan = collect(Arr::wrap($request->input('layanan', [])))
            ->filter(fn ($val) => filled($val) && $val !== 'semua')
            ->values()
            ->all();

        $query = ProfilFotografer::with(['user', 'paketLayanan' => fn ($q) => $q->where('status_paket', 'aktif')])
            ->whereHas('user', fn ($q) => $q->where('is_active', true));

        // Filter Jenis Layanan (cocokkan sebagian teks agar "Wisuda, Pernikahan" tetap terjaring)
        if (! empty($selectedLayanan)) {
            $query->where(function ($q) use ($selectedLayanan) {
                foreach ($selectedLayanan as $layanan) {
                    $q->orWhere('jenis_layanan', 'like', '%' . trim($layanan) . '%');
                }
            });
        }

        // Filter Lokasi (cocokkan sebagian teks agar "Jakarta & Bandung" tetap terjaring)
        if ($request->filled('kota')) {
            $kota = trim((string) $request->kota);
            $query->where('lokasi_domisili', 'like', "%{$kota}%");
        }

        // Pencarian nama fotografer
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
}