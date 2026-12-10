# DETAIL MENU: TEKNIS & BISNIS

Dokumen ini menjelaskan alur teknis dan bisnis untuk setiap menu yang tersedia dalam aplikasi.

## 1. Dashboard
- **Fungsi:** Halaman utama monitoring statistik.
- **Logika:** Mengambil data real-time:
    - `Total Produk`: Menghitung jumlah record di tabel `products`.
    - `Stok Rendah`: Menghitung jumlah produk dengan stok < 5.
    - `Stock In/Out`: Agregasi jumlah kuantitas dari tabel `stock_logs` berdasarkan tipe (IN/OUT) pada bulan berjalan.

## 2. Product Management
- **Fungsi:** Mengelola data master produk.
- **Teknis:** CRUD standar. Terdapat relasi `belongsTo` ke `Category`. SKU dipastikan unik untuk menghindari duplikasi data.

## 3. Category Management
- **Fungsi:** Mengelola data kategori barang.
- **Teknis:** CRUD standar. Digunakan sebagai relasi wajib pada saat menambah produk.

## 4. Stock Logs (Transaction History)
- **Fungsi:** Catatan riwayat pergerakan stok.
- **Logika Alur Barang:**
    - **Stock In:** Menambah kuantitas di tabel `products` dan membuat entry baru di `stock_logs` (tipe IN).
    - **Stock Out:** Mengurangi kuantitas di tabel `products` (dengan validasi agar stok tidak minus) dan membuat entry baru di `stock_logs` (tipe OUT).

## 5. Report (Export CSV)
- **Fungsi:** Mengunduh data inventaris untuk kebutuhan audit.
- **Logika:** Mengambil seluruh data `products` beserta nama kategorinya, lalu melakukan streaming output ke file .csv dengan nama file otomatis berdasarkan timestamp.
