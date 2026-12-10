# Pola UI/UX — Target Implementasi Blade

Target implementasi: Laravel Blade + Tailwind (Breeze). Pola ini framework-agnostic sehingga aman diimplementasikan dengan `.blade.php` (tanpa Vue SPA).

## 1. Fondasi Visual
- **Brand warna**: primer `#004592`, hover `#2f6fed`, dark `#00315f`; aksen latar lembut `#eef4fb / #f4f8ff / #e3ebf9`.
- **Surface**: halaman berlatar lembut, konten utama di card putih; border halus (`outline-variant`/abu muda).
- **Bentuk & depth**: rounded (`rounded-lg/xl`), shadow halus, spacing lega (padding 24–32px, gap konsisten).
- **Tipografi**: hierarki jelas — judul halaman besar + deskripsi singkat; label seksi/field kecil uppercase + tracking.
- **Ikon**: Material Symbols Outlined, konsisten untuk navigasi, aksi, status, dan state kosong/error.
- **Warna semantik**: info/brand biru, sukses hijau, warning oranye, error merah, netral abu (badge/status).

## 2. Layout Aplikasi (Admin)
- **Struktur**: sidebar fixed ~280px (hidden mobile, konten `md:ml-[280px]`) + topbar sticky (blur/translucent) + footer.
- **Navigasi**: dikelompokkan per seksi (mis. Master Data / Pelaksanaan); item aktif = background tint + border-left aksen + teks semibold.
- **User menu**: dropdown avatar/nama/role di topbar; klik-luar menutup; aksi logout tegas (warna merah).
- **Responsif**: sidebar disembunyikan di layar kecil; konten tetap dapat dipakai.

## 3. Dashboard
- **Header**: judul + deskripsi singkat fungsi halaman.
- **Filter bar (card)**: filter (select/searchable) + tombol “Terapkan” & “Reset”; tombol disabled saat loading; Reset muncul hanya saat filter aktif.
- **Konten**: grid kartu statistik/grafik; angka ringkas dengan konteks label.
- **State eksplisit**:
  - Loading: spinner + teks “Memuat…”.
  - Error: ikon + pesan + aksi “Coba Lagi”.
  - Empty: ikon + pesan + hint/aksi lanjutan.

## 4. Halaman CRUD / Master Data
- **Header aksi**: breadcrumb + tombol “Kembali” + CTA utama “Tambah …” menonjol.
- **List dalam card**: search bar di bagian atas card; tabel data dengan hover row.
- **Kolom tabel**: info utama (ikon+nama), deskripsi, urutan/meta, status (badge), aksi.
- **Aksi baris**: ikon untuk lihat/detail, edit, hapus (danger) dengan `title`/tooltip; aksi sekunder (mis. navigasi anak) jelas.
- **Status**: badge warna semantik; bisa toggle status (dengan feedback).
- **Pagination**: info “menampilkan X–Y dari N” + kontrol halaman.
- **State**: loading di area tabel; empty state dengan ikon + pesan + CTA “Tambah … Pertama”.
- **Modal**: form tambah/edit, konfirmasi hapus, detail/view; validasi & feedback jelas.

## 5. Form / Auth
- **Struktur**: form terpusat dalam card; judul + subteks.
- **Field**: label kecil uppercase; input dengan ikon prefix; focus ring/glow + hover border; placeholder jelas.
- **Password**: toggle show/hide.
- **Validasi/error**: error inline per-field + alert error global.
- **Submit**: tombol utama full/menonjol, state loading (spinner + “Memproses…”) dan disabled saat proses.
- **Link sekunder**: “Daftar/Login/Lupa kata sandi” jelas.
- **Halaman publik**: navbar sticky (blur+shadow saat scroll, menu mobile), hero gradien biru dengan ornamen, layout 2 kolom responsif (form + info).

## 6. Pola UX Lintas Halaman
- **Feedback state selalu ada**: loading, error (+retry), empty (+CTA), disabled.
- **Micro-interaction halus**: transition hover/scale/focus; tidak berlebihan.
- **Aksesibilitas dasar**: `<label>` pada input, `title`/teks pada tombol ikon, kontras warna cukup, target klik nyaman.
- **Konsistensi**: komponen tombol/input/card/badge/modal dipakai ulang; jarak & gaya seragam.
- **Responsif**: breakpoint `md/lg`, tabel `overflow-x`, layout stack di mobile.

## 7. Mapping ke Blade (Laravel Breeze + Tailwind)
- **Layout**: `resources/views/layouts/app.blade.php` (sidebar+topbar+footer) & `guest.blade.php`; potong jadi komponen Blade (`components/sidebar.blade.php`, `components/topbar.blade.php`).
- **Komponen ulang**: `<x-primary-button>`, `<x-secondary-button>`, `<x-text-input>`, `<x-card>`, `<x-badge>`, `<x-modal>`, `<x-empty-state>`, `<x-alert>`.
- **State/data**: render dengan `@if/@forelse`, pesan via session (`success/error`), error validasi `$errors`, `old()` untuk retain input.
- **Interaksi ringan**: Alpine.js (bawaan Breeze) untuk dropdown, modal, toggle password, konfirmasi hapus.
- **Penerapan ke inventory**: dashboard ringkas (total produk/stok/kategori/low-stock) + CRUD Produk & Kategori + laporan periodik (filter tanggal, tampil tabel, cetak/export CSV) mengikuti pola di atas.
