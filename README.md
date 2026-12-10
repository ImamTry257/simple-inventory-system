# Simple Inventory System

Aplikasi inventaris sederhana yang dibangun untuk memenuhi kebutuhan tes pemrograman dengan fitur manajemen produk, kategori, dan pelacakan transaksi stok.

## Stack Teknologi
- **Framework:** Laravel 13
- **UI/UX:** Laravel Breeze (Blade + Tailwind CSS)
- **Database:** MySQL / MariaDB

## Dokumentasi Proyek
Untuk penjelasan mendalam mengenai sistem, silakan merujuk pada dokumentasi berikut:
- [Resume Aplikasi](docs/aplikasi_resume.md) — Gambaran umum dan masa depan sistem.
- [Detail Menu](docs/detail_menu.md) — Penjelasan teknis dan logika bisnis per menu.
- [Flow Transaksi](docs/flow_reference.md) — Panduan alur bisnis operasional.
- [Langkah Kerja](docs/langkah_kerja.md) — Catatan pengerjaan proyek.
- [Catatan Tes](docs/note.md) — Instruksi awal tugas tes.

## Langkah-langkah Instalasi

### 1. Persiapan
Pastikan PHP, Composer, dan Node.js sudah terinstal di komputer Anda.

### 2. Instalasi Proyek
```bash
# Membuat proyek Laravel baru
composer create-project laravel/laravel .

# Menginstal Laravel Breeze
composer require laravel/breeze --dev
php artisan breeze:install blade

# Install dependensi Node
npm install
```

### 3. Konfigurasi
Copy file `.env.example` ke `.env`:
```bash
cp .env.example .env
```
Sesuaikan konfigurasi database pada file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=username_anda
DB_PASSWORD=password_anda
```

### 4. Menjalankan Migrasi & Seeding
Jalankan migrasi dan isi database dengan data contoh:
```bash
php artisan key:generate
php artisan migrate --seed
```

### Akun Dummy untuk Testing
Setelah melakukan *seeding*, Anda dapat login dengan kredensial berikut:
- **Email:** `admin@inventory.test`
- **Password:** `password`

### 5. Menjalankan Aplikasi
Buka dua terminal:

Terminal 1 (untuk menjalankan server Laravel):
```bash
php artisan serve
```

Terminal 2 (untuk memantau perubahan pada aset CSS/JS):
```bash
npm run dev
```

Aplikasi dapat diakses melalui: `http://127.0.0.1:8000`
