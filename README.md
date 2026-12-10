# Simple Inventory System

Aplikasi inventaris sederhana untuk kebutuhan tes pemrograman.

## Stack Teknologi
- **Framework:** Laravel 13
- **UI/UX:** Laravel Breeze (Blade + Tailwind CSS)
- **Database:** MySQL / MariaDB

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

### 4. Menjalankan Migrasi
Jalankan migrasi untuk membuat tabel yang diperlukan:
```bash
php artisan key:generate
php artisan migrate
```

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
