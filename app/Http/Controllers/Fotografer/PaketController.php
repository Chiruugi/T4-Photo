<?php

namespace App\Http\Controllers\Fotografer;

use App\Http\Controllers\Controller;
use App\Models\PaketLayanan;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    private function getProfilId(): int
    {
        return auth()->user()->profilFotografer->id;
    }

    public function index()
    {
        $pakets = PaketLayanan::where('fotografer_id', $this->getProfilId())
            ->withCount('pemesanan')
            ->orderByDesc('created_at')
            ->get();

        return view('fotografer.paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('fotografer.paket.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_paket'       => ['required', 'string', 'max:255'],
            'harga'            => ['required', 'numeric', 'min:1000'],
            'persentase_dp'    => ['required', 'integer', 'min:1', 'max:100'],
            'durasi_jam'       => ['required', 'integer', 'min:1'],
            'jumlah_foto_edit' => ['required', 'integer', 'min:1'],
            'deskripsi'        => ['required', 'string'],
            'status_paket'     => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama_paket.required'       => 'Nama paket wajib diisi.',
            'harga.required'            => 'Harga wajib diisi.',
            'harga.min'                 => 'Harga minimal Rp 1.000.',
            'persentase_dp.required'    => 'Persentase DP wajib diisi.',
            'persentase_dp.min'         => 'Persentase DP minimal 1%.',
            'persentase_dp.max'         => 'Persentase DP maksimal 100%.',
            'durasi_jam.required'       => 'Durasi jam wajib diisi.',
            'jumlah_foto_edit.required' => 'Jumlah foto edit wajib diisi.',
            'deskripsi.required'        => 'Deskripsi wajib diisi.',
            'status_paket.required'     => 'Status paket wajib dipilih.',
        ]);

        PaketLayanan::create([
            'fotografer_id'    => $this->getProfilId(),
            'nama_paket'       => $request->nama_paket,
            'harga'            => $request->harga,
            'persentase_dp'    => $request->persentase_dp,
            'durasi_jam'       => $request->durasi_jam,
            'jumlah_foto_edit' => $request->jumlah_foto_edit,
            'deskripsi'        => $request->deskripsi,
            'status_paket'     => $request->status_paket,
        ]);

        return redirect()->route('fotografer.paket.index')
            ->with('success', 'Paket layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $paket = PaketLayanan::where('fotografer_id', $this->getProfilId())->findOrFail($id);

        return view('fotografer.paket.edit', compact('paket'));
    }

    public function update(Request $request, $id)
    {
        $paket = PaketLayanan::where('fotografer_id', $this->getProfilId())->findOrFail($id);

        $request->validate([
            'nama_paket'       => ['required', 'string', 'max:255'],
            'harga'            => ['required', 'numeric', 'min:1000'],
            'persentase_dp'    => ['required', 'integer', 'min:1', 'max:100'],
            'durasi_jam'       => ['required', 'integer', 'min:1'],
            'jumlah_foto_edit' => ['required', 'integer', 'min:1'],
            'deskripsi'        => ['required', 'string'],
            'status_paket'     => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama_paket.required'       => 'Nama paket wajib diisi.',
            'harga.required'            => 'Harga wajib diisi.',
            'harga.min'                 => 'Harga minimal Rp 1.000.',
            'persentase_dp.min'         => 'Persentase DP minimal 1%.',
            'persentase_dp.max'         => 'Persentase DP maksimal 100%.',
            'durasi_jam.required'       => 'Durasi jam wajib diisi.',
            'jumlah_foto_edit.required' => 'Jumlah foto edit wajib diisi.',
            'deskripsi.required'        => 'Deskripsi wajib diisi.',
            'status_paket.required'     => 'Status paket wajib dipilih.',
        ]);

        $paket->update($request->only([
            'nama_paket', 'harga', 'persentase_dp', 'durasi_jam',
            'jumlah_foto_edit', 'deskripsi', 'status_paket',
        ]));

        return redirect()->route('fotografer.paket.index')
            ->with('success', 'Paket layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $paket = PaketLayanan::where('fotografer_id', $this->getProfilId())
            ->withCount('pemesanan')
            ->findOrFail($id);

        if ($paket->pemesanan_count > 0) {
            $paket->update(['status_paket' => 'nonaktif']);
            return redirect()->route('fotografer.paket.index')
                ->with('success', 'Paket memiliki riwayat pesanan, status diubah menjadi nonaktif.');
        }

        $paket->delete();

        return redirect()->route('fotografer.paket.index')
            ->with('success', 'Paket layanan berhasil dihapus.');
    }
}
