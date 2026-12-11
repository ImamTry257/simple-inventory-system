# Plan Menu: Kategori

## Konteks
- Menu master untuk mengelompokkan produk.
- Acuan: `docs/role-permission-plan.md` dan `docs/ui-ux-pattern.md`.
- Prinsip: hide tombol/menu hanya UX; backend tetap enforce permission.

## Status Saat Ini (Baseline)
- Ada: list + search + pagination + jumlah produk, create/edit/delete.
- Kode: `routes/web.php` (`categories.*`), `app/Http/Controllers/CategoryController.php`, `resources/views/categories/{index,create,edit}.blade.php`, `app/Models/Category.php`.
- Risiko: FK `products.category_id` memakai `onDelete('cascade')` (hapus kategori bisa menghapus produk) — perlu keputusan bisnis.

## Data & Relasi
- Tabel `categories`: `name` (unik), timestamps.
- Relasi: `Category hasMany Product`.
- Aturan: nama wajib, unik, mudah dikenali.

## Aksi & Permission
| Aksi | Route | Permission | UI |
|---|---|---|---|
| Lihat daftar | `categories.index` | `categories.view` | Menu Kategori, tabel/search |
| Tambah | `categories.create/store` | `categories.create` | CTA tambah + empty-state CTA |
| Ubah | `categories.edit/update` | `categories.update` | Ikon edit |
| Hapus | `categories.destroy` | `categories.delete` | Ikon hapus + konfirmasi |

## Rencana UI/UX
- Header: judul + deskripsi + CTA “Tambah Kategori” (`@can('categories.create')`).
- Toolbar: search nama kategori + Terapkan/Reset.
- Tabel: nama kategori + ikon, jumlah produk badge (`withCount('products')`), aksi ikon.
- Empty state: ikon + pesan + CTA tambah pertama (berizin).
- Form create/edit: card full-width, field nama, `old()` + error, Batal/Simpan.

## Validasi & Business Rule
- `name`: required, unique (ignore self saat update).
- Hapus kategori (pilih satu, lalu konsistenkan):
  - **Opsi aman (disarankan):** tolak jika `products_count > 0`, tampilkan pesan “Kategori masih digunakan produk”.
  - **Opsi cascade (sesuai schema sekarang):** izinkan, tapi konfirmasi eksplisit menyebut produk terkait ikut terhapus.
- Tampilkan jumlah produk agar admin paham dampak sebelum hapus.

## Laporan/Export
- Default: tidak ada export khusus (menu master sederhana).
- Opsional nilai tambah: export CSV daftar kategori + jumlah produk (`categories.export`) jika dibutuhkan.

## Fase Implementasi
1. **F1 Data/Akses**: permission `categories.*`, route `can`, controller `authorize()`.
2. **F2 UI Index**: search, tabel+count badge, empty/flash, pagination+info.
3. **F3 Form CRUD**: create/edit validasi+`old()`+Batal; delete confirm.
4. **F4 Hardening**: tetapkan kebijakan hapus (blokir/cascade) dan selaraskan migration/controller/UI/pesan.

## Kriteria Selesai
- CRUD kategori berfungsi dan tervalidasi.
- User tanpa izin akses aksi terkait => 403.
- Perilaku hapus kategori jelas, aman, dan konsisten.
