<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilFotografer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('profilFotografer');

        if ($request->filled('cari')) {
            $search = $request->cari;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, ['pelanggan', 'fotografer', 'admin'])) {
            $query->where('role', $request->role);
        }

        $users = $query->orderByRaw("FIELD(role, 'admin', 'fotografer', 'pelanggan')")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Cegah form edit terbuka jika target adalah akun admin
        $editUser = null;
        if ($request->filled('edit')) {
            $candidate = User::with('profilFotografer')->find($request->edit);
            if ($candidate && $candidate->role !== 'admin') {
                $editUser = $candidate;
            }
        }

        return view('admin.users.index', compact('users', 'editUser'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'no_whatsapp'     => ['required', 'string', 'max:20'],
            'lokasi_domisili' => ['required', 'string', 'max:255'],
            'jenis_layanan'   => ['required', 'string', 'max:255'],
            'password'        => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nama.required'            => 'Nama wajib diisi.',
            'email.required'           => 'Email wajib diisi.',
            'email.email'              => 'Format email tidak valid.',
            'email.unique'             => 'Email sudah terdaftar.',
            'no_whatsapp.required'     => 'Nomor WhatsApp wajib diisi.',
            'lokasi_domisili.required' => 'Lokasi domisili wajib diisi.',
            'jenis_layanan.required'   => 'Jenis layanan / spesialisasi wajib diisi.',
            'password.required'        => 'Kata sandi awal wajib diisi.',
            'password.min'             => 'Kata sandi minimal 8 karakter.',
            'password.confirmed'       => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'nama'        => $validated['nama'],
                'email'       => $validated['email'],
                'no_whatsapp' => $validated['no_whatsapp'],
                'role'        => 'fotografer',
                'password'    => Hash::make($validated['password']),
                'is_active'   => true,
            ]);

            ProfilFotografer::create([
                'user_id'         => $user->id,
                'lokasi_domisili' => $validated['lokasi_domisili'],
                'jenis_layanan'   => $validated['jenis_layanan'],
                'gaya_foto'       => $validated['jenis_layanan'],
                'portofolio'      => [],
            ]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun fotografer baru berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun admin tidak dapat diedit melalui halaman ini.');
        }

        $rules = [
            'nama'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_whatsapp' => ['required', 'string', 'max:20'],
            'password'    => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($user->role === 'fotografer') {
                $user->profilFotografer()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'lokasi_domisili' => $validated['lokasi_domisili'],
                        'jenis_layanan'   => $validated['jenis_layanan'],
                        'gaya_foto'       => $validated['jenis_layanan'],
                    ]
                );
            }

        $validated = $request->validate($rules, [
            'nama.required'            => 'Nama wajib diisi.',
            'email.required'           => 'Email wajib diisi.',
            'email.unique'             => 'Email sudah digunakan akun lain.',
            'no_whatsapp.required'     => 'Nomor WhatsApp wajib diisi.',
            'lokasi_domisili.required' => 'Lokasi domisili wajib diisi.',
            'jenis_layanan.required'   => 'Jenis layanan wajib diisi.',
            'password.min'             => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'       => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        DB::transaction(function () use ($validated, $user) {
            $dataUser = [
                'nama'        => $validated['nama'],
                'email'       => $validated['email'],
                'no_whatsapp' => $validated['no_whatsapp'],
            ];

            if (! empty($validated['password'])) {
                $dataUser['password'] = Hash::make($validated['password']);
            }

            $user->update($dataUser);

            if ($user->role === 'fotografer') {
                $user->profilFotografer()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'lokasi_domisili' => $validated['lokasi_domisili'],
                        'gaya_foto'       => $validated['jenis_layanan'],
                    ]
                );
            }
        });

        $pesan = ! empty($validated['password'])
            ? "Data dan kata sandi baru untuk akun {$user->nama} berhasil diperbarui."
            : "Data akun {$user->nama} berhasil diperbarui.";

        return redirect()
            ->route('admin.users.index')
            ->with('success', $pesan);
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id() || $user->role === 'admin') {
            return back()->with('error', 'Akun admin tidak dapat dinonaktifkan.');
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun {$user->nama} berhasil {$statusText}.");
    }
}