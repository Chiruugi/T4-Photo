<?php

namespace Database\Seeders;

use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\ProfilFotografer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'nama'        => 'Admin T4 Photo',
            'email'       => 'admin@t4photo.com',
            'password'    => Hash::make('password123'),
            'no_whatsapp' => '081200000001',
            'role'        => 'admin',
            'is_active'   => true,
        ]);

        // 2. Akun & Profil Fotografer 1
        $userFotografer1 = User::create([
            'nama'        => 'Dimas Pratama',
            'email'       => 'dimas@t4photo.com',
            'password'    => Hash::make('password123'),
            'no_whatsapp' => '081200000002',
            'role'        => 'fotografer',
            'is_active'   => true,
        ]);

        $profil1 = ProfilFotografer::create([
            'user_id'          => $userFotografer1->id,
            'deskripsi_bio'    => 'Fotografer spesialis pernikahan, wisuda, dan sesi pasangan dengan pendekatan natural serta dokumenter.',
            'lokasi_domisili'  => 'Jakarta & Bandung',
            'gaya_foto'        => 'Natural & Candid',
            'jenis_layanan'    => 'Pernikahan, Wisuda, Keluarga',
            'pengalaman'       => '5 tahun',
            'path_foto_profil' => null,
            'path_portofolio'  => [],
        ]);

        $paketDimasStandard = PaketLayanan::create([
            'fotografer_id'    => $profil1->id,
            'nama_paket'       => 'Standard',
            'harga'            => 900000,
            'persentase_dp'    => 50,
            'durasi_jam'       => 2,
            'jumlah_foto_edit' => 30,
            'deskripsi'        => 'Solusi praktis untuk dokumentasi momen wisuda atau sesi personal dengan hasil edit natural.',
            'status_paket'     => 'aktif',
        ]);

        PaketLayanan::create([
            'fotografer_id'    => $profil1->id,
            'nama_paket'       => 'Premium',
            'harga'            => 1700000,
            'persentase_dp'    => 50,
            'durasi_jam'       => 6,
            'jumlah_foto_edit' => 120,
            'deskripsi'        => 'Dokumentasi menyeluruh untuk acara pernikahan intim maupun sesi keluarga lengkap.',
            'status_paket'     => 'aktif',
        ]);

        // 3. Akun & Profil Fotografer 2
        $userFotografer2 = User::create([
            'nama'        => 'Nadia Maharani',
            'email'       => 'nadia@t4photo.com',
            'password'    => Hash::make('password123'),
            'no_whatsapp' => '081200000003',
            'role'        => 'fotografer',
            'is_active'   => true,
        ]);

        $profil2 = ProfilFotografer::create([
            'user_id'          => $userFotografer2->id,
            'deskripsi_bio'    => 'Berfokus pada potret editorial, wisuda luar ruang, dan kebutuhan konten komersial merek lokal.',
            'lokasi_domisili'  => 'Yogyakarta & Semarang',
            'gaya_foto'        => 'Editorial & Warm Tone',
            'jenis_layanan'    => 'Wisuda, Komersial, Keluarga',
            'pengalaman'       => '3 tahun',
            'path_foto_profil' => null,
            'path_portofolio'  => [],
        ]);

        PaketLayanan::create([
            'fotografer_id'    => $profil2->id,
            'nama_paket'       => 'Standard',
            'harga'            => 850000,
            'persentase_dp'    => 50,
            'durasi_jam'       => 2,
            'jumlah_foto_edit' => 35,
            'deskripsi'        => 'Sesi pemotretan luar ruang 2 jam dengan arahan pose dan warna hangat khas editorial.',
            'status_paket'     => 'aktif',
        ]);

        PaketLayanan::create([
            'fotografer_id'    => $profil2->id,
            'nama_paket'       => 'Premium',
            'harga'            => 1600000,
            'persentase_dp'    => 50,
            'durasi_jam'       => 5,
            'jumlah_foto_edit' => 100,
            'deskripsi'        => 'Paket lengkap untuk dokumentasi acara keluarga atau katalog produk komersial.',
            'status_paket'     => 'aktif',
        ]);

        // 4. Akun Pelanggan
        $pelanggan = User::create([
            'nama'        => 'Budi Santoso',
            'email'       => 'budi@gmail.com',
            'password'    => Hash::make('password123'),
            'no_whatsapp' => '081200000004',
            'role'        => 'pelanggan',
            'is_active'   => true,
        ]);

        // 5. Contoh Pemesanan Aktif untuk Pengujian Alur DP & Pelunasan
        Pemesanan::create([
            'pelanggan_id'         => $pelanggan->id,
            'fotografer_id'        => $userFotografer1->id,
            'paket_id'             => $paketDimasStandard->id,
            'nomor_invoice'        => 'INV-' . now()->format('Ymd') . '-0001',
            'tanggal_dilaksanakan' => now()->addDays(7)->setTime(9, 0),
            'lokasi_rencana'       => 'Taman Menteng, Jakarta Pusat',
            'total_harga'          => 900000,
            'total_dp'             => 450000,
            'pelunasan'            => 450000,
            'tanggal_pemesanan'    => now(),
            'status_booking'       => 'aktif',
            'status_invoice'       => 'belum_bayar',
            'catatan'              => 'Sesi foto wisuda bersama keluarga inti.',
        ]);
    }
}