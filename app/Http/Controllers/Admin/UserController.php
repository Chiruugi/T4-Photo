<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilFotografer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('profilFotografer');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('email', 'like', "%{$cari}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_whatsapp'     => ['required', 'string', 'max:20'],
            'password'        => ['required', 'string', 'min:8', 'confirmed'],
            'lokasi_domisili' => ['required', 'string', 'max:255'],
            'jenis_layanan'   => ['required', 'string', 'max:100'],
        ], [
            'nama.required'            => 'Nama wajib diisi.',
            'email.required'           => 'Email wajib diisi.',
            'email.email'              => 'Format email tidak valid.',
            'email.unique'             => 'Email sudah terdaftar.',
            'no_whatsapp.required'     => 'Nomor WhatsApp wajib diisi.',
            'password.required'        => 'Password wajib diisi.',
            'password.min'             => 'Password minimal 8 karakter.',
            'password.confirmed'       => 'Konfirmasi password tidak cocok.',
            'lokasi_domisili.required' => 'Lokasi domisili wajib diisi.',
            'jenis_layanan.required'   => 'Jenis layanan wajib diisi.',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'nama'        => $request->nama,
                'email'       => $request->email,
                'no_whatsapp' => $request->no_whatsapp,
                'password'    => Hash::make($request->password),
                'role'        => 'fotografer',
                'is_active'   => true,
            ]);

            ProfilFotografer::create([
                'user_id'         => $user->id,
                'lokasi_domisili' => $request->lokasi_domisili,
                'jenis_layanan'   => $request->jenis_layanan,
            ]);
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun fotografer berhasil dibuat.');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $statusLabel = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->nama} berhasil {$statusLabel}.");
    }
}
