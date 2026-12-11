<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Produk</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola data produk dan stok inventori Anda.</p>
            </div>
            <div class="flex items-center gap-3">
                @can('products.export')
                    <a href="{{ route('products.export', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#004592]/30 focus:ring-offset-2">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        Export CSV
                    </a>
                @endcan
                @can('products.create')
                    <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#004592] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2f6fed] focus:outline-none focus:ring-2 focus:ring-[#004592]/40 focus:ring-offset-2">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Tambah Produk
                    </a>
                @endcan
            </div>
        </div>

        @if (session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200/70">
                <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                    <div class="md:col-span-4">
                        <label for="search" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600">Cari</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-slate-400">search</span>
                            <input id="search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau SKU..." class="block w-full rounded-lg border-slate-300 pl-10 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-[#004592] focus:ring-[#004592]/30">
                        </div>
                    </div>
                    <div class="md:col-span-3">
                        <label for="category_id" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600">Kategori</label>
                        <select id="category_id" name="category_id" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-[#004592] focus:ring-[#004592]/30">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="from" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600">Dari Tanggal</label>
                        <input id="from" type="date" name="from" value="{{ request('from') }}" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-[#004592] focus:ring-[#004592]/30">
                    </div>
                    <div class="md:col-span-2">
                        <label for="to" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600">Sampai Tanggal</label>
                        <input id="to" type="date" name="to" value="{{ request('to') }}" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-[#004592] focus:ring-[#004592]/30">
                    </div>
                    <div class="md:col-span-1 flex items-center gap-2">
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-[#004592] px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2f6fed] focus:outline-none focus:ring-2 focus:ring-[#004592]/40 focus:ring-offset-2" title="Terapkan filter">
                            <span class="material-symbols-outlined text-[20px]">filter_alt</span>
                        </button>
                    </div>
                </form>
                @if (request()->hasAny(['search', 'category_id', 'from', 'to']) && (request('search') || request('category_id') || request('from') || request('to')))
                    <div class="mt-3">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-[#004592]">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                            Reset filter
                        </a>
                    </div>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Produk</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Kategori</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Harga</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Stok</th>
                            <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($products as $product)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#004592]/10 text-[#004592]">
                                            <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $product->name }}</p>
                                            <p class="text-xs text-slate-500">SKU: {{ $product->sku }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full bg-[#eef4fb] px-2.5 py-1 text-xs font-medium text-[#004592]">
                                        {{ $product->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    @if ($product->stock < 5)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            {{ $product->stock }} (Menipis)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            {{ $product->stock }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        @can('stocks.create')
                                            <a href="{{ route('stocks.in.create', $product->id) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-emerald-600 transition hover:bg-emerald-50" title="Stok masuk">
                                                <span class="material-symbols-outlined text-[20px]">add_circle</span>
                                            </a>
                                            <a href="{{ route('stocks.out.create', $product->id) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-sky-600 transition hover:bg-sky-50" title="Stok keluar">
                                                <span class="material-symbols-outlined text-[20px]">do_not_disturb_on</span>
                                            </a>
                                        @endcan
                                        @can('products.update')
                                            <a href="{{ route('products.edit', $product->id) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-amber-600 transition hover:bg-amber-50" title="Edit">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
                                        @endcan
                                        @can('products.delete')
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-flex" onsubmit="return confirm('Hapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-rose-600 transition hover:bg-rose-50" title="Hapus">
                                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <span class="material-symbols-outlined text-[30px]">inventory_2</span>
                                    </div>
                                    <p class="mt-4 text-sm font-semibold text-slate-900">Belum ada produk</p>
                                    <p class="mt-1 text-sm text-slate-500">Mulai dengan menambahkan produk pertama ke inventori.</p>
                                    @can('products.create')
                                        <a href="{{ route('products.create') }}" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#004592] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2f6fed]">
                                            <span class="material-symbols-outlined text-[18px]">add</span>
                                            Tambah Produk Pertama
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-4 border-t border-slate-200/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">
                    Menampilkan
                    <span class="font-medium text-slate-700">{{ $products->firstItem() ?? 0 }}</span>
                    -
                    <span class="font-medium text-slate-700">{{ $products->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-medium text-slate-700">{{ $products->total() }}</span>
                    produk
                </p>
                <div>
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
