# KAPAU 99 — Nasi Padang Premium

Website resmi restoran **KAPAU 99** (masakan Minang & Nasi Kapau khas Bukittinggi) yang dibangun dengan arsitektur Laravel modern, Livewire 3, Tailwind CSS, Vite, Three.js, dan GSAP ScrollTrigger.

---

## Ringkasan Fitur

- **Beranda Tema Terang & Mewah**:
  - Hero foto *full-width* meja makan mewah dengan overlay gradasi tipis, tipografi serif Cormorant Garamond, dua CTA utama, serta animasi masuk halus (*fade + gentle zoom*).
  - Cerita Brand dua kolom asimetris, Menu Andalan dalam grid foto asimetris (satu sorotan besar & kartu bervariasi), Galeri Suasana carousel foto horizontal, Testimoni editorial pada satu section highlight gelap hangat, serta informasi lokasi & peta.
- **Section Khusus "Dari Dapur Kami" (Satu-Satunya Elemen 3D)**:
  - Dua animasi proses 3D *stylized* bernuansa terang & hangat yang digerakkan scroll (*GSAP ScrollTrigger*, *lazy-loaded* saat masuk viewport): **Memasak Rendang (5 tahapan)** dan **Meracik Teh Talua / Es Jeruk (4 tahapan)**, lengkap dengan fallback rangkaian foto asli untuk perangkat lemah atau *reduced motion*.
- **Daftar Menu (`/menu`) & Keranjang Livewire 3**:
  - Latar putih gading `#FAF7F2`, tab kategori teks bergaris emas champagne, foto asli WebP terkompresi di setiap kartu, pencarian realtime, filter **Andalan** dan **Pedas**, serta keranjang slide-over tanpa reload.
- **Pemesanan (`/pesan`) dengan Aturan Pengantaran Pesanan Besar**:
  - Pilihan default **Ambil di Tempat** dan **Makan di Tempat**.
  - Opsi **Antar** tidak aktif untuk pesanan biasa; otomatis terbuka hanya apabila pesanan memenuhi syarat minimum (default: **minimal 20 porsi** ATAU **total Rp1.000.000**, dapat diubah kapan saja lewat Panel Admin).
  - Menyimpan pesanan ke basis data, menampilkan nomor pesanan (`K99-YYYYMMDD-XXXX`), ringkasan, dan tombol opsional **Konfirmasi via WhatsApp** (`wa.me`).
- **Reservasi Meja (`/reservasi`) dengan Denah 2D Tampak Atas Terang**:
  - Pilihan tanggal, jumlah tamu, dan slot waktu per **1,5 jam** sesuai jam operasional.
  - Denah meja 2D tampak atas yang bersih, terang, dan dinamis mengikuti tabel database `tables` (posisi spasial di desktop & grid rapi anti-overlap di mobile).
  - Pencegahan *double booking* atomik di server: meja yang terisi tampil abu-abu dan terkunci. Jika semua meja penuh pada slot tertentu, sistem otomatis menampilkan rekomendasi slot terdekat yang tersedia.
- **Panel Admin (`/admin`)**:
  - Dilindungi autentikasi admin dengan estetika senada identitas brand.
  - Ikhtisar harian (pesanan hari ini, pendapatan, reservasi hari ini), CRUD Menu (+ upload foto dengan kompresi WebP otomatis), kelola status Pesanan (`Baru`, `Diproses`, `Siap`, `Selesai`, `Batal`), kelola Reservasi & Meja (tambah/ubah kapasitas/posisi koordinat 3D/nonaktifkan/hapus), serta Pengaturan restoran.

---

## Prasyarat Sistem

- **PHP 8.3+** (Laravel 13) dengan ekstensi `pdo_sqlite`, `sqlite3`, `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, `openssl`, `zip`, `curl`
- **Composer 2.x**
- **Node.js 20+** & **npm**

> **Catatan Windows (Laragon / XAMPP):** Pastikan `php` dan `composer` tersedia di `PATH`, atau gunakan **Laragon Terminal** yang sudah otomatis menyertakan PHP 8.3 & Composer.

---

## Langkah Menjalankan Proyek dari Nol (Lokal)

Buka terminal di folder `D:\belajar\kapau99` lalu jalankan perintah berikut secara berurutan:

### 1. Instal Dependensi PHP & JavaScript
```bash
composer install
npm install
```

### 2. Siapkan File Environment & Kunci Aplikasi
*(Lewati jika file `.env` sudah ada di folder proyek.)*
```bash
copy .env.example .env
php artisan key:generate
```

### 3. Siapkan Database SQLite, Migrasi, Seeder & Storage Link
Pastikan file `database/database.sqlite` ada (buat file kosong jika belum ada):
```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan storage:link
```

### 4. Jalankan Server Lokal (Dua Terminal)
**Terminal 1 — Server Laravel:**
```bash
php artisan serve
```

**Terminal 2 — Vite Asset Dev Server:**
```bash
npm run dev
```

*(Alternatif untuk produksi lokal tanpa `npm run dev`: jalankan `npm run build` sekali, lalu cukup jalankan `php artisan serve`.)*

### 5. Buka di Browser
- **Website Utama**: `http://127.0.0.1:8000`
- **Daftar Menu**: `http://127.0.0.1:8000/menu`
- **Pemesanan**: `http://127.0.0.1:8000/pesan`
- **Reservasi Meja (3D)**: `http://127.0.0.1:8000/reservasi`
- **Panel Admin**: `http://127.0.0.1:8000/admin`

### Akun Admin Default (dari Seeder)
- **Email**: `admin@kapau99.test`
- **Kata Sandi**: `password`

---

## Beralih dari SQLite ke MySQL / XAMPP / Laragon

Secara bawaan proyek menggunakan SQLite (`database/database.sqlite`) agar dapat langsung dijalankan tanpa konfigurasi server basis data. Untuk berpindah ke MySQL:

1. Buat database baru bernama `kapau99` di phpMyAdmin / MySQL.
2. Buka file `.env`, beri komentar `#` pada `DB_CONNECTION=sqlite`, lalu aktifkan blok MySQL:
   ```env
   # DB_CONNECTION=sqlite

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kapau99
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan ulang migrasi dan seeder:
   ```bash
   php artisan config:clear
   php artisan migrate:fresh --seed
   ```

---

## Deploy Gratis 24 Jam ke Render.com (Tanpa Kartu Kredit)

Proyek ini sudah dilengkapi `Dockerfile`, `docker/entrypoint.sh`, `docker/apache-vhost.conf`, dan `render.yaml` siap deploy ke **Render.com**.

### Langkah 1 — Upload Proyek ke GitHub
1. Buat repository baru di GitHub (misalnya `kapau99`).
2. Dari folder `D:\belajar\kapau99`, jalankan:
   ```bash
   git init
   git add .
   git commit -m "KAPAU 99 ready for Render deploy"
   git branch -M main
   git remote add origin https://github.com/<username-anda>/kapau99.git
   git push -u origin main
   ```

### Langkah 2 — Deploy 1-Klik di Render.com
1. Buka https://dashboard.render.com dan login memakai akun GitHub Anda.
2. Klik **New +** → **Blueprint**, lalu pilih repository `kapau99`.
3. Render otomatis membaca file `render.yaml` (region **Singapore**, plan **Free**, otomatis build Vite + Composer + PHP 8.3 + migrasi & seeder awal).
4. Klik **Apply** dan tunggu build selesai (±3–5 menit). Website langsung online di `https://kapau99.onrender.com` (atau nama service yang Anda pilih).

### Langkah 3 — (Sangat Disarankan) Hubungkan Database Gratis Permanen (Neon.tech)
Secara bawaan `render.yaml` menggunakan SQLite agar bisa langsung online tanpa setup tambahan, namun disk gratis Render ter-reset setiap kali redeploy. Agar data pesanan & reservasi tersimpan permanen gratis selamanya:
1. Daftar gratis di https://neon.tech → buat 1 project PostgreSQL (**Free tier**).
2. Salin **Connection String** PostgreSQL dari Neon (`postgresql://user:pass@ep-xxx.aws.neon.tech/neondb?sslmode=require`).
3. Buka Dashboard Render → service **kapau99** → tab **Environment**, lalu ubah/tambahkan:
   - `DB_CONNECTION` = `pgsql`
   - `DATABASE_URL` = *(tempel connection string dari Neon)*
4. Klik **Save Changes** — Render otomatis me-restart, menjalankan migrasi, dan mengisi seeder awal ke database Neon secara permanen.

### Langkah 4 — Aktifkan Ping 24 Jam Anti-Sleep (Gratis)
Akun gratis Render memiliki kuota **750 jam/bulan** (cukup untuk 1 service online 24 jam penuh), namun akan *sleep* jika 15 menit tidak ada akses. Agar tetap aktif cepat sepanjang hari:
1. Daftar gratis di https://uptimerobot.com (atau https://cron-job.org).
2. Tambahkan monitor HTTP baru ke `https://<nama-app-anda>.onrender.com/up` dengan interval **10 menit**.

---

## Menjalankan Pengujian Otomatis

```bash
php artisan test
```

---

## Struktur Direktori Penting

- `app/Services/` — Logika bisnis terpisah (`SettingsService`, `CartService`, `OrderService`, `ReservationService`, `ImageService`)
- `app/Livewire/` — Komponen interaktif Livewire 3 (`CartDrawer`, `MenuBrowser`, `CheckoutFlow`, `TableReservation`)
- `app/Http/Controllers/Admin/` — Controller tipis Panel Admin
- `app/Http/Requests/Admin/` — Validasi Form Request berbahasa Indonesia
- `resources/js/three/kitchen-process-3d.js` — Modul 3D proses memasak Rendang & meracik minuman (*lazy-loaded*, hanya untuk section "Dari Dapur Kami")
- `resources/js/animations.js` — Animasi editorial GSAP + ScrollTrigger
- `public/images/` — Seluruh fotografi kuliner, galeri suasana, dan hero dalam format WebP terkompresi
