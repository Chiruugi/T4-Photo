<?php

namespace App\Http\Controllers\Fotografer;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemesanan::with(['pelanggan', 'paketLayanan'])
            ->where('fotografer_id', auth()->id());

        if ($request->filled('status_booking')) {
            $query->where('status_booking', $request->status_booking);
        }

        $pemesanans = $query->latest('tanggal_pemesanan')->paginate(15)->withQueryString();

        return view('fotografer.pemesanan.index', compact('pemesanans'));
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::with(['pelanggan', 'paketLayanan', 'transaksiPembayaran'])
            ->where('fotografer_id', auth()->id())
            ->findOrFail($id);

        return view('fotografer.pemesanan.show', compact('pemesanan'));
    }

    public function konfirmasi(Request $request, $id)
    {
        $pemesanan = Pemesanan::where('fotografer_id', auth()->id())
            ->where('status_booking', 'menunggu')
            ->findOrFail($id);

        $request->validate([
            'aksi' => ['required', 'in:setujui,tolak'],
        ]);

        if ($request->aksi === 'tolak') {
            $request->validate([
                'alasan_penolakan' => ['required', 'string', 'max:1000'],
            ], [
                'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            ]);

            $pemesanan->update([
                'status_booking'   => 'ditolak',
                'status_invoice'   => 'ditolak',
                'alasan_penolakan' => $request->alasan_penolakan,
            ]);

            return redirect()->route('fotografer.pemesanan.show', $pemesanan->id)
                ->with('success', 'Pesanan berhasil ditolak.');
        }

        $pemesanan->update([
            'status_booking' => 'aktif',
        ]);

        return redirect()->route('fotografer.pemesanan.show', $pemesanan->id)
            ->with('success', 'Pesanan berhasil disetujui dan diaktifkan.');
    }

    public function uploadHasil(Request $request, $id)
    {
        $pemesanan = Pemesanan::where('fotografer_id', auth()->id())
            ->where('status_booking', 'aktif')
            ->whereIn('status_invoice', ['dp', 'menunggu_pelunasan'])
            ->findOrFail($id);

        $request->validate([
            'link_hasil' => ['required', 'url', 'starts_with:https://'],
        ], [
            'link_hasil.required'     => 'Link hasil foto wajib diisi.',
            'link_hasil.url'          => 'Link hasil foto harus berupa URL yang valid.',
            'link_hasil.starts_with'  => 'Link hasil foto harus diawali dengan https://',
        ]);

        $pemesanan->update([
            'link_hasil'           => $request->link_hasil,
            'catatan_revisi_hasil' => null,
        ]);

        return redirect()->route('fotografer.pemesanan.show', $pemesanan->id)
            ->with('success', 'Link hasil foto berhasil disimpan.');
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
