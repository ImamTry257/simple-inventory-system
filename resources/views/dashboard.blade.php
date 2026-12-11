<x-app-layout>
    <div class="space-y-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan inventori dan aktivitas stok Anda.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Total Produk</p>
                        <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($data['totalProducts']) }}</p>
                        <p class="mt-2 text-xs text-slate-500">Item terdaftar di inventori</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#004592]/10 text-[#004592]">
                        <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Stok Menipis</p>
                        <p class="mt-3 text-3xl font-bold {{ $data['lowStock'] > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ number_format($data['lowStock']) }}</p>
                        <p class="mt-2 text-xs {{ $data['lowStock'] > 0 ? 'text-amber-600' : 'text-slate-500' }}">
                            {{ $data['lowStock'] > 0 ? 'Produk dengan stok di bawah 5' : 'Semua stok aman' }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl {{ $data['lowStock'] > 0 ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600' }}">
                        <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">{{ $data['lowStock'] > 0 ? 'warning' : 'check_circle' }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Masuk Bulan Ini</p>
                        <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($data['totalIn']) }}</p>
                        <p class="mt-2 text-xs text-slate-500">Total unit stok masuk</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">south_west</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Keluar Bulan Ini</p>
                        <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($data['totalOut']) }}</p>
                        <p class="mt-2 text-xs text-slate-500">Total unit stok keluar</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                        <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">north_east</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-200/70 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Aksi Cepat</h2>
                        <p class="mt-0.5 text-sm text-slate-500">Akses fitur utama inventori.</p>
                    </div>
                </div>
                <div class="p-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @can('products.view')
                        <a href="{{ route('products.index') }}" class="group flex items-center gap-4 rounded-xl border border-slate-200 p-4 transition hover:border-[#004592]/30 hover:bg-[#f4f8ff]">
                            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#004592]/10 text-[#004592]">
                                <span class="material-symbols-outlined text-[22px]">inventory_2</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 group-hover:text-[#004592]">Kelola Produk</p>
                                <p class="text-xs text-slate-500">Tambah, ubah, dan pantau produk</p>
                            </div>
                            <span class="material-symbols-outlined ml-auto text-slate-300 group-hover:text-[#004592]">chevron_right</span>
                        </a>
                    @endcan

                    @can('categories.view')
                        <a href="{{ route('categories.index') }}" class="group flex items-center gap-4 rounded-xl border border-slate-200 p-4 transition hover:border-[#004592]/30 hover:bg-[#f4f8ff]">
                            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#004592]/10 text-[#004592]">
                                <span class="material-symbols-outlined text-[22px]">category</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 group-hover:text-[#004592]">Kelola Kategori</p>
                                <p class="text-xs text-slate-500">Atur pengelompokan produk</p>
                            </div>
                            <span class="material-symbols-outlined ml-auto text-slate-300 group-hover:text-[#004592]">chevron_right</span>
                        </a>
                    @endcan

                    @can('stocks.view')
                        <a href="{{ route('stocks.index') }}" class="group flex items-center gap-4 rounded-xl border border-slate-200 p-4 transition hover:border-[#004592]/30 hover:bg-[#f4f8ff]">
                            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#004592]/10 text-[#004592]">
                                <span class="material-symbols-outlined text-[22px]">swap_horiz</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 group-hover:text-[#004592]">Riwayat Stok</p>
                                <p class="text-xs text-slate-500">Lihat catatan masuk dan keluar</p>
                            </div>
                            <span class="material-symbols-outlined ml-auto text-slate-300 group-hover:text-[#004592]">chevron_right</span>
                        </a>
                    @endcan

                    @can('products.create')
                        <a href="{{ route('products.create') }}" class="group flex items-center gap-4 rounded-xl border border-slate-200 p-4 transition hover:border-[#004592]/30 hover:bg-[#f4f8ff]">
                            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <span class="material-symbols-outlined text-[22px]">add_box</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 group-hover:text-[#004592]">Tambah Produk</p>
                                <p class="text-xs text-slate-500">Daftarkan produk baru</p>
                            </div>
                            <span class="material-symbols-outlined ml-auto text-slate-300 group-hover:text-[#004592]">chevron_right</span>
                        </a>
                    @endcan
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-200/70">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#004592]/10 text-[#004592]">
                            <span class="material-symbols-outlined text-[22px]">description</span>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-slate-900">Laporan</h2>
                            <p class="mt-0.5 text-sm text-slate-500">Ekspor data inventori.</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-sm text-slate-600">Pilih laporan yang ingin diunduh (file CSV, bisa dibuka di Excel).</p>
                    <div class="mt-5 space-y-3">
                        @can('products.export')
                            <div class="rounded-lg bg-[#f4f8ff] border border-[#004592]/10 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-[#004592] mt-0.5">inventory_2</span>
                                        <div>
                                            <p class="text-sm font-medium text-slate-900">Laporan Data Produk</p>
                                            <p class="text-xs text-slate-500">Daftar produk, kategori, harga, dan stok saat ini.</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('products.export') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-[#004592] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#2f6fed]">
                                        <span class="material-symbols-outlined text-[16px]">download</span>
                                        CSV
                                    </a>
                                </div>
                            </div>
                        @endcan
                        @can('stocks.export')
                            <div class="rounded-lg bg-[#f4f8ff] border border-[#004592]/10 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-[#004592] mt-0.5">swap_horiz</span>
                                        <div>
                                            <p class="text-sm font-medium text-slate-900">Laporan Riwayat Stok</p>
                                            <p class="text-xs text-slate-500">Catatan barang masuk dan keluar.</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('stocks.export') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-[#004592] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#2f6fed]">
                                        <span class="material-symbols-outlined text-[16px]">download</span>
                                        CSV
                                    </a>
                                </div>
                            </div>
                        @endcan
                        @cannot('products.export')
                            @cannot('stocks.export')
                                <p class="text-sm text-slate-500">Tidak ada laporan yang tersedia untuk role Anda.</p>
                            @endcannot
                        @endcannot
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
