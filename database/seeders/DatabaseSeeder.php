<?php

namespace Database\Seeders;

use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\ProfilFotografer;
use App\Models\TransaksiPembayaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama
        User::create([
            'nama' => 'Admin T4 Photo',
            'email' => 'admin@t4photo.com',
            'password' => Hash::make('password123'),
            'no_whatsapp' => '6281200000001',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Akun Fotografer 1 + Profil + Paket Layanan
        $userFotografer1 = User::create([
            'nama' => 'Dimas Pratama',
            'email' => 'dimas@t4photo.com',
            'password' => Hash::make('password123'),
            'no_whatsapp' => '6281211112222',
            'role' => 'fotografer',
            'is_active' => true,
        ]);

        $profil1 = ProfilFotografer::create([
            'user_id' => $userFotografer1->id,
            'deskripsi_bio' => 'Fotografer profesional spesialisasi wisuda, prewedding, dan potret outdoor dengan gaya natural dan cinematic.',
            'lokasi_domisili' => 'Depok & Jakarta Selatan',
            'gaya_foto' => 'Wisuda & Prewedding',
            'path_foto_profil' => null,
            'portofolio' => [],
        ]);

        $paket1 = PaketLayanan::create([
            'fotografer_id' => $profil1->id,
            'nama_paket' => 'Paket Wisuda Personal',
            'harga' => 450000,
            'durasi_jam' => 2,
            'jumlah_foto_edit' => 25,
            'deskripsi' => 'Sesi foto outdoor area kampus, 25 foto edit tone natural, seluruh file mentah (raw/jpg) dikirim via Google Drive.',
            'status_paket' => 'aktif',
        ]);

        PaketLayanan::create([
            'fotografer_id' => $profil1->id,
            'nama_paket' => 'Paket Prewedding Casual',
            'harga' => 1200000,
            'durasi_jam' => 4,
            'jumlah_foto_edit' => 60,
            'deskripsi' => 'Maksimal 2 lokasi di area Jabodetabek, 2 konsep kostum, 60 foto retouch high-res, semua file via Google Drive.',
            'status_paket' => 'aktif',
        ]);

        // 3. Akun Fotografer 2 + Profil + Paket Layanan
        $userFotografer2 = User::create([
            'nama' => 'Nadia Maharani',
            'email' => 'nadia@t4photo.com',
            'password' => Hash::make('password123'),
            'no_whatsapp' => '6281233334444',
            'role' => 'fotografer',
            'is_active' => true,
        ]);

        $profil2 = ProfilFotografer::create([
            'user_id' => $userFotografer2->id,
            'deskripsi_bio' => 'Berpengalaman menangani dokumentasi acara keluarga, lamaran (engagement), dan foto produk katalog UMKM.',
            'lokasi_domisili' => 'Bekasi & Jakarta Timur',
            'gaya_foto' => 'Acara Keluarga & Lamaran',
            'path_foto_profil' => null,
            'portofolio' => [],
        ]);

        PaketLayanan::create([
            'fotografer_id' => $profil2->id,
            'nama_paket' => 'Paket Dokumentasi Lamaran',
            'harga' => 850000,
            'durasi_jam' => 3,
            'jumlah_foto_edit' => 50,
            'deskripsi' => 'Liputan penuh acara lamaran/engagement, 50 foto pilihan edit, seluruh dokumentasi via Google Drive.',
            'status_paket' => 'aktif',
        ]);

        PaketLayanan::create([
            'fotografer_id' => $profil2->id,
            'nama_paket' => 'Paket Foto Keluarga Mini',
            'harga' => 550000,
            'durasi_jam' => 2,
            'jumlah_foto_edit' => 30,
            'deskripsi' => 'Sesi foto keluarga di taman atau rumah (maksimal 8 orang), 30 foto edit warna hangat.',
            'status_paket' => 'aktif',
        ]);

        // 4. Akun Pelanggan Uji Coba
        $pelanggan = User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'no_whatsapp' => '6285755556666',
            'role' => 'pelanggan',
            'is_active' => true,
        ]);

        // 5. Contoh 1 Pemesanan Aktif (DP Sudah Terverifikasi) untuk Uji Coba Alur
        $pemesanan = Pemesanan::create([
            'pelanggan_id' => $pelanggan->id,
            'fotografer_id' => $userFotografer1->id,
            'paket_id' => $paket1->id,
            'waktu_pelaksanaan' => now()->addDays(5)->setTime(9, 0),
            'lokasi_rencana' => 'Rektorat Universitas Gunadarma Kampus D, Depok',
            'status_booking' => 'aktif',
            'nomor_invoice' => 'INV-2026-00001',
            'total_harga' => 450000,
            'total_dp' => 225000,
            'pelunasan' => 225000,
            'tanggal_pemesanan' => now(),
            'status_invoice' => 'dp',
            'link_hasil' => null,
            'catatan' => 'Foto wisuda bersama kedua orang tua dan teman kampus.',
            'alasan_tolak' => null,
        ]);

        TransaksiPembayaran::create([
            'pemesanan_id' => $pemesanan->id,
            'jenis_pembayaran' => 'dp',
            'total_bayar' => 225000,
            'path_bukti_transfer' => 'payments/dummy-dp.jpg',
            'tanggal_transfer' => now(),
            'status_pembayaran' => 'terverifikasi',
            'catatan_penolakan' => null,
        ]);
    }
}