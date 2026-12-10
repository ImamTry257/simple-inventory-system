<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-[#004592]/10 text-[#004592]">
            <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Selamat Datang Kembali</h1>
        <p class="mt-1 text-sm text-slate-500">Masuk untuk mengelola inventori Anda.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
            <div class="relative">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-slate-400">mail</span>
                <x-text-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@contoh.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <x-input-label for="password" value="Kata Sandi" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-[#004592] hover:text-[#2f6fed] rounded-md focus:outline-none focus:ring-2 focus:ring-[#004592]/30 focus:ring-offset-2" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="relative" x-data="{ show: false }">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-slate-400">lock</span>
                <x-text-input id="password" class="block w-full pl-10 pr-11"
                                x-bind:type="show ? 'text' : 'password'"
                                name="password"
                                required autocomplete="current-password"
                                placeholder="Masukkan kata sandi" />
                <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-[#004592] focus:outline-none"
                        :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                    <span class="material-symbols-outlined text-[20px]" x-text="show ? 'visibility_off' : 'visibility'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>


        <div class="pt-1">
            <x-primary-button class="h-11 w-full justify-center">
                Masuk
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <p class="text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#004592] hover:text-[#2f6fed]">Daftar</a>
            </p>
        @endif
    </form>
</x-guest-layout>
