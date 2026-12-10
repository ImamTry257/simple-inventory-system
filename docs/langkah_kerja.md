RENCANA KERJA: SIMPLE INVENTORY SYSTEM (LARAVEL)

Tujuan: Membuat aplikasi inventaris sederhana (CRUD, Report, Stock Flow, Dashboard) untuk tes programmer.
Target: Selesai hari ini (Kamis), persiapan untuk diserahkan besok (Jumat).

LANGKAH-LANGKAH:

1. Setup Proyek Laravel & UI:
   - Install Laravel framework.
   - Install Laravel Breeze (Blade stack) untuk UI/UX profesional (Tailwind CSS included).
   - Konfigurasi database (.env).

2. Perancangan Database (Minimalis):
   - Tabel `categories` (id, name)
   - Tabel `products` (id, category_id, sku, name, price, stock, description)
   - Tabel `stock_logs` (id, product_id, type [IN/OUT], quantity, note, created_at)
   - Migration setup.

3. Fitur Utama (CRUD):
   - Model & Migration untuk Category dan Product.
   - Controller untuk Product (Index, Store, Update, Destroy).
   - Validasi input yang mendasar.

4. Fitur Stock Flow (In/Out):
   - Controller untuk mencatat Stock In/Out.
   - Integrasi update stock pada tabel `products`.

5. Fitur Dashboard Monitoring (Resume Data):
   - Statistik ringkas (Total Produk, Stok Rendah, Total Masuk/Keluar Bulan Ini).

6. Laporan (Report Periodical):
   - Menambahkan fitur export data produk sederhana (CSV).

7. Tampilan & UX (Customization):
   - Sidebar navigasi (Dashboard, Products, Categories, Stock Flow).
   - Pastikan layout dashboard rapi, intuitif, dan responsif menggunakan Tailwind.

8. Testing & Perapihan:
   - Pastikan semua fitur berjalan dengan benar.
   - Periksa kerapihan kode.
   - Dokumentasi singkat di README.md.

Jadwal Kasar:
- Pagi: Setup Laravel & Breeze, Database Migration
- Siang: Backend (CRUD & Stock Flow)
- Sore: Dashboard Monitoring & Laporan
- Malam: Testing & Final Polish
