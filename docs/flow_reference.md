# Blueprint Flow Simple Inventory System

## 1) Tujuan
Menyediakan alur pengelolaan inventaris yang konsisten, terstruktur, dan efisien untuk kebutuhan tes pemrograman, meliputi pengelolaan produk, kategori, dan pencatatan transaksi stok barang masuk/keluar.

## 2) Ruang Lingkup
- CRUD Master Data (Produk, Kategori).
- Flow Transaksi Stok (Inbound/Outbound) dengan validasi.
- Dashboard Monitoring (statistik ringkas).
- Pelaporan data (ekspor CSV).

## 3) Entitas Utama
- **Category**: klasifikasi produk.
- **Product**: data barang (SKU, nama, harga, stok, deskripsi).
- **Stock Log**: catatan riwayat transaksi pergerakan stok.

## 4) Aktor
- **Admin**: Pengelola utama sistem (login, kelola produk/kategori, melakukan transaksi stok, melihat laporan).

## 5) Prinsip Alur
1. **Validasi Data**: Memastikan SKU produk unik, stok tidak minus saat transaksi keluar.
2. **Integritas Referensi**: Produk wajib memiliki kategori.
3. **Audit Trail**: Setiap perubahan stok wajib tercatat di `stock_logs`.
4. **Respon Cepat**: Fitur CRUD dan Transaksi dibuat sesederhana mungkin untuk efisiensi operasional.

## 6) Alur Operasional

### A. Flow CRUD Master Data
1. **Category**:
    - Admin membuat kategori (nama unik).
    - Digunakan sebagai relasi wajib pada saat buat produk.
2. **Product**:
    - Admin membuat produk (nama, SKU unik, harga, stok awal, kategori).
    - SKU digunakan sebagai identitas utama untuk pelacakan.

### B. Flow Transaksi Stok (Stock Flow)
1. **Stock In (Barang Masuk):**
    - Admin memilih produk -> klik tombol "In".
    - Admin memasukkan jumlah dan catatan.
    - Sistem menambah `stock` di tabel `products` dan mencatat di `stock_logs` (tipe IN).
2. **Stock Out (Barang Keluar):**
    - Admin memilih produk -> klik tombol "Out".
    - Admin memasukkan jumlah dan catatan.
    - Sistem memvalidasi stok (stok tidak boleh kurang dari jumlah yang diminta).
    - Sistem mengurangi `stock` di tabel `products` dan mencatat di `stock_logs` (tipe OUT).

### C. Flow Dashboard Monitoring
1. Sistem menghitung statistik: Total Produk, Stok Menipis (<5), Total Stok Masuk (Bulan berjalan), Total Stok Keluar (Bulan berjalan).
2. Data ditampilkan di dashboard untuk memberikan gambaran cepat kondisi inventaris.

### D. Flow Pelaporan (Report)
1. Admin dapat mengunduh data seluruh produk (atau hasil filter pada riwayat stok) dalam format CSV untuk kebutuhan audit.

## 7) Kontrak API/Route Ringkas
- **Dashboard**: `GET /dashboard`
- **Products**: `GET/POST/PUT/DELETE /products`
- **Categories**: `GET/POST/PUT/DELETE /categories`
- **Stocks**: `GET /stocks`, `POST /stocks` (transaction), `GET /stocks/{product}/in/create`
- **Export**: `GET /products/export`, `GET /stocks/export`
