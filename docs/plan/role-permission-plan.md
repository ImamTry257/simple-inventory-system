# Plan: RBAC (Role & Permission) — Inventori

## Konteks
- Nilai tambah (kreativitas) di luar requirement utama (`docs/note.md` poin 3), tetap dijaga aman & minimal.
- Kebutuhan: CRUD admin user + role; saat create/update role bisa pilih menu/aksi yang diizinkan; user memiliki role.
- Prinsip: **bukan hanya hide menu** — izin wajib di-enforce di backend (Gate/middleware/controller). URL/export langsung harus 403 bila tidak berhak.

## Keputusan Desain
- **Tabel dipakai:** `roles`, `permissions`, `permission_role` (pivot, konvensi Laravel) + tambah `role_id` pada `users`.
- **`role_users` tidak dipakai** (asumsi 1 user = 1 role). Pivot `role_user` hanya relevan jika 1 user bisa banyak role.
- **Sumber akses:** permission key stabil (bukan URL mentah), dipakai untuk cek backend dan render menu/aksi.
- **Default aman:** `Super Admin` punya akses penuh; user tanpa role/permission ditolak (403).

## Peta Permission (Usulan)
- `dashboard.view`
- `products.view` / `products.create` / `products.update` / `products.delete` / `products.export`
- `categories.view` / `categories.create` / `categories.update` / `categories.delete`
- `stocks.view` / `stocks.create` / `stocks.export`
- `users.manage` (CRUD user + assign role)
- `roles.manage` (CRUD role + assign permission/menu)

Sumber definisi key: config/konstanta (mis. `config/permissions.php`) lalu di-upsert ke tabel `permissions`.

## Fase 1 — Fondasi Data (Schema + Model + Seed)
**Tujuan:** struktur data siap dan idempotent.
- Migration:
  - `create_roles_table`: `id`, `name` (unik), `slug` (unik), `description` nullable, timestamps.
  - `create_permissions_table`: `id`, `key` (unik), `label`, `group`, timestamps.
  - `create_permission_role_table`: `role_id` FK cascade, `permission_id` FK cascade, unique(`role_id`,`permission_id`).
  - `add_role_id_to_users_table`: `role_id` nullable FK `nullOnDelete` (aman untuk data existing) + index.
- Model/relasi:
  - `Role`: `belongsToMany(Permission::class)`, `hasMany(User::class)`, helper `hasPermission($key)`.
  - `Permission`: `belongsToMany(Role::class)`.
  - `User`: `belongsTo(Role::class)`, helper `hasPermission($key)` (Super Admin => true).
- Seeder (urut, idempotent/upsert):
  - `PermissionSeeder` (upsert dari config key).
  - `RoleSeeder` (`Super Admin` full akses, contoh `Staff` + sync permission).
  - Update `AdminUserSeeder` (assign `role_id` Super Admin, `email_verified_at`).
  - Update `DatabaseSeeder`: permission -> role -> admin user -> data master.
- **Selesai bila:** `php artisan migrate:fresh --seed` sukses; role/permission/admin benar.

## Fase 2 — Otorisasi Backend (Wajib)
**Tujuan:** akses dibatasi nyata, bukan hanya hide menu.
- Daftarkan Gate/ability per permission key (mis. `AppServiceProvider`); Super Admin bypass.
- Lindungi route di `routes/web.php` dengan `can:`/middleware permission per aksi (view/create/update/delete/export), termasuk `products.export` dan `stocks.export`.
- Tambah authorize/cek permission di controller aksi sensitif (defense in depth).
- Tentukan perilaku user tanpa role/permission (403). User baru (register) diberi default role aman / tanpa akses sampai di-assign (diputuskan eksplisit).
- **Selesai bila:** role terbatas mendapat 403 saat akses URL/export langsung; Super Admin tetap bisa semua.

## Fase 3 — CRUD Role + Assignment Permission
**Tujuan:** admin bisa kelola role dan pilih menu/izin per role.
- Route resource `roles` (dibatasi `roles.manage`).
- `RoleController` (index/create/store/edit/update/destroy) + validasi (`name` unik, `permissions[]` valid/whitelist).
- View `resources/views/roles/index|create|edit.blade.php` (pola UI existing): nama role + checklist permission dikelompokkan per group/menu (opsi pilih-semua per group).
- Guardrail:
  - Super Admin tidak bisa dihapus / permission kritikal tidak boleh dikosongkan.
  - Role yang masih dipakai user tidak bisa dihapus (atau wajib reassign; pilih satu perilaku jelas).
- **Selesai bila:** create/update role menyimpan relasi `permission_role` dengan benar; guardrail aktif.

## Fase 4 — CRUD User Admin + Pilih Role
**Tujuan:** admin bisa kelola user dan menetapkan role.
- Route resource `users` (dibatasi `users.manage`).
- `UserController` + validasi (name/email unik, `role_id` exists, password + konfirmasi; edit: password opsional).
- View `resources/views/users/index|create|edit.blade.php`: tabel user+role, form dengan select role.
- Guardrail:
  - Tidak bisa hapus diri sendiri.
  - Tidak bisa demote/hapus Super Admin terakhir (cegah lockout).
  - Password di-hash; perubahan role berlaku sesuai sesi (catatan: evaluasi refresh sesi bila perlu).
- **Selesai bila:** admin bisa buat/edit user dan assign role; kasus lockout tertolak.

## Fase 5 — Integrasi UI (Menu/Aksi) + Polish
**Tujuan:** UX konsisten dengan hak akses.
- Update `resources/views/layouts/sidebar.blade.php`: tambah grup “Pengaturan” (Users, Roles), bungkus menu dengan `@can`/permission.
- Bungkus tombol aksi di view existing (tambah/edit/hapus/export/stok) dengan `@can`; dashboard card/link export mengikuti permission.
- Sinkronkan mobile nav (`layouts/navigation.blade.php`) dengan aturan yang sama.
- Rapikan flash/error/empty state/label Indonesia agar konsisten.
- **Selesai bila:** menu/aksi tampil hanya jika berhak; tampilan tetap konsisten dengan pola brand existing.

## Fase 6 — Verifikasi, Demo Data, Dokumentasi
**Tujuan:** siap dievaluasi SPV.
- Jalankan `php artisan migrate:fresh --seed`; verifikasi akun demo Super Admin.
- Cek manual:
  - Super Admin: full akses.
  - Role terbatas: menu hilang + URL/export langsung -> 403.
  - CRUD role/user + assignment berjalan.
  - Guardrail lockout & hapus role terpakai aktif.
- Jalankan `php artisan test` dan `npm run build`; perbaiki regresi bila ada.
- Update `README.md`: setup, kredensial demo, daftar role/permission, catatan keamanan (akses dibatasi backend).
- **Selesai bila:** semua skenario lolos dan proyek bisa dijalankan ulang dari nol dengan seed.

## Catatan Risiko / Guardrail
- Sidebar hide ≠ keamanan; backend adalah sumber kebenaran.
- Cegah lockout (Super Admin terakhir tidak boleh dihapus/didemote).
- Validasi permission terhadap whitelist key yang dikenal server.
- Role terpakai user: jangan dihapus sembarangan.
- Jaga scope tetap minimal (nilai tambah, tidak mengganggu fitur inti inventori).
