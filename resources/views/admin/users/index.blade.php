<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Kelola Pengguna</h2>
            <a href="{{ route('admin.users.create') }}"
               class="text-sm bg-amber-800 text-white px-4 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                + Tambah Fotografer
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form method="GET" action="{{ route('admin.users.index') }}"
                  class="bg-white border border-[#F5EFE6] rounded-xl p-4 shadow-sm flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Cari Nama / Email</label>
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Ketik nama atau email..."
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>
                <div class="w-44">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Role</label>
                    <select name="role"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="fotografer" {{ request('role') === 'fotografer' ? 'selected' : '' }}>Fotografer</option>
                        <option value="pelanggan" {{ request('role') === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    </select>
                </div>
                <button type="submit"
                        class="bg-amber-800 text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-amber-900 transition-colors">
                    Filter
                </button>
                @if(request()->hasAny(['cari', 'role']))
                    <a href="{{ route('admin.users.index') }}"
                       class="text-sm text-gray-500 px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50">
                        Reset
                    </a>
                @endif
            </form>

            <div class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-[#FAF8F5] border-b border-[#F5EFE6]">
                        <tr>
                            <th class="px-5 py-3 text-left font-medium text-gray-500">Nama</th>
                            <th class="px-5 py-3 text-left font-medium text-gray-500">Email</th>
                            <th class="px-5 py-3 text-left font-medium text-gray-500">No. WhatsApp</th>
                            <th class="px-5 py-3 text-left font-medium text-gray-500">Role</th>
                            <th class="px-5 py-3 text-left font-medium text-gray-500">Status</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F5EFE6]">
                        @forelse($users as $user)
                            <tr class="hover:bg-[#FAF8F5] transition-colors">
                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-800">{{ $user->nama }}</p>
                                    @if($user->role === 'fotografer' && $user->profilFotografer)
                                        <p class="text-xs text-gray-400">
                                            {{ $user->profilFotografer->jenis_layanan }} · {{ $user->profilFotografer->lokasi_domisili }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $user->email }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $user->no_whatsapp ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-[#F5EFE6] text-amber-900">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                                        {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.toggleStatus', $user->id) }}"
                                              onsubmit="return confirm('Ubah status akun ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="text-xs font-medium {{ $user->is_active ? 'text-red-600 hover:underline' : 'text-green-700 hover:underline' }}">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-gray-400">
                                    Tidak ada pengguna ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $users->links() }}</div>

        </div>
    </div>
</x-app-layout>
