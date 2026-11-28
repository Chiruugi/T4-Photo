# Panduan Instalasi & Menjalankan Website T4 Photo (Lokal)

Dokumen ini berisi panduan lengkap untuk mengunduh, mengonfigurasi, dan menjalankan proyek **T4 Photo** di laptop lain menggunakan lingkungan pengembangan lokal (**Laragon** di Windows atau environment PHP lainnya).

---

## 1. Prasyarat Perangkat Lunak
Pastikan laptop tujuan sudah terinstal perangkat lunak berikut:
* **Laragon** (disarankan) atau XAMPP / Herd
* **PHP >= 8.3** (Proyek dikembangkan dengan PHP 8.5)
* **Composer** (Manajer paket PHP)
* **Node.js & NPM** (Untuk kompilasi aset Tailwind CSS & Vite)
* **MySQL / MariaDB** (Sudah termasuk di dalam Laragon)
* **Git**

---

## 2. Langkah Instalasi Proyek

### Langkah 1: Clone Repository dari GitHub
Buka terminal (Git Bash, Command Prompt, atau PowerShell) di folder web server Anda (misalnya `D:\laragon\www` atau `C:\laragon\www`), lalu jalankan:

```powershell
git clone https://github.com/Chiruugi/T4-Photo.git t4-photo
cd t4-photo
```

*(Opsional)* Jika ingin mengambil kode terbaru dari branch `backend`:
```powershell
git checkout backend
```

### Langkah 2: Instal Dependensi PHP & JavaScript
Jalankan perintah berikut secara berurutan di terminal proyek (`t4-photo`):

```powershell
composer install
```

Setelah selesai, instal paket Node.js dan *build* aset frontend (jalankan satu per satu jika menggunakan PowerShell):
```powershell
npm install
npm run build
```

### Langkah 3: Konfigurasi File `.env`
1. Salin file `.env.example` menjadi `.env`:
   ```powershell
   copy .env.example .env
   ```
   *(Untuk pengguna Mac/Linux, gunakan `cp .env.example .env`)*.

2. Generate *Application Key* Laravel:
   ```powershell
   php artisan key:generate
   ```

3. Buka file `.env` menggunakan teks editor (VS Code), lalu sesuaikan pengaturan **Database** dan **Driver Lokal** seperti berikut:
   ```env
   APP_NAME="T4 Photo"
   APP_URL=http://t4-photo.test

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

### Langkah 4: Buat Database & Jalankan Migrasi + Seeder
1. Buka **Laragon** dan klik tombol **Start All** (pastikan Apache/Nginx dan MySQL berjalan).
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau HeidiSQL, lalu buat database baru bernama **`t4_photo`**.
3. Kembali ke terminal proyek, lalu jalankan migrasi tabel beserta pengisian data awal (*seeder*):
   ```powershell
   php artisan migrate:fresh --seed
   ```
4. Buat tautan penyimpanan lokal (`storage link`) agar foto profil, portofolio, dan bukti pembayaran dapat tampil di browser:
   ```powershell
   php artisan storage:link
   ```

---

## 3. Cara Menjalankan Website

Anda dapat mengakses website melalui salah satu dari dua cara berikut:

* **Cara 1 — Menggunakan Virtual Host Laragon (Direkomendasikan):**
  Klik **Reload** pada aplikasi Laragon (atau *Stop* lalu *Start All*), kemudian buka browser dan akses:
  `http://t4-photo.test`

* **Cara 2 — Menggunakan Server Bawaan Laravel:**
  Jalankan perintah berikut di terminal proyek:
  ```powershell
  php artisan serve
  ```
  Lalu buka browser dan akses `http://127.0.0.1:8000`.

---

## 4. Akun Uji Coba Bawaan (Hasil Seeder)

Setelah menjalankan `php artisan migrate:fresh --seed`, Anda dapat langsung masuk menggunakan akun berikut (semua password: **`password123`**):

| Peran (Role) | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Admin T4 Photo | `admin@t4photo.com` | `password123` |
| **Fotografer 1** | Dimas Pratama | `dimas@t4photo.com` | `password123` |
| **Fotografer 2** | Nadia Maharani | `nadia@t4photo.com` | `password123` |
| **Pelanggan** | Budi Santoso | `budi@gmail.com` | `password123` |

---

## 5. Mengatasi Masalah Umum (Troubleshooting)
* **Gambar/Foto Tidak Muncul (Broken Image):** Pastikan perintah `php artisan storage:link` sudah dijalankan dan folder `public/storage` sudah terbentuk.
* **Error `The token '&&' is not a valid statement separator`:** Terjadi pada PowerShell versi lama. Jalankan perintah terminal satu per satu (jangan digabung dengan `&&`).
* **Error `SQLSTATE[HY000] [1049] Unknown database 't4_photo'`:** Pastikan Anda sudah membuat database kosong bernama `t4_photo` di phpMyAdmin sebelum menjalankan `php artisan migrate:fresh --seed`.
* **Perubahan Rute/Tampilan Tidak Terbaca Setelah `git pull`:** Jalankan `php artisan optimize:clear` di terminal.