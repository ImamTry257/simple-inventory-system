# Plan Menu: Riwayat Stok

## Konteks
- Menu transaksi untuk mencatat stok masuk/keluar dan melihat riwayat pergerakan (audit trail).
- Acuan: `docs/role-permission-plan.md` dan `docs/ui-ux-pattern.md`.
- Prinsip: transaksi stok mengubah stok produk secara konsisten; akses dibatasi backend.

## Status Saat Ini (Baseline)
- Ada: index riwayat + filter (search produk/SKU, tipe, periode), export CSV, transaksi umum, form IN/OUT per produk.
- Kode: `routes/web.php` (`stocks.*`), `app/Http/Controllers/StockController.php`, `resources/views/stocks/{index,transaction,create}.blade.php`, `app/Models/StockLog.php`.
- Gap: belum atomic lock untuk OUT (race condition potensial); belum ada ringkasan total IN/OUT periode; log diperlakukan audit trail (tanpa edit/delete).

## Data & Relasi
- Tabel `stock_logs`: `product_id` (FK), `type` (`IN`/`OUT`), `quantity`, `note` nullable, timestamps.
- Relasi: `StockLog belongsTo Product`; `Product hasMany StockLog`.
- Aturan: quantity >= 1; tipe hanya IN/OUT; OUT tidak boleh melebihi stok tersedia.

## Aksi & Permission
| Aksi | Route | Permission | UI |
|---|---|---|---|
| Lihat riwayat | `stocks.index` | `stocks.view` | Menu Riwayat Stok, tabel/filter |
| Export CSV | `stocks.export` | `stocks.export` | Tombol export (bawa query filter) |
| Transaksi umum | `stocks.create/store` | `stocks.create` | CTA “Transaksi Stok” |
| Stok masuk per produk | `stocks.in.create/store` | `stocks.create` | Aksi dari halaman Produk |
| Stok keluar per produk | `stocks.out.create/store` | `stocks.create` | Aksi dari halaman Produk |

## Rencana UI/UX
- Header: judul + deskripsi + “Export CSV” (`@can('stocks.export')`) + “Transaksi Stok” (`@can('stocks.create')`).
- Filter card: cari produk/SKU, tipe (Semua/IN/OUT), dari/sampai tanggal, Terapkan/Reset.
- Tabel: produk+SKU, badge tipe IN/OUT, jumlah `+/-`, catatan, tanggal; empty state + CTA (berizin).
- Form transaksi umum: pilih produk (tampilkan stok), tipe, jumlah, catatan, `old()`+error, Batal/Simpan.
- Form IN/OUT per produk: konteks produk + stok saat ini + badge tipe; max saat OUT; Batal/Simpan.

## Validasi & Business Rule
- `product_id` required|exists; `type` required|in:IN,OUT; `quantity` required|integer|min:1; `note` nullable.
- OUT: tolak jika `quantity > stock` dengan pesan jelas (sudah ada; pertahankan).
- Konsistensi stok: IN => increment, OUT => decrement, lalu buat `StockLog`.
- Hardening: bungkus store IN/OUT dalam `DB::transaction()` + `lockForUpdate()` pada produk untuk cegah race condition.
- Audit trail: default tidak menyediakan edit/delete log stok.

## Laporan/Export Periodik
- CSV mengikuti `search/type/from/to`.
- Kolom: ID, Tanggal, Produk, SKU, Tipe, Jumlah, Catatan.
- Nama file: `stock_logs_report_YYYYMMDD_His.csv`.
- Opsional nilai tambah: ringkasan total IN/OUT untuk periode terfilter.

## Fase Implementasi
1. **F1 Data/Akses**: permission `stocks.*`, route `can`, controller `authorize()`.
2. **F2 UI Index**: filter periodik/tipe/search, tabel badge, empty/flash, pagination+info.
3. **F3 Form Transaksi**: transaksi umum + IN/OUT per produk dengan `old()`+error+konteks stok.
4. **F4 Laporan**: export CSV periodik terfilter, tombol berizin.
5. **F5 Hardening**: atomic transaction+lock, pesan stok tidak cukup, konsistensi stok-log.

## Kriteria Selesai
- User berizin bisa lihat riwayat, catat IN/OUT, dan export periodik.
- OUT melebihi stok ditolak; stok produk tetap konsisten dengan log.
- URL/export langsung tanpa izin => 403.
- Filter/periode menghasilkan data dan CSV yang sesuai.
