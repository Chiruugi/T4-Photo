# T4 Photo — Platform Reservasi Layanan Fotografi

Aplikasi web reservasi layanan fotografi berbasis **Laravel** yang menghubungkan **Pelanggan**, **Fotografer**, dan **Admin** dalam satu alur pemesanan terintegrasi (katalog fotografer, pengajuan jadwal, pembayaran bertahap DP & pelunasan, serta pengiriman tautan hasil foto).

---

## 1. Prasyarat Perangkat Lunak
Pastikan komputer lokal sudah terinstal perangkat lunak berikut:
- **Laragon** (disarankan) atau XAMPP / Herd
- **PHP >= 8.3** (Proyek dikembangkan dengan PHP 8.5)
- **Composer** (Manajer paket PHP)
- **Node.js & NPM** (Untuk kompilasi aset Tailwind CSS & Vite)
- **MySQL / MariaDB** (Sudah termasuk di dalam Laragon)
- **Git**

---

## 2. Langkah Instalasi & Menjalankan di Localhost

### Langkah 1: Ambil Proyek dari GitHub
Buka terminal (PowerShell, Command Prompt, atau Git Bash) di direktori web server Anda (misalnya `D:\laragon\www` atau `C:\laragon\www`), lalu jalankan perintah berikut:

```powershell
git clone [https://github.com/Chiruugi/T4-Photo.git](https://github.com/Chiruugi/T4-Photo.git) t4-photo
cd t4-photo
```

Pindah ke branch pengembangan terbaru (`frontend-backend`):
```powershell
git checkout frontend-backend
```

### Langkah 2: Instal Dependensi PHP & Frontend
Jalankan perintah berikut secara berurutan di dalam folder proyek (`t4-photo`):

```powershell
composer install
```

Setelah selesai, instal dependensi Node.js dan lakukan *build* aset frontend (jalankan satu per satu jika menggunakan PowerShell):
```powershell
npm install
npm run build
```

### Langkah 3: Konfigurasi File `.env`
1. Salin file `.env.example` menjadi `.env`:
   ```powershell
   copy .env.example .env
   ```
   *(Pengguna macOS/Linux dapat menggunakan `cp .env.example .env`)*.

2. Generate *Application Key* Laravel:
   ```powershell
   php artisan key:generate
   ```

3. Buka file `.env` dan sesuaikan konfigurasi **Database** serta **Driver Lokal**:
   ```env
   APP_NAME="T4 Photo"
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=t4_photo
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

### Langkah 4: Buat Database, Jalankan Migrasi & Seeder
1. Buka **Laragon** dan klik **Start All** (pastikan layanan Apache/Nginx dan MySQL aktif).
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau HeidiSQL, lalu buat database kosong bernama **`t4_photo`**.
3. Jalankan perintah migrasi dan pengisian data awal (*seeder*) di terminal proyek:
   ```powershell
   php artisan migrate:fresh --seed
   ```
4. Buat tautan folder penyimpanan publik (`storage link`) agar foto profil, portofolio, dan bukti transfer dapat tampil di browser:
   ```powershell
   php artisan storage:link
   ```

### Langkah 5: Membuka Website di Localhost
Jalankan server lokal Laravel melalui terminal proyek:
```powershell
php artisan serve
```
Buka browser dan akses alamat:
- **`http://127.0.0.1:8000`** atau **`http://localhost:8000`**

*(Alternatif Laragon Virtual Host: klik **Reload** pada Laragon, lalu akses **`http://t4-photo.test`** di browser).*

---

## 3. Struktur Database (5 Tabel Inti)

Sistem menggunakan **5 tabel utama** di database `t4_photo`:
1. **`users`** — Data akun seluruh pengguna (`nama`, `email`, `password`, `no_whatsapp`, `role`: `admin` / `fotografer` / `pelanggan`, `is_active`).
2. **`profil_fotografer`** — Informasi profil fotografer (`user_id`, `deskripsi_bio`, `lokasi_domisili`, `gaya_foto`, `jenis_layanan`, `pengalaman`, `path_foto_profil`, `path_portofolio`).
3. **`paket_layanan`** — Daftar paket jasa milik fotografer (`fotografer_id`, `nama_paket`, `harga`, `persentase_dp`, `durasi_jam`, `jumlah_foto_edit`, `deskripsi`, `status_paket`).
4. **`pemesanan`** — Data transaksi pemesanan & invoice (`pelanggan_id`, `fotografer_id`, `paket_id`, `nomor_invoice`, `tanggal_dilaksanakan`, `lokasi_rencana`, `total_harga`, `total_dp`, `pelunasan`, `status_booking`, `status_invoice`, `link_hasil`, `catatan`, `alasan_tolak`).
5. **`transaksi_pembayaran`** — Riwayat unggah dan verifikasi bukti pembayaran DP maupun pelunasan (`pemesanan_id`, `jenis_pembayaran`, `total_bayar`, `path_bukti_transfer`, `tanggal_transfer`, `status_pembayaran`, `catatan_penolakan`).

---

## 4. Akun Uji Coba Bawaan (Hasil Seeder)

Setelah menjalankan `php artisan migrate:fresh --seed`, gunakan akun berikut untuk menguji setiap peran (password semua akun: **`password123`**):

| Peran (Role) | Nama | Email | Password | Keterangan Profil |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Admin T4 Photo | `admin@t4photo.com` | `password123` | Pengelola & verifikator pembayaran |
| **Fotografer 1** | Dimas Pratama | `dimas@t4photo.com` | `password123` | Jakarta & Bandung · Pengalaman 5 tahun |
| **Fotografer 2** | Nadia Maharani | `nadia@t4photo.com` | `password123` | Yogyakarta & Semarang · Pengalaman 3 tahun |
| **Pelanggan** | Budi Santoso | `budi@gmail.com` | `password123` | Akun pelanggan uji coba |

---

## 5. Mengatasi Masalah Umum (Troubleshooting)
- **Foto/Gambar Tidak Muncul:** Jalankan `php artisan storage:link` dan pastikan folder `public/storage` sudah terbuat.
- **Error `SQLSTATE[HY000] [1049] Unknown database 't4_photo'`:** Buat database kosong bernama `t4_photo` terlebih dahulu di phpMyAdmin sebelum menjalankan `php artisan migrate:fresh --seed`.
- **Error `The token '&&' is not a valid statement separator`:** Terjadi pada PowerShell versi lama; jalankan perintah terminal satu per satu secara terpisah.
- **Tampilan CSS/JS Belum Berubah:** Jalankan `npm run build` dan `php artisan optimize:clear`.