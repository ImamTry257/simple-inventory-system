# FLOW APLIKASI: SIMPLE INVENTORY SYSTEM

Dokumen ini memetakan alur bisnis aplikasi inventaris yang dibuat berdasarkan kebutuhan operasional dasar, dengan merujuk pada praktik terbaik dari blueprint sistem yang ada.

## 1. Flow Otentikasi & Dashboard
- **Otentikasi:** Pengguna diwajibkan login melalui `Auth Controller`. Jika belum login, sistem akan menolak akses ke semua *route* utama dan mengalihkan ke halaman login.
- **Dashboard Monitoring:** Setelah login, pengguna diarahkan ke Dashboard. Ini adalah pusat informasi yang menampilkan ringkasan data inventaris terkini (statistik *real-time*).

## 2. Flow Data Master (Products & Categories)
- **Kategori:** Harus diatur terlebih dahulu sebagai dasar pengelompokan produk.
- **Produk:** Mengelola data master barang. Setiap produk wajib memiliki kategori. SKU digunakan sebagai identitas unik barang untuk mempermudah pelacakan.

## 3. Flow Transaksi Stok (Inbound & Outbound)
Alur ini mengelola pergerakan fisik barang di gudang:
- **Stock In (Masuk):**
    1. Pengguna memilih produk dari daftar produk.
    2. Input kuantitas barang yang masuk dan catatan (opsional).
    3. Sistem secara otomatis menambah (*increment*) stok produk di tabel `products`.
    4. Sistem mencatat transaksi di tabel `stock_logs` dengan tipe `IN`.
- **Stock Out (Keluar):**
    1. Pengguna memilih produk dari daftar produk.
    2. Input kuantitas barang yang keluar dan catatan (opsional).
    3. Sistem melakukan validasi (stok tidak boleh minus).
    4. Sistem secara otomatis mengurangi (*decrement*) stok produk di tabel `products`.
    5. Sistem mencatat transaksi di tabel `stock_logs` dengan tipe `OUT`.

## 4. Flow Pelaporan (Report)
- **Fungsi:** Mengambil *snapshot* data produk saat ini dalam bentuk CSV.
- **Kegunaan:** Memudahkan Spv IT atau bagian terkait untuk mengolah data inventaris lebih lanjut di aplikasi pengolah angka (seperti Excel/Google Sheets).

## 5. Flow Audit Trail (Stock Logs)
- Semua transaksi yang melalui menu "Stock In" dan "Stock Out" tersimpan secara permanen di tabel `stock_logs`.
- Ini menjamin transparansi jika terjadi selisih stok antara data sistem dengan fisik barang di gudang.
