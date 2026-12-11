<aside class="hidden md:flex md:flex-col md:fixed md:inset-y-0 md:left-0 md:w-[260px] bg-white border-r border-slate-200/80 z-40">
    <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-200/70">
        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#004592]/10 text-[#004592]">
            <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
        </div>
        <div>
            <p class="text-sm font-bold text-[#004592] leading-tight">Inventory</p>
            <p class="text-[11px] text-slate-400 leading-tight">Management System</p>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1">
        @can('dashboard.view')
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Menu</p>
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                <span>{{ __('Dashboard') }}</span>
            </x-nav-link>
        @endcan

        @canany(['products.view', 'categories.view'])
            <p class="px-3 pt-5 pb-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Master Data</p>
            @can('products.view')
                <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                    <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                    <span>{{ __('Produk') }}</span>
                </x-nav-link>
            @endcan
            @can('categories.view')
                <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                    <span class="material-symbols-outlined text-[20px]">category</span>
                    <span>{{ __('Kategori') }}</span>
                </x-nav-link>
            @endcan
        @endcanany

        @can('stocks.view')
            <p class="px-3 pt-5 pb-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Transaksi</p>
            <x-nav-link :href="route('stocks.index')" :active="request()->routeIs('stocks.*')">
                <span class="material-symbols-outlined text-[20px]">swap_horiz</span>
                <span>{{ __('Riwayat Stok') }}</span>
            </x-nav-link>
        @endcan

        @canany(['users.manage', 'roles.manage'])
            <p class="px-3 pt-5 pb-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Pengaturan</p>
            @can('users.manage')
                <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                    <span class="material-symbols-outlined text-[20px]">group</span>
                    <span>{{ __('User') }}</span>
                </x-nav-link>
            @endcan
            @can('roles.manage')
                <x-nav-link :href="route('roles.index')" :active="request()->routeIs('roles.*')">
                    <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                    <span>{{ __('Role') }}</span>
                </x-nav-link>
            @endcan
        @endcanany
    </nav>

    <div class="px-6 py-4 border-t border-slate-200/70">
        <p class="text-[11px] text-slate-400">Simple Inventory System</p>
    </div>
</aside>
