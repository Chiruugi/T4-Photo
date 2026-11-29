<?php

namespace App\Http\Controllers\Fotografer;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemesananController extends Controller
{
    private function queryMilikFotografer()
    {
        return Pemesanan::with(['pelanggan', 'paketLayanan'])
            ->where('fotografer_id', auth()->id());
    }

    public function index(Request $request): View
    {
        $base = $this->queryMilikFotografer();

        $statistik = [
            'diajukan'  => (clone $base)->where('status_booking', 'menunggu')->count(),
            'disetujui' => (clone $base)->where('status_booking', 'aktif')->count(),
            'ditolak'   => (clone $base)->where('status_booking', 'ditolak')->count(),
        ];
        $statistik['aktif'] = $statistik['diajukan'] + $statistik['disetujui'];

        $tab = $request->query('tab') === 'ditolak' ? 'ditolak' : 'aktif';

        $daftarQuery = (clone $base)->whereIn(
            'status_booking',
            $tab === 'ditolak' ? ['ditolak'] : ['menunggu', 'aktif']
        );

        if ($request->filled('cari')) {
            $keyword = trim((string) $request->cari);
            $daftarQuery->where(function ($q) use ($keyword) {
                $q->where('nomor_invoice', 'like', "%{$keyword}%")
                  ->orWhereHas('pelanggan', function ($p) use ($keyword) {
                      $p->where('nama', 'like', "%{$keyword}%");
                  });
            });
        }

        $pemesanans = $daftarQuery
            ->orderByDesc('tanggal_pemesanan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $detail = null;
        if ($request->filled('detail')) {
            $detail = (clone $base)->find($request->detail);
        }
        $detail ??= $pemesanans->first();

        return view('fotografer.pemesanan.index', compact(
            'statistik',
            'tab',
            'pemesanans',
            'detail'
        ));
    }

    // Detail kini tampil di halaman index, jadi show() hanya mengarahkan ke sana.
    public function show($id): RedirectResponse
    {
        $pemesanan = $this->queryMilikFotografer()->findOrFail($id);

        return $this->kembaliKeDaftar($pemesanan);
    }

    public function konfirmasi(Request $request, $id): RedirectResponse
    {
        $pemesanan = Pemesanan::where('fotografer_id', auth()->id())
            ->where('status_booking', 'menunggu')
            ->findOrFail($id);

        $request->validate([
            'aksi'             => ['required', 'in:setujui,tolak'],
            'alasan_penolakan' => ['required_if:aksi,tolak', 'nullable', 'string', 'max:1000'],
        ], [
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($request->aksi === 'tolak') {
            $pemesanan->update([
                'status_booking'   => 'ditolak',
                'status_invoice'   => 'ditolak',
                'alasan_penolakan' => $request->alasan_penolakan,
            ]);

            return $this->kembaliKeDaftar($pemesanan)
                ->with('success', 'Pesanan berhasil ditolak.');
        }

        $pemesanan->update(['status_booking' => 'aktif']);

        return $this->kembaliKeDaftar($pemesanan)
            ->with('success', 'Pesanan berhasil disetujui dan diaktifkan.');
    }

    private function kembaliKeDaftar(Pemesanan $pemesanan): RedirectResponse
    {
        return redirect()->route('fotografer.pemesanan.index', [
            'tab'    => $pemesanan->status_booking === 'ditolak' ? 'ditolak' : 'aktif',
            'detail' => $pemesanan->id,
        ]);
    }

    public function uploadHasil(Request $request, $id)
    {
        $pemesanan = Pemesanan::where('fotografer_id', auth()->id())
            ->where('status_booking', 'aktif')
            ->whereIn('status_invoice', Pemesanan::STATUS_INVOICE_BOLEH_KIRIM_HASIL)
            ->findOrFail($id);

        if (! $pemesanan->sesi_sudah_dimulai) {
            return back()
                ->withErrors(['link_hasil' => 'Hasil hanya dapat dikirim pada atau setelah tanggal sesi.'])
                ->withInput();
        }

        $request->validate([
            'link_hasil' => ['required', 'url', 'starts_with:https://'],
        ], [
            'link_hasil.required'    => 'Link hasil foto wajib diisi.',
            'link_hasil.url'         => 'Link hasil foto harus berupa URL yang valid.',
            'link_hasil.starts_with' => 'Link hasil foto harus diawali dengan https://',
        ]);

        $pemesanan->update([
            'link_hasil'           => $request->link_hasil,
            'catatan_revisi_hasil' => null,
        ]);

        return redirect()
            ->route('fotografer.hasilpesan.index', ['detail' => $pemesanan->id])
            ->with('success', 'Link hasil foto berhasil dikirim ke admin.');
    }

    public function reschedule(Request $request, int $id)
    {
        $pemesanan = Pemesanan::where('fotografer_id', auth()->id())
            ->whereIn('status_booking', ['menunggu', 'aktif'])
            ->findOrFail($id);

        $request->validate([
            'tanggal_pelaksanaan' => ['required', 'date', 'after_or_equal:today'],
        ], [
            'tanggal_pelaksanaan.required'       => 'Tanggal pelaksanaan baru wajib diisi.',
            'tanggal_pelaksanaan.date'           => 'Format tanggal pelaksanaan tidak valid.',
            'tanggal_pelaksanaan.after_or_equal' => 'Jadwal baru minimal hari ini.',
        ]);

        $pemesanan->update([
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
        ]);

        return back()->with('success', 'Jadwal pemotretan berhasil diperbarui.');
    }
    
}