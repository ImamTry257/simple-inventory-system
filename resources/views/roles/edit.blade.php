<x-app-layout>
    <div class="space-y-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('roles.index') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-[#004592]">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Role</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui role dan hak akses <span class="font-medium text-slate-700">{{ $role->name }}</span>.</p>
            </div>
        </div>

        @if ($role->isSuperAdmin())
            <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <span class="material-symbols-outlined text-[20px] text-amber-600 mt-0.5">info</span>
                <span>Role Super Admin selalu memiliki akses penuh. Perubahan checklist tidak akan membatasi akses Super Admin.</span>
            </div>
        @endif

        <form action="{{ route('roles.update', $role) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-200/70">
                    <h2 class="text-base font-semibold text-slate-900">Informasi Role</h2>
                    <p class="mt-1 text-sm text-slate-500">Nama role digunakan untuk pengelompokan hak akses user.</p>
                </div>
                <div class="p-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="name" value="Nama Role" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="name" name="name" type="text" class="block w-full" :value="old('name', $role->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="description" value="Deskripsi" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-600" />
                        <x-text-input id="description" name="description" type="text" class="block w-full" :value="old('description', $role->description)" placeholder="Deskripsi singkat (opsional)" />
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-200/70 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Hak Akses Menu</h2>
                        <p class="mt-1 text-sm text-slate-500">Pilih aksi yang boleh dilakukan oleh role ini.</p>
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" id="select-all-permissions" class="rounded border-slate-300 text-[#004592] shadow-sm focus:ring-[#004592]/40">
                        Pilih semua
                    </label>
                </div>
                <div class="p-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    @php $selectedPermissions = old('permissions', $role->permissions->pluck('id')->all()); @endphp
                    @foreach ($permissionGroups as $group => $permissions)
                        <div class="rounded-xl border border-slate-200 p-4">
                            <div class="flex items-center justify-between gap-3 mb-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $group }}</p>
                                    <p class="text-xs text-slate-500">Atur akses menu {{ strtolower($group) }}</p>
                                </div>
                                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600">
                                    <input type="checkbox" class="group-toggle rounded border-slate-300 text-[#004592] shadow-sm focus:ring-[#004592]/40" data-group="{{ \Illuminate\Support\Str::slug($group) }}">
                                    Semua
                                </label>
                            </div>
                            <div class="space-y-3">
                                @foreach ($permissions as $permission)
                                    <label class="flex items-start gap-3 text-sm text-slate-700">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" data-group-item="{{ \Illuminate\Support\Str::slug($group) }}" class="permission-checkbox mt-0.5 rounded border-slate-300 text-[#004592] shadow-sm focus:ring-[#004592]/40" @checked(in_array($permission->id, $selectedPermissions))>
                                        <span>
                                            <span class="block font-medium text-slate-800">{{ $permission->label }}</span>
                                            <span class="block text-xs text-slate-400">{{ $permission->key }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="px-6 pb-6">
                    <x-input-error :messages="$errors->get('permissions')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('roles.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2">
                    Batal
                </a>
                <x-primary-button>
                    Perbarui Role
                </x-primary-button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const allToggle = document.getElementById('select-all-permissions');
            const groupToggles = document.querySelectorAll('.group-toggle');
            const items = document.querySelectorAll('.permission-checkbox');

            const syncAll = () => {
                if (!allToggle) return;
                allToggle.checked = items.length > 0 && Array.from(items).every((item) => item.checked);
            };

            const syncGroup = (group) => {
                const groupItems = document.querySelectorAll(`[data-group-item="${group}"]`);
                const toggle = document.querySelector(`.group-toggle[data-group="${group}"]`);
                if (!toggle) return;
                toggle.checked = groupItems.length > 0 && Array.from(groupItems).every((item) => item.checked);
            };

            allToggle?.addEventListener('change', (e) => {
                items.forEach((item) => { item.checked = e.target.checked; });
                groupToggles.forEach((toggle) => { toggle.checked = e.target.checked; });
            });

            groupToggles.forEach((toggle) => {
                toggle.addEventListener('change', (e) => {
                    const group = e.target.dataset.group;
                    document.querySelectorAll(`[data-group-item="${group}"]`).forEach((item) => {
                        item.checked = e.target.checked;
                    });
                    syncAll();
                });
            });

            items.forEach((item) => {
                item.addEventListener('change', () => {
                    syncGroup(item.dataset.groupItem);
                    syncAll();
                });
            });

            groupToggles.forEach((toggle) => syncGroup(toggle.dataset.group));
            syncAll();
        });
    </script>
</x-app-layout>
