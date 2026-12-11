<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kategori</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola kategori untuk mengelompokkan produk.</p>
            </div>
            @can('categories.create')
                <a href="{{ route('categories.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#004592] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2f6fed] focus:outline-none focus:ring-2 focus:ring-[#004592]/40 focus:ring-offset-2">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Tambah Kategori
                </a>
            @endcan
        </div>

        @if (session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200/70">
                <form method="GET" action="{{ route('categories.index') }}" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label for="search" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600">Cari</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-slate-400">search</span>
                            <input id="search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori..." class="block w-full rounded-lg border-slate-300 pl-10 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-[#004592] focus:ring-[#004592]/30">
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#004592] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2f6fed] focus:outline-none focus:ring-2 focus:ring-[#004592]/40 focus:ring-offset-2">
                            <span class="material-symbols-outlined text-[18px]">filter_alt</span>
                            Terapkan
                        </button>
                        @if (request('search'))
                            <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Nama Kategori</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Jumlah Produk</th>
                            <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#004592]/10 text-[#004592]">
                                            <span class="material-symbols-outlined text-[20px]">category</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $category->name }}</p>
                                            <p class="text-xs text-slate-500">ID: {{ $category->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full bg-[#eef4fb] px-2.5 py-1 text-xs font-semibold text-[#004592]">
                                        {{ $category->products_count }} produk
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        @can('categories.update')
                                            <a href="{{ route('categories.edit', $category) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-amber-600 transition hover:bg-amber-50" title="Edit">
                                                <span class="material-symbols-outlined text-[20px]">edit</span>
                                            </a>
                                        @endcan
                                        @can('categories.delete')
                                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline-flex" onsubmit="return confirm('Hapus kategori ini? Produk terkait juga dapat terpengaruh.')">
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
                                <td colspan="3" class="px-6 py-14 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <span class="material-symbols-outlined text-[30px]">category</span>
                                    </div>
                                    <p class="mt-4 text-sm font-semibold text-slate-900">Belum ada kategori</p>
                                    <p class="mt-1 text-sm text-slate-500">Buat kategori untuk mulai mengelompokkan produk.</p>
                                    @can('categories.create')
                                        <a href="{{ route('categories.create') }}" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#004592] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2f6fed]">
                                            <span class="material-symbols-outlined text-[18px]">add</span>
                                            Tambah Kategori Pertama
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
                    <span class="font-medium text-slate-700">{{ $categories->firstItem() ?? 0 }}</span>
                    -
                    <span class="font-medium text-slate-700">{{ $categories->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-medium text-slate-700">{{ $categories->total() }}</span>
                    kategori
                </p>
                <div>
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
