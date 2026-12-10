<x-app-layout>
    <div class="space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('stocks.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-[#004592]">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Transaksi Stok</h1>
                <p class="mt-1 text-sm text-slate-500">Catat pergerakan stok masuk atau keluar produk.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200/70">
                <h2 class="text-base font-semibold text-slate-900">Detail Transaksi</h2>
                <p class="mt-1 text-sm text-slate-500">Pilih produk, tipe transaksi, dan jumlah.</p>
            </div>

            <form action="{{ route('stocks.store') }}" method="POST" class="p-6">
                @csrf
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <x-input-label for="product_id" value="Produk" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <select id="product_id" name="product_id" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-[#004592] focus:ring-[#004592]/30" required>
                            <option value="" disabled {{ old('product_id') ? '' : 'selected' }}>Pilih produk</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} (Stok: {{ $product->stock }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="type" value="Tipe Transaksi" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <select id="type" name="type" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-[#004592] focus:ring-[#004592]/30" required>
                            <option value="IN" @selected(old('type', 'IN') === 'IN')>Masuk (IN)</option>
                            <option value="OUT" @selected(old('type') === 'OUT')>Keluar (OUT)</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="quantity" value="Jumlah" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="quantity" name="quantity" type="number" min="1" class="block w-full" :value="old('quantity')" required placeholder="0" />
                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="note" value="Catatan" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <textarea id="note" name="note" rows="4" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-[#004592] focus:ring-[#004592]/30" placeholder="Catatan transaksi (opsional)">{{ old('note') }}</textarea>
                        <x-input-error :messages="$errors->get('note')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-200/70 pt-6">
                    <a href="{{ route('stocks.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2">
                        Batal
                    </a>
                    <x-primary-button>
                        Simpan Transaksi
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
