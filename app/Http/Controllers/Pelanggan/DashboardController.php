<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('pelanggan.dashboard', ['user' => auth()->user()]);
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'nama'        => ['required', 'string', 'max:255'],
            'no_whatsapp' => ['required', 'string', 'max:20'],
            'email'       => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'nama.required'        => 'Nama lengkap wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'email.required'       => 'Alamat email wajib diisi.',
            'email.unique'         => 'Alamat email ini sudah digunakan akun lain.',
        ]);

        $user->update($validated);

        return back()->with('success', 'Informasi profil berhasil diperbarui.');
    }

    public function pesanan()
    {
        $pemesanan = Pemesanan::with(['fotografer', 'paketLayanan'])
            ->where('pelanggan_id', auth()->id())
            ->latest()
            ->get();

        return view('pelanggan.pesanan', compact('pemesanan'));
    }
}
