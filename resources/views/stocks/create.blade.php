<x-app-layout>
    <div class="space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('products.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-[#004592]">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $type === 'IN' ? 'Stok Masuk' : 'Stok Keluar' }}</h1>
                <p class="mt-1 text-sm text-slate-500">Catat pergerakan stok untuk <span class="font-medium text-slate-700">{{ $product->name }}</span>.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200/70 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $type === 'IN' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                        <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">{{ $type === 'IN' ? 'south_west' : 'north_east' }}</span>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">{{ $product->name }}</h2>
                        <p class="text-sm text-slate-500">SKU: {{ $product->sku }} · Stok saat ini: <span class="font-semibold text-slate-700">{{ $product->stock }}</span></p>
                    </div>
                </div>
                <span class="inline-flex w-fit items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $type === 'IN' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $type === 'IN' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ $type === 'IN' ? 'Barang Masuk' : 'Barang Keluar' }}
                </span>
            </div>

            <form action="{{ $type === 'IN' ? route('stocks.in.store', $product) : route('stocks.out.store', $product) }}" method="POST" class="p-6">
                @csrf
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="quantity" value="Jumlah" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="quantity" name="quantity" type="number" min="1" :max="$type === 'OUT' ? $product->stock : null" class="block w-full" :value="old('quantity')" required placeholder="Masukkan jumlah" />
                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                        @if ($type === 'OUT')
                            <p class="mt-2 text-xs text-slate-500">Maksimal keluar: {{ $product->stock }} unit.</p>
                        @endif
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="note" value="Catatan" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <textarea id="note" name="note" rows="4" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-[#004592] focus:ring-[#004592]/30" placeholder="Catatan (opsional)">{{ old('note') }}</textarea>
                        <x-input-error :messages="$errors->get('note')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-200/70 pt-6">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2">
                        Batal
                    </a>
                    <x-primary-button>
                        {{ $type === 'IN' ? 'Simpan Stok Masuk' : 'Simpan Stok Keluar' }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
