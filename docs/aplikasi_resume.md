# APLIKASI RESUME: SIMPLE INVENTORY SYSTEM

Aplikasi ini adalah sistem manajemen inventaris barang yang dirancang dengan pendekatan Lean Development. Fokus utamanya adalah efisiensi operasional pergudangan melalui manajemen data produk yang terstruktur, pelacakan pergerakan stok (masuk/keluar), dan pelaporan data yang informatif. Dibangun di atas Laravel 13 untuk memberikan performa tinggi dan keamanan standar industri.

## Stack Teknologi
- **Framework:** Laravel 13
- **UI/UX:** Laravel Breeze (Blade + Tailwind CSS)
- **Database:** MySQL / MariaDB

## Fitur Utama
1. **Authentication:** Sistem login dan register yang aman menggunakan standar Laravel Breeze.
2. **Dashboard Monitoring:** Ringkasan statistik operasional real-time (Total Produk, Barang Stok Rendah, Total Barang Masuk/Keluar).
3. **Product & Category Management:** CRUD data produk dan kategori barang.
4. **Stock Flow:** Pencatatan transaksi barang masuk (Stock In) dan keluar (Stock Out) yang secara otomatis memperbarui jumlah stok produk.
5. **Report Periodical:** Fitur ekspor data produk ke format CSV untuk laporan berkala.

## Future Roadmap (Pengembangan Mendatang)
1. **Barcode/QR Scanner Integration:** Integrasi pemindai untuk mempercepat alur transaksi gudang.
2. **Advanced Role & Permission:** Pengaturan akses pengguna yang lebih detail (misal: Maker, Checker, Admin).
3. **Stock Opname Module:** Fitur untuk sinkronisasi stok fisik dengan data sistem.
4. **Automatic Low Stock Alert:** Notifikasi otomatis jika stok produk di bawah ambang batas (reorder point).
5. **Interactive Analytics:** Dashboard dengan grafik visual untuk melihat tren pergerakan barang.
