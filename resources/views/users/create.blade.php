<x-app-layout>
    <div class="space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('users.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-[#004592]">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah User</h1>
                <p class="mt-1 text-sm text-slate-500">Buat akun pengguna baru dan tetapkan role akses.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200/70">
                <h2 class="text-base font-semibold text-slate-900">Informasi User</h2>
                <p class="mt-1 text-sm text-slate-500">Lengkapi data akun dan pilih role yang sesuai.</p>
            </div>

            <form action="{{ route('users.store') }}" method="POST" class="p-6">
                @csrf
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="name" value="Nama" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="name" name="name" type="text" class="block w-full" :value="old('name')" required autofocus placeholder="Nama lengkap" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Email" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="email" name="email" type="email" class="block w-full" :value="old('email')" required placeholder="nama@contoh.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="role_id" value="Role" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <select id="role_id" name="role_id" class="block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-[#004592] focus:ring-[#004592]/30" required>
                            <option value="" disabled {{ old('role_id') ? '' : 'selected' }}>Pilih role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('role_id')" class="mt-2" />
                    </div>

                    <div></div>

                    <div>
                        <x-input-label for="password" value="Password" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="password" name="password" type="password" class="block w-full" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" value="Konfirmasi Password" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="block w-full" required autocomplete="new-password" placeholder="Ulangi password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-200/70 pt-6">
                    <a href="{{ route('users.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2">
                        Batal
                    </a>
                    <x-primary-button>
                        Simpan User
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
