<?php

return [
    [
        'group' => 'Dashboard',
        'permissions' => [
            ['key' => 'dashboard.view', 'label' => 'Lihat dashboard'],
        ],
    ],
    [
        'group' => 'Produk',
        'permissions' => [
            ['key' => 'products.view', 'label' => 'Lihat produk'],
            ['key' => 'products.create', 'label' => 'Tambah produk'],
            ['key' => 'products.update', 'label' => 'Ubah produk'],
            ['key' => 'products.delete', 'label' => 'Hapus produk'],
            ['key' => 'products.export', 'label' => 'Export produk'],
        ],
    ],
    [
        'group' => 'Kategori',
        'permissions' => [
            ['key' => 'categories.view', 'label' => 'Lihat kategori'],
            ['key' => 'categories.create', 'label' => 'Tambah kategori'],
            ['key' => 'categories.update', 'label' => 'Ubah kategori'],
            ['key' => 'categories.delete', 'label' => 'Hapus kategori'],
        ],
    ],
    [
        'group' => 'Stok',
        'permissions' => [
            ['key' => 'stocks.view', 'label' => 'Lihat riwayat stok'],
            ['key' => 'stocks.create', 'label' => 'Buat transaksi stok'],
            ['key' => 'stocks.export', 'label' => 'Export riwayat stok'],
        ],
    ],
    [
        'group' => 'Pengaturan',
        'permissions' => [
            ['key' => 'users.manage', 'label' => 'Kelola user'],
            ['key' => 'roles.manage', 'label' => 'Kelola role'],
        ],
    ],
];
