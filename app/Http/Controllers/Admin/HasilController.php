<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HasilController extends Controller
{
    public function index(Request $request): View
    {
        $perluDiperiksaCount = Pemesanan::whereNotNull('link_hasil')
            ->where('link_hasil', '!=', '')
            ->where('status_invoice', 'dp')
            ->whereNull('catatan_revisi_hasil')
            ->count();

        $perluPerbaikanCount = Pemesanan::whereNotNull('link_hasil')
            ->where('link_hasil', '!=', '')
            ->whereNotNull('catatan_revisi_hasil')
            ->where('status_booking', '!=', 'selesai')
            ->count();

        $siapDikirimCount = Pemesanan::whereNotNull('link_hasil')
            ->where('link_hasil', '!=', '')
            ->where('status_invoice', 'lunas')
            ->where('status_booking', '!=', 'selesai')
            ->count();

        $query = Pemesanan::with(['pelanggan', 'fotografer', 'paketLayanan'])
            ->whereNotNull('link_hasil')
            ->where('link_hasil', '!=', '')
            ->where('status_invoice', 'dp')
            ->whereNull('catatan_revisi_hasil');

        if ($request->filled('cari')) {
            $keyword = $request->string('cari')->trim();
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_invoice', 'like', "%{$keyword}%")
                    ->orWhereHas('pelanggan', fn ($u) => $u->where('nama', 'like', "%{$keyword}%"));
            });
        }

        $antreanHasil = $query->latest('updated_at')->get();

        $selectedHasil = null;
        if ($request->filled('periksa')) {
            $selectedHasil = Pemesanan::with(['pelanggan', 'fotografer', 'paketLayanan'])
                ->find($request->periksa);
        }
        if (! $selectedHasil) {
            $selectedHasil = $antreanHasil->first();
        }

        $siapDikirim = Pemesanan::with(['pelanggan', 'fotografer', 'paketLayanan'])
            ->whereNotNull('link_hasil')
            ->where('link_hasil', '!=', '')
            ->where('status_invoice', 'lunas')
            ->where('status_booking', '!=', 'selesai')
            ->latest('updated_at')
            ->first();

        return view('admin.hasil.index', compact(
            'perluDiperiksaCount',
            'perluPerbaikanCount',
            'siapDikirimCount',
            'antreanHasil',
            'selectedHasil',
            'siapDikirim'
        ));
    }

    public function periksa(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'aksi'    => ['required', 'in:perbaikan,sesuai'],
            'catatan' => ['nullable', 'string', 'max:1000', 'required_if:aksi,perbaikan'],
        ], [
            'aksi.required'       => 'Tindakan pemeriksaan wajib dipilih.',
            'catatan.required_if' => 'Catatan pemeriksaan wajib diisi jika meminta perbaikan hasil.',
        ]);

        $pemesanan = Pemesanan::findOrFail($id);

        if ($validated['aksi'] === 'perbaikan') {
            $pemesanan->update([
                'catatan_revisi_hasil' => $validated['catatan'],
            ]);

            return redirect()
                ->route('admin.hasil.index', array_filter(['cari' => $request->get('cari')]))
                ->with('success', "Permintaan perbaikan untuk {$pemesanan->nomor_invoice} telah dikirim ke fotografer.");
        }

        $pemesanan->update([
            'catatan_revisi_hasil' => null,
        ]);

        return redirect()
            ->route('admin.hasil.index', array_filter(['cari' => $request->get('cari')]))
            ->with('success', "Hasil foto {$pemesanan->nomor_invoice} dinyatakan sesuai dan siap ditagihkan pelunasan.");
    }

    public function kirim(int $id): RedirectResponse
    {
        $pemesanan = Pemesanan::findOrFail($id);

        if ($pemesanan->status_invoice !== 'lunas' || empty($pemesanan->link_hasil)) {
            return back()->withErrors(['kirim' => 'Tautan hasil hanya dapat dikirim setelah pembayaran lunas dan tautan hasil tersedia.']);
        }

        $pemesanan->update([
            'status_booking' => 'selesai',
        ]);

        return redirect()
            ->route('admin.hasil.index')
            ->with('success', "Tautan hasil foto untuk {$pemesanan->nomor_invoice} berhasil dikirim ke pelanggan.");
    }
}