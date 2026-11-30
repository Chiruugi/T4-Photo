# T4 Photo — Platform Reservasi Layanan Fotografi

Aplikasi web reservasi layanan fotografi berbasis **Laravel** yang menghubungkan **Pelanggan**, **Fotografer**, dan **Admin** dalam satu alur pemesanan terintegrasi (katalog fotografer, pengajuan jadwal, pembayaran bertahap DP & pelunasan, pemeriksaan hasil oleh admin, hingga akses tautan hasil foto secara otomatis).

---

## 1. Prasyarat Perangkat Lunak

Pastikan perangkat Anda sudah terinstal perangkat lunak berikut sebelum memulai instalasi:

- **Web Server & Database:** **XAMPP** (dengan PHP versi **8.5**) atau **Laragon** / Herd.
- **PHP >= 8.3** *(Proyek ini dikembangkan dan diuji menggunakan **PHP 8.5** beserta ekstensi standar Laravel: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`)*.
- **Composer** — Manajer paket PHP ([getcomposer.org](https://getcomposer.org)).
- **Node.js & NPM** — Untuk kompilasi aset Tailwind CSS & Vite ([nodejs.org](https://nodejs.org)).
- **MySQL / MariaDB** — Sudah termasuk di dalam paket XAMPP maupun Laragon.
- **Git** — Untuk mengunduh (*clone*) repositori proyek ([git-scm.com](https://git-scm.com)).

> **Catatan Khusus Pengguna XAMPP:**
> Jika versi XAMPP bawaan Anda masih menggunakan PHP versi lama (misalnya PHP 8.0 / 8.1 / 8.2), silakan unduh versi **XAMPP terbaru dengan PHP 8.5** di [apachefriends.org](https://www.apachefriends.org) atau perbarui folder `php` di direktori instalasi XAMPP Anda. Pastikan juga path PHP XAMPP (misalnya `C:\xampp\php`) sudah terdaftar di **Environment Variables (`PATH`)** Windows agar perintah `php` dan `composer` dapat dikenali di terminal.

---

## 2. Langkah Instalasi & Menjalankan di Localhost

### Langkah 1: Clone Proyek dari GitHub
Buka terminal (**PowerShell**, **Command Prompt**, atau **Git Bash**) di direktori proyek Anda (misalnya `C:\xampp\htdocs` untuk XAMPP atau `D:\laragon\www` untuk Laragon), lalu jalankan perintah berikut:

```powershell
git clone https://github.com/Chiruugi/T4-Photo.git t4-photo
cd t4-photo
```

Pastikan Anda berada di branch utama (`main`):
```powershell
git checkout main
```

### Langkah 2: Siapkan Folder Penyimpanan (`storage` & `bootstrap/cache`)
Karena aturan `.gitignore` pada Laravel mengabaikan isi folder `storage` dan file *cache*, sebagian sub-folder di dalamnya tidak ikut terunduh saat proses `git clone`. Buat folder-folder wajib berikut agar Laravel tidak mengalami error *permission* atau *directory not found* saat mengunggah foto maupun menyimpan *session*:

**Jika menggunakan PowerShell (Windows):**
```powershell
New-Item -ItemType Directory -Force -Path `
  "storage\app\public\profil", `
  "storage\app\public\portofolio", `
  "storage\app\public\bukti_transfer", `
  "storage\framework\cache\data", `
  "storage\framework\sessions", `
  "storage\framework\views", `
  "storage\logs", `
  "bootstrap\cache"
```

**Jika menggunakan Git Bash / macOS / Linux:**
```bash
mkdir -p storage/app/public/{profil,portofolio,bukti_transfer} \
         storage/framework/{cache/data,sessions,views} \
         storage/logs \
         bootstrap/cache
```

*(Untuk pengguna **Linux / macOS**, berikan juga hak akses tulis pada kedua folder tersebut: `chmod -R 775 storage bootstrap/cache`)*.

### Langkah 3: Instal Dependensi PHP & Frontend
Jalankan perintah berikut secara berurutan di dalam folder proyek (`t4-photo`):

```powershell
composer install
```

Setelah selesai, instal paket Node.js dan lakukan kompilasi (*build*) aset CSS/JS:
```powershell
npm install
npm run build
```

### Langkah 4: Konfigurasi File `.env`
1. Salin file `.env.example` menjadi `.env`:
   - **Windows (PowerShell / CMD):**
     ```powershell
     copy .env.example .env
     ```
   - **Git Bash / macOS / Linux:**
     ```bash
     cp .env.example .env
     ```

2. *Generate* kunci enkripsi aplikasi (*Application Key*):
   ```powershell
   php artisan key:generate
   ```

3. Buka file `.env` dan sesuaikan pengaturan **Database** serta **Driver Lokal**:
   ```env
   APP_NAME="T4 Photo"
   APP_ENV=local
   APP_DEBUG=true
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
   *(Catatan: Pada XAMPP maupun Laragon standar, `DB_USERNAME` adalah `root` dan `DB_PASSWORD` dikosongkan. Jika MySQL Anda menggunakan password, isikan pada `DB_PASSWORD`)*.

### Langkah 5: Buat Database, Jalankan Migrasi & Seeder
1. Jalankan layanan **Apache** dan **MySQL**:
   - **XAMPP:** Buka **XAMPP Control Panel**, lalu klik **Start** pada baris **Apache** dan **MySQL**.
   - **Laragon:** Buka **Laragon**, lalu klik **Start All**.
2. Buka **phpMyAdmin** melalui browser di alamat **`http://localhost/phpmyadmin`**, klik **New / Baru**, lalu buat database kosong bernama **`t4_photo`** (collation `utf8mb4_unicode_ci`).
3. Kembali ke terminal proyek, jalankan perintah migrasi tabel beserta pengisian data awal (*seeder*):
   ```powershell
   php artisan migrate:fresh --seed
   ```
4. Buat tautan penyimpanan publik (`storage link`) agar seluruh file unggahan (foto profil, portofolio, dan bukti pembayaran) dapat diakses oleh browser:
   ```powershell
   php artisan storage:link
   ```

### Langkah 6: Menjalankan Aplikasi di Localhost
Jalankan server pengembangan Laravel di terminal proyek:
```powershell
php artisan serve
```
Buka browser dan kunjungi alamat:
- **`http://127.0.0.1:8000`** atau **`http://localhost:8000`**

*(Alternatif khusus Laragon: klik tombol **Reload** pada aplikasi Laragon, lalu Anda juga dapat mengakses **`http://t4-photo.test`** langsung tanpa menjalankan `php artisan serve`)*.

---

## 3. Struktur Database (5 Tabel Inti)

Sistem menggunakan **5 tabel utama** di dalam database `t4_photo`:

1. **`users`** — Menyimpan data akun seluruh pengguna (`nama`, `email`, `password`, `no_whatsapp`, `role`: `admin` / `fotografer` / `pelanggan`, `is_active`).
2. **`profil_fotografer`** — Informasi detail profil fotografer (`user_id`, `deskripsi_bio`, `lokasi_domisili`, `gaya_foto`, `jenis_layanan`, `pengalaman`, `path_foto_profil`, `path_portofolio`).
3. **`paket_layanan`** — Daftar paket jasa pemotretan milik fotografer (`fotografer_id`, `nama_paket`, `harga`, `persentase_dp`, `durasi_jam`, `jumlah_foto_edit`, `deskripsi`, `status_paket`).
4. **`pemesanan`** — Data transaksi pemesanan, jadwal, dan invoice (`pelanggan_id`, `fotografer_id`, `paket_id`, `nomor_invoice`, `tanggal_pelaksanaan`, `lokasi_rencana`, `total_harga`, `total_dp`, `pelunasan`, `status_booking`, `status_invoice`, `link_hasil`, `catatan_revisi_hasil`, `catatan`, `alasan_tolak`).
5. **`transaksi_pembayaran`** — Riwayat unggah dan verifikasi bukti pembayaran DP maupun pelunasan (`pemesanan_id`, `jenis_pembayaran`, `total_bayar`, `path_bukti_transfer`, `tanggal_transfer`, `status_pembayaran`, `catatan_penolakan`).

---

## 4. Akun Uji Coba Bawaan (Hasil Seeder)

Setelah menjalankan `php artisan migrate:fresh --seed`, gunakan akun berikut untuk menguji masing-masing peran (kata sandi semua akun: **`password123`**):

| Peran (Role) | Nama | Email | Password | Keterangan Profil |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Admin T4 Photo | `admin@t4photo.com` | `password123` | Pengelola sistem & verifikator pembayaran |
| **Fotografer 1** | Dimas Pratama | `dimas@t4photo.com` | `password123` | Jakarta & Bandung · Pengalaman 5 tahun |
| **Fotografer 2** | Nadia Maharani | `nadia@t4photo.com` | `password123` | Yogyakarta & Semarang · Pengalaman 3 tahun |
| **Pelanggan** | Budi Santoso | `budi@gmail.com` | `password123` | Akun pelanggan uji coba |

---

## 5. Mengatasi Masalah Umum (Troubleshooting)

- **Error `Please provide a valid cache path` atau `Failed to open stream: No such file or directory` pada `storage/`:**
  Pastikan Anda sudah menjalankan perintah pembuatan sub-folder `storage` dan `bootstrap/cache` pada **Langkah 2**, lalu jalankan `php artisan optimize:clear`.
- **Foto Profil, Portofolio, atau Bukti Transfer Tidak Muncul:**
  Jalankan ulang `php artisan storage:link` di terminal proyek dan pastikan folder `public/storage` sudah terbuat. Jika sebelumnya folder `public/storage` sudah ada namun rusak, hapus folder `public/storage` terlebih dahulu lalu jalankan kembali `php artisan storage:link`.
- **Error `SQLSTATE[HY000] [1049] Unknown database 't4_photo'`:**
  Pastikan layanan MySQL di XAMPP/Laragon sudah aktif dan database kosong bernama **`t4_photo`** sudah dibuat di phpMyAdmin sebelum menjalankan `php artisan migrate:fresh --seed`.
- **Perintah `php` atau `composer` Tidak Dikenali di Terminal XAMPP:**
  Tambahkan path folder PHP XAMPP (contoh: `C:\xampp\php`) ke dalam **System Environment Variables (`Path`)** di Windows, lalu tutup dan buka kembali terminal Anda.
- **Error `The token '&&' is not a valid statement separator`:**
  Terjadi pada PowerShell versi lama; jalankan setiap baris perintah terminal secara terpisah satu per satu.
- **Tampilan CSS/JS Tidak Berubah Setelah Menarik Pembaruan (`git pull`):**
  Jalankan `npm run build` dan `php artisan optimize:clear` untuk memperbarui aset frontend dan cache tampilan Blade.