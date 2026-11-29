<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemesananController extends Controller
{
    public function index(Request $request): View
    {
        $totalPesanan = Pemesanan::count();
        $jumlahMenunggu = Pemesanan::where('status_booking', 'menunggu')->count();
        $jumlahAktif = Pemesanan::where('status_booking', 'aktif')->count();
        $jumlahSelesai = Pemesanan::where('status_booking', 'selesai')->count();

        $query = Pemesanan::with(['pelanggan', 'fotografer', 'paketLayanan']);

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('nomor_invoice', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status_booking', $request->status);
        }

        if ($request->filled('fotografer') && $request->fotografer !== 'semua') {
            $query->where('fotografer_id', $request->fotografer);
        }

        if ($request->filled('periode')) {
            // Format periode: YYYY-MM (contoh: 2026-11)
            $parts = explode('-', $request->periode);
            if (count($parts) === 2) {
                $query->whereYear('tanggal_pemesanan', (int) $parts[0])
                    ->whereMonth('tanggal_pemesanan', (int) $parts[1]);
            }
        }

        $sort = $request->get('urut', 'terbaru');
        if ($sort === 'terlama') {
            $query->oldest('created_at');
        } else {
            $query->latest('created_at');
        }

        $pemesananList = $query->paginate(8)->withQueryString();

        $daftarFotografer = User::where('role', 'fotografer')
            ->orderBy('nama')
            ->get();

        $selectedPemesanan = null;
        if ($request->filled('edit')) {
            $selectedPemesanan = Pemesanan::with(['pelanggan', 'fotografer', 'paketLayanan'])
                ->find($request->edit);
        }
        if (! $selectedPemesanan) {
            $selectedPemesanan = $pemesananList->first();
        }

        return view('admin.pesanan.index', compact(
            'totalPesanan',
            'jumlahMenunggu',
            'jumlahAktif',
            'jumlahSelesai',
            'pemesananList',
            'daftarFotografer',
            'selectedPemesanan'
        ));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status_booking'      => ['required', 'in:menunggu,aktif,selesai,ditolak'],
            'tanggal_pelaksanaan' => ['required', 'date'],
        ], [
            'status_booking.required'      => 'Status booking wajib dipilih.',
            'status_booking.in'            => 'Status booking tidak valid.',
            'tanggal_pelaksanaan.required' => 'Tanggal sesi wajib diisi.',
            'tanggal_pelaksanaan.date'     => 'Format tanggal sesi tidak valid.',
        ]);

        $pemesanan = Pemesanan::findOrFail($id);

        $tanggalBaru = \Carbon\Carbon::parse($validated['tanggal_pelaksanaan']);
        if ($pemesanan->tanggal_pelaksanaan) {
            $jamLama = \Carbon\Carbon::parse($pemesanan->tanggal_pelaksanaan);
            $tanggalBaru->setTime($jamLama->hour, $jamLama->minute, $jamLama->second);
        }

        $pemesanan->update([
            'status_booking'      => $validated['status_booking'],
            'tanggal_pelaksanaan' => $tanggalBaru,
        ]);

        return redirect()
            ->route('admin.pemesanan.index', ['edit' => $pemesanan->id])
            ->with('success', "Pemesanan {$pemesanan->nomor_invoice} berhasil diperbarui.");
    }
}