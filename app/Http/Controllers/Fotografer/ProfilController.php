<?php

namespace App\Http\Controllers\Fotografer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function edit()
    {
        $profil = auth()->user()->profilFotografer;

        return view('fotografer.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $user  = auth()->user();
        $profil = $user->profilFotografer;

        $request->validate([
            'nama'            => ['required', 'string', 'max:255'],
            'no_whatsapp'     => ['required', 'string', 'max:20'],
            'deskripsi_bio'   => ['nullable', 'string', 'max:2000'],
            'lokasi_domisili' => ['nullable', 'string', 'max:255'],
            'gaya_foto'       => ['nullable', 'string', 'max:255'],
            'jenis_layanan'   => ['required', 'string', 'max:100'],
            'foto_profil'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'nama.required'          => 'Nama wajib diisi.',
            'no_whatsapp.required'   => 'Nomor WhatsApp wajib diisi.',
            'jenis_layanan.required' => 'Jenis layanan wajib dipilih.',
            'foto_profil.image'      => 'File harus berupa gambar.',
            'foto_profil.mimes'      => 'Format foto harus JPG, PNG, atau WebP.',
            'foto_profil.max'        => 'Ukuran foto maksimal 3MB.',
        ]);

        $user->update([
            'nama'         => $request->nama,
            'no_whatsapp'  => $request->no_whatsapp,
        ]);

        $data = [
            'deskripsi_bio'   => $request->deskripsi_bio,
            'lokasi_domisili' => $request->lokasi_domisili,
            'gaya_foto'       => $request->gaya_foto,
            'jenis_layanan'   => $request->jenis_layanan,
        ];

        if ($request->hasFile('foto_profil')) {
            if ($profil->path_foto_profil) {
                Storage::disk('public')->delete($profil->path_foto_profil);
            }
            $data['path_foto_profil'] = $request->file('foto_profil')->store('profiles', 'public');
        }

        $profil->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function uploadPortofolio(Request $request)
    {
        $request->validate([
            'foto_portofolio'   => ['required', 'array'],
            'foto_portofolio.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'foto_portofolio.required'   => 'Pilih minimal satu foto.',
            'foto_portofolio.*.image'    => 'Setiap file harus berupa gambar.',
            'foto_portofolio.*.mimes'    => 'Format foto harus JPG, PNG, atau WebP.',
            'foto_portofolio.*.max'      => 'Ukuran setiap foto maksimal 5MB.',
        ]);

        $profil    = auth()->user()->profilFotografer;
        $existing  = $profil->path_portofolio ?? [];

        foreach ($request->file('foto_portofolio') as $file) {
            $existing[] = $file->store('portfolios/' . $profil->id, 'public');
        }

        $profil->update(['path_portofolio' => $existing]);

        return back()->with('success', 'Foto portofolio berhasil diunggah.');
    }

    public function deletePortofolio(Request $request)
    {
        $request->validate([
            'path' => ['required', 'string'],
        ]);

        $profil = auth()->user()->profilFotografer;
        $list   = $profil->path_portofolio ?? [];

        if (!in_array($request->path, $list, true)) {
            abort(403);
        }

        if (Storage::disk('public')->exists($request->path)) {
            Storage::disk('public')->delete($request->path);
        }

        $profil->update([
            'path_portofolio' => array_values(array_diff($list, [$request->path])),
        ]);

        return back()->with('success', 'Foto portofolio berhasil dihapus.');
    }
}
