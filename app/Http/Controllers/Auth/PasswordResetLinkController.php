<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PasswordResetLinkController extends Controller
{
    /**
     * Redirect pengguna yang lupa kata sandi ke WhatsApp Admin T4 Photo.
     */
    public function create(): RedirectResponse
    {
        return redirect()->away($this->buildWhatsappAdminUrl());
    }

    /**
     * Handle request POST jika ada form yang mengarah ke password.email.
     */
    public function store(Request $request): RedirectResponse
    {
        $email = $request->input('email');

        return redirect()->away($this->buildWhatsappAdminUrl($email));
    }

    private function buildWhatsappAdminUrl(?string $email = null): string
    {
        $waAdminRaw = User::where('role', 'admin')
            ->where('is_active', true)
            ->value('no_whatsapp') ?? '6281200000001';

        $waAdmin = preg_replace('/[^0-9]/', '', $waAdminRaw);
        if (str_starts_with($waAdmin, '0')) {
            $waAdmin = '62' . substr($waAdmin, 1);
        }

        $infoEmail = $email ? " (Email: {$email})" : '';
        $pesan = urlencode("Halo Admin T4 Photo, saya lupa kata sandi akun saya{$infoEmail}. Mohon bantuan untuk reset kata sandi.");

        return "https://wa.me/{$waAdmin}?text={$pesan}";
    }
}