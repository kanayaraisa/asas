[readme.md](https://github.com/user-attachments/files/35541630/readme.md)
# Sistem Informasi Manajemen Laundry Berbasis Web

Aplikasi web manajemen operasional laundry yang dibangun menggunakan **Laravel**, **Laravel Breeze**, **Tailwind CSS**, dan **MySQL** untuk memenuhi proyek **ASAS KK RPL XII**.

---

## Fitur Utama

- **Autentikasi Multi-Role (Admin & Kasir):** Menggunakan sistem autentikasi Laravel Breeze dengan tampilan UI yang telah disesuaikan serta pembedaan hak akses dan tampilan dashboard berdasarkan kolom `role`.
- **Dashboard Operasional:**
  - **Admin:** Menampilkan total pendapatan, jumlah cucian *Proses*, jumlah cucian *Selesai*, jumlah paket layanan, dan transaksi terbaru.
  - **Kasir:** Fokus pada panel antrean cucian harian dan tombol cepat pencatatan order baru.
- **CRUD Data Layanan (`/layanan`):**
  - **Admin** memiliki akses penuh untuk menambah, mengubah, dan menghapus paket layanan (contoh: *Reguler*, *Ekspres*, *Superkilat*) beserta proteksi relasi agar layanan yang masih dipakai transaksi tidak terhapus.
  - **Kasir** hanya dapat melihat daftar layanan dan tarif (*read-only*).
- **Order & Rekap Transaksi (`/transaksi`):**
  - Pencatatan transaksi baru dengan pilihan layanan yang berelasi langsung ke tabel `layanans`.
  - Perhitungan total biaya otomatis (`berat_kg × harga_per_kg`).
  - Pembaruan status pengerjaan dari **Proses** menjadi **Selesai** dengan satu klik.
  - Fitur pencarian pelanggan (nama/no. HP), filter status pengerjaan, dan ringkasan total omzet.

---

## Skema Database & Relasi

Aplikasi ini menggunakan 3 tabel utama:

1. **`users`** — Menyimpan data akun login dan kolom `role` (`enum: 'admin', 'kasir'`).
2. **`layanans`** — Data master paket cuci (`id`, `nama_layanan`, `harga_per_kg`, `estimasi_waktu`).
3. **`transaksis`** — Data order pelanggan (`id`, `layanan_id`, `nama_pelanggan`, `no_hp`, `berat_kg`, `total_harga`, `status_pengerjaan`).

**Relasi Antartabel (One-to-Many):**
- `Layanan` **`hasMany`** `Transaksi`
- `Transaksi` **`belongsTo`** `Layanan` melalui foreign key `layanan_id` → `layanans.id` (`onUpdate('cascade')`, `onDelete('restrict')`).

---

## Cara Instalasi & Menjalankan di Lokal

Pastikan **PHP (>= 8.2)**, **Composer**, **Node.js**, dan **MySQL** (Laragon/XAMPP) sudah terpasang.

1. **Clone repository & masuk ke folder proyek:**
   ```bash
   git clone <url-repository-kamu>
   cd laundry-app
   ```

2. **Install dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan database di `.env` (buat database `db_laundry` terlebih dahulu di phpMyAdmin/HeidiSQL):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_laundry
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan migration dan seeder:**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan server pengembangan (buka 2 terminal):**
   - Terminal 1 (compile aset Tailwind):
     ```bash
     npm run dev
     ```
   - Terminal 2 (server Laravel):
     ```bash
     php artisan serve
     ```

6. Buka browser dan akses **`http://127.0.0.1:8000`**.

---

## Akun Demo Pengujian

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@laundry.com` | `password` | Dashboard omzet, CRUD penuh Layanan, Order & Rekap Transaksi |
| **Kasir** | `kasir@laundry.com` | `password` | Dashboard kasir, lihat Layanan (*read-only*), Order & Rekap Transaksi |
