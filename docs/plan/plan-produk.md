# Plan Menu: Produk

## Konteks
- Menu inti inventori untuk kelola master produk (CRUD) + laporan/export.
- Acuan: `docs/role-permission-plan.md` (permission key stabil, backend enforcement) dan `docs/ui-ux-pattern.md`.
- Prinsip: hide tombol/menu hanya UX; route/controller tetap wajib `can:*` + `authorize()`.

## Status Saat Ini (Baseline)
- Ada: list + filter (search nama/SKU, kategori, periode), create/edit/delete, export CSV, shortcut stok masuk/keluar dari baris produk.
- Kode: `routes/web.php` (`products.*`), `app/Http/Controllers/ProductController.php`, `resources/views/products/{index,create,edit}.blade.php`, `app/Models/Product.php`.
- Gap: `products.show` route ada tapi `resources/views/products/show.blade.php` belum ada; perlu keputusan pakai/hapus.

## Data & Relasi
- Tabel `products`: `category_id` (FK), `sku` (unik), `name`, `price` (decimal), `stock` (int), `description` nullable.
- Relasi: `Product belongsTo Category`, `Product hasMany StockLog`.
- Aturan: SKU unik; `price >= 0`; `stock >= 0`; `category_id` valid.

## Aksi & Permission
| Aksi | Route | Permission | UI |
|---|---|---|---|
| Lihat daftar/detail | `products.index/show` | `products.view` | Menu Produk, tabel/filter |
| Tambah | `products.create/store` | `products.create` | CTA tambah + empty-state CTA |
| Ubah | `products.edit/update` | `products.update` | Ikon edit |
| Hapus | `products.destroy` | `products.delete` | Ikon hapus + konfirmasi |
| Export CSV | `products.export` | `products.export` | Tombol export (bawa query filter) |
| Stok masuk/keluar (shortcut) | `stocks.in/out.*` | `stocks.create` | Ikon in/out baris produk |

## Rencana UI/UX
- Header: judul + deskripsi + CTA “Tambah Produk” (`@can('products.create')`) + “Export CSV” (`@can('products.export')`).
- Filter card: search, kategori, dari/sampai tanggal, Terapkan/Reset; export ikut query aktif.
- Tabel: produk+SKU, kategori badge, harga `Rp`, stok badge (menipis `<5`), aksi ikon (`title`).
- Empty state: ikon + pesan + CTA tambah pertama (berizin).
- Form create/edit: card, grid 2 kolom, `x-input-label/x-text-input/x-input-error`, `old()`, Batal/Simpan.

## Validasi & Business Rule
- `category_id` required|exists; `sku` required|unique (ignore self); `name` required; `price` required|numeric|min:0; `stock` required|integer|min:0; `description` nullable.
- Hapus: konfirmasi. Catatan: FK `stock_logs` cascade saat produk dihapus — perlu diputuskan (pertahankan + peringatan jelas, atau blokir jika ada riwayat).
- Perubahan stok ideal via transaksi stok; edit manual stok hanya jika disepakati.

## Laporan/Export Periodik
- CSV mengikuti `search/category_id/from/to`.
- Kolom: ID, SKU, Name, Category, Price, Stock, Created At.
- Nama file: `products_report_YYYYMMDD_His.csv`.

## Fase Implementasi
1. **F1 Data/Akses**: rapikan permission `products.*`, route `can`, controller `authorize()`.
2. **F2 UI Index**: filter+reset, tabel+badge, empty/flash, pagination+info.
3. **F3 Form CRUD**: create/edit validasi+`old()`+Batal; delete confirm.
4. **F4 Laporan**: export periodik terfilter, tombol berizin.
5. **F5 Hardening**: putuskan `products.show`; pastikan hapus/stok konsisten.

## Kriteria Selesai
- CRUD + export produk berfungsi sesuai permission.
- URL/export langsung tanpa izin => 403.
- Validasi gagal tampil error dan input tetap ada.
- Export CSV sesuai filter/periode.
