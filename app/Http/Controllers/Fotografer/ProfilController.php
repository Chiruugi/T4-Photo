<?php

namespace App\Http\Controllers\Fotografer;

use App\Http\Controllers\Controller;
use App\Models\PaketLayanan;
use App\Models\ProfilFotografer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    private function profilSaatIni(): ProfilFotografer
    {
        $profil = auth()->user()->profilFotografer;
        abort_if(! $profil, 404, 'Profil fotografer belum dibuat.');

        return $profil;
    }

    public function edit(): View
    {
        $profil = $this->profilSaatIni();
        $profil->siapkanPaketBawaan();

        $pakets = PaketLayanan::where('fotografer_id', $profil->id)
            ->orderBy('harga')
            ->get();

        return view('fotografer.profil.edit', compact('profil', 'pakets'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $profil = $this->profilSaatIni();

        // Bersihkan input berformat (Rp900.000, 0812 3456 7890) sebelum divalidasi
        $request->merge([
            'no_whatsapp' => preg_replace('/\D/', '', (string) $request->no_whatsapp),
            'paket' => collect($request->input('paket', []))
                ->filter(fn ($p) => is_array($p))
                ->map(function ($p) {
                    $p['harga'] = preg_replace('/\D/', '', (string) ($p['harga'] ?? ''));

                    return $p;
                })
                ->all(),
        ]);

        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_whatsapp' => ['required', 'digits_between:9,15'],
            'lokasi_domisili' => ['nullable', 'string', 'max:255'],
            'pengalaman' => ['nullable', 'string', 'max:100'],
            'gaya_foto' => ['nullable', 'string', 'max:255'],
            'deskripsi_bio' => ['nullable', 'string', 'max:2000'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],

            'portofolio' => ['nullable', 'array'],
            'portofolio.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'paket' => ['nullable', 'array'],
            'paket.*.harga' => ['required', 'integer', 'min:1'],
            'paket.*.durasi_jam' => ['required', 'integer', 'min:1'],
            'paket.*.jumlah_foto_edit' => ['required', 'integer', 'min:1'],
            'paket.*.persentase_dp' => ['required', 'integer', 'between:'.PaketLayanan::DP_MIN.','.PaketLayanan::DP_MAX],
            'paket.*.deskripsi' => ['required', 'string'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.digits_between' => 'Nomor WhatsApp harus 9–15 angka.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 3MB.',
            'portofolio.*.image' => 'Setiap file portofolio harus berupa gambar.',
            'portofolio.*.mimes' => 'Format foto portofolio harus JPG, PNG, atau WebP.',
            'portofolio.*.max' => 'Ukuran setiap foto portofolio maksimal 5MB.',
            'paket.*.harga.required' => 'Harga paket wajib diisi.',
            'paket.*.harga.min' => 'Harga paket wajib lebih dari Rp0.',
            'paket.*.durasi_jam.required' => 'Durasi paket wajib diisi.',
            'paket.*.durasi_jam.min' => 'Durasi paket minimal 1 jam.',
            'paket.*.jumlah_foto_edit.required' => 'Jumlah foto edit wajib diisi.',
            'paket.*.jumlah_foto_edit.min' => 'Jumlah foto edit minimal 1.',
            'paket.*.persentase_dp.required' => 'Persentase DP wajib dipilih.',
            'paket.*.persentase_dp.between' => 'Persentase DP harus antara '.PaketLayanan::DP_MIN.'% dan '.PaketLayanan::DP_MAX.'%.',
            'paket.*.deskripsi.required' => 'Deskripsi paket wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $user, $profil) {
            $user->update([
                'nama' => $request->nama,
                'no_whatsapp' => $request->no_whatsapp,
            ]);

            $data = $request->only(['lokasi_domisili', 'pengalaman', 'gaya_foto', 'deskripsi_bio']);

            // Foto profil
            if ($request->hasFile('foto_profil')) {
                if ($profil->path_foto_profil) {
                    Storage::disk('public')->delete($profil->path_foto_profil);
                }
                $data['path_foto_profil'] = $request->file('foto_profil')->store('profiles', 'public');
            }

            // Portofolio: slot terisi → diganti, slot kosong → ditambahkan (maks. 3 foto)
            $daftar = $profil->portofolio_tersedia;

            for ($i = 0; $i < ProfilFotografer::MAKS_PORTOFOLIO; $i++) {
                $file = $request->file("portofolio.$i");
                if (! $file) {
                    continue;
                }

                if (isset($daftar[$i])) {
                    $pathBaru = $file->store('portfolios/'.$profil->id, 'public');
                    Storage::disk('public')->delete($daftar[$i]);
                    $daftar[$i] = $pathBaru;
                } elseif (count($daftar) < ProfilFotografer::MAKS_PORTOFOLIO) {
                    $daftar[] = $file->store('portfolios/'.$profil->id, 'public');
                }
            }

            $data['path_portofolio'] = $daftar;

            $profil->update($data);

            // Paket layanan: hanya milik fotografer ini
            $paketInput = $request->input('paket', []);

            if ($paketInput) {
                $pakets = PaketLayanan::where('fotografer_id', $profil->id)
                    ->whereIn('id', array_keys($paketInput))
                    ->get();

                foreach ($pakets as $paket) {
                    $in = $paketInput[$paket->id];

                    $paket->update([
                        'harga' => $in['harga'],
                        'durasi_jam' => $in['durasi_jam'],
                        'jumlah_foto_edit' => $in['jumlah_foto_edit'],
                        'persentase_dp' => $in['persentase_dp'],
                        'deskripsi' => $in['deskripsi'],
                    ]);
                }
            }
        });

        return back()->with('success', 'Perubahan berhasil disimpan.');
    }

    public function deletePortofolio(Request $request): RedirectResponse
    {
        $request->validate([
            'path' => ['required', 'string'],
        ]);

        $profil = $this->profilSaatIni();
        $list = $profil->path_portofolio ?? [];

        if (! in_array($request->path, $list, true)) {
            abort(403);
        }

        Storage::disk('public')->delete($request->path);

        $profil->update([
            'path_portofolio' => array_values(array_diff($list, [$request->path])),
        ]);

        return back()->with('success', 'Foto portofolio berhasil dihapus.');
    }
}
