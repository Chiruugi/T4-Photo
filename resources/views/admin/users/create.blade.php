<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('admin.users.index') }}" class="hover:text-amber-800">Kelola Pengguna</a>
            <span>/</span>
            <span class="text-gray-800 font-semibold">Tambah Fotografer</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('admin.users.store') }}"
                  class="bg-white border border-[#F5EFE6] rounded-2xl shadow-sm p-6 space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('nama') border-red-400 @enderror">
                        @error('nama')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('email') border-red-400 @enderror">
                        @error('email')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                        <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}" placeholder="08xxxxxxxxxx"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('no_whatsapp') border-red-400 @enderror">
                        @error('no_whatsapp')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Domisili</label>
                        <input type="text" name="lokasi_domisili" value="{{ old('lokasi_domisili') }}" placeholder="Contoh: Bandung"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('lokasi_domisili') border-red-400 @enderror">
                        @error('lokasi_domisili')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Layanan Spesialisasi</label>
                        <input type="text" name="jenis_layanan" value="{{ old('jenis_layanan') }}"
                               placeholder="Contoh: Wisuda, Pernikahan, Acara Keluarga, Komersial"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('jenis_layanan') border-red-400 @enderror">
                        @error('jenis_layanan')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('password') border-red-400 @enderror">
                        @error('password')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                    </div>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="submit"
                            class="bg-amber-800 text-white text-sm font-medium px-6 py-2.5 rounded-lg hover:bg-amber-900 transition-colors">
                        Buat Akun Fotografer
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                       class="px-4 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
