<x-app-layout>
    <div class="space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('categories.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-[#004592]">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Kategori</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui nama kategori <span class="font-medium text-slate-700">{{ $category->name }}</span>.</p>
            </div>
        </div>

        <div class="w-full bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200/70">
                <h2 class="text-base font-semibold text-slate-900">Informasi Kategori</h2>
                <p class="mt-1 text-sm text-slate-500">Ubah data kategori lalu simpan perubahan.</p>
            </div>

            <form action="{{ route('categories.update', $category) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div>
                    <x-input-label for="name" value="Nama Kategori" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                    <x-text-input id="name" name="name" type="text" class="block w-full" :value="old('name', $category->name)" required autofocus placeholder="Contoh: Elektronik" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-200/70 pt-6">
                    <a href="{{ route('categories.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2">
                        Batal
                    </a>
                    <x-primary-button>
                        Perbarui Kategori
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
