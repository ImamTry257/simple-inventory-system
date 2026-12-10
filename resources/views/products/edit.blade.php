<x-app-layout>
    <div class="space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('products.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-[#004592]">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Produk</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui informasi produk <span class="font-medium text-slate-700">{{ $product->name }}</span>.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200/70">
                <h2 class="text-base font-semibold text-slate-900">Informasi Produk</h2>
                <p class="mt-1 text-sm text-slate-500">Ubah data produk lalu simpan perubahan.</p>
            </div>

            <form action="{{ route('products.update', $product) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="name" value="Nama Produk" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="name" name="name" type="text" class="block w-full" :value="old('name', $product->name)" required placeholder="Contoh: Laptop ASUS" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="sku" value="SKU" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="sku" name="sku" type="text" class="block w-full" :value="old('sku', $product->sku)" required placeholder="Contoh: PRD-001" />
                        <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category_id" value="Kategori" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <select id="category_id" name="category_id" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-[#004592] focus:ring-[#004592]/30" required>
                            <option value="" disabled>Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="price" value="Harga (Rp)" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="price" name="price" type="number" min="0" step="0.01" class="block w-full" :value="old('price', $product->price)" required placeholder="0" />
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="stock" value="Stok" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="stock" name="stock" type="number" min="0" class="block w-full" :value="old('stock', $product->stock)" required placeholder="0" />
                        <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="description" value="Deskripsi" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <textarea id="description" name="description" rows="4" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-[#004592] focus:ring-[#004592]/30" placeholder="Deskripsi produk (opsional)">{{ old('description', $product->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-200/70 pt-6">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2">
                        Batal
                    </a>
                    <x-primary-button>
                        Perbarui Produk
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
