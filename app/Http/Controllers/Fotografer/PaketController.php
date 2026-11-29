<?php

namespace App\Http\Controllers\Fotografer;

use App\Http\Controllers\Controller;
use App\Models\PaketLayanan;
use Illuminate\Http\RedirectResponse;

class PaketController extends Controller
{
    private function getProfilId(): int
    {
        return auth()->user()->profilFotografer->id;
    }

    public function toggleStatus($id): RedirectResponse
    {
        $paket = PaketLayanan::where('fotografer_id', $this->getProfilId())->findOrFail($id);

        $paket->update([
            'status_paket' => $paket->status_paket === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        return redirect()->route('fotografer.profil.edit')
            ->with('success', $paket->status_paket === 'aktif' ? 'Paket diaktifkan.' : 'Paket dinonaktifkan.');
    }
}