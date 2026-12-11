<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Riwayat Stok</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau catatan pergerakan stok masuk dan keluar.</p>
            </div>
            <div class="flex items-center gap-3">
                @can('stocks.export')
                    <a href="{{ route('stocks.export', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#004592]/30 focus:ring-offset-2">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        Export CSV
                    </a>
                @endcan
                @can('stocks.create')
                    <a href="{{ route('stocks.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#004592] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2f6fed] focus:outline-none focus:ring-2 focus:ring-[#004592]/40 focus:ring-offset-2">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Transaksi Stok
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
                <form method="GET" action="{{ route('stocks.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                    <div class="md:col-span-4">
                        <label for="search" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600">Cari Produk</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-slate-400">search</span>
                            <input id="search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau SKU..." class="block w-full rounded-lg border-slate-300 pl-10 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-[#004592] focus:ring-[#004592]/30">
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <label for="type" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600">Tipe</label>
                        <select id="type" name="type" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-[#004592] focus:ring-[#004592]/30">
                            <option value="">Semua Tipe</option>
                            <option value="IN" @selected(request('type') === 'IN')>Masuk (IN)</option>
                            <option value="OUT" @selected(request('type') === 'OUT')>Keluar (OUT)</option>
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
                    <div class="md:col-span-2 flex items-center gap-2">
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#004592] px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2f6fed] focus:outline-none focus:ring-2 focus:ring-[#004592]/40 focus:ring-offset-2">
                            <span class="material-symbols-outlined text-[18px]">filter_alt</span>
                            Terapkan
                        </button>
                    </div>
                </form>
                @if (request()->hasAny(['search', 'type', 'from', 'to']) && (request('search') || request('type') || request('from') || request('to')))
                    <div class="mt-3">
                        <a href="{{ route('stocks.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-[#004592]">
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
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Tipe</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Jumlah</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Catatan</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg {{ $log->type === 'IN' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                            <span class="material-symbols-outlined text-[20px]">{{ $log->type === 'IN' ? 'south_west' : 'north_east' }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $log->product->name ?? 'Produk dihapus' }}</p>
                                            <p class="text-xs text-slate-500">SKU: {{ $log->product->sku ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($log->type === 'IN')
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Masuk
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                            Keluar
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-semibold {{ $log->type === 'IN' ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $log->type === 'IN' ? '+' : '-' }}{{ $log->quantity }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $log->note ?: '-' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $log->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <span class="material-symbols-outlined text-[30px]">swap_horiz</span>
                                    </div>
                                    <p class="mt-4 text-sm font-semibold text-slate-900">Belum ada riwayat stok</p>
                                    <p class="mt-1 text-sm text-slate-500">Catatan transaksi stok masuk dan keluar akan muncul di sini.</p>
                                    @can('stocks.create')
                                        <a href="{{ route('stocks.create') }}" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#004592] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2f6fed]">
                                            <span class="material-symbols-outlined text-[18px]">add</span>
                                            Buat Transaksi Pertama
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
                    <span class="font-medium text-slate-700">{{ $logs->firstItem() ?? 0 }}</span>
                    -
                    <span class="font-medium text-slate-700">{{ $logs->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-medium text-slate-700">{{ $logs->total() }}</span>
                    catatan
                </p>
                <div>
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>