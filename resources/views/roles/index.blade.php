<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Role</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola role dan hak akses menu pengguna.</p>
            </div>
            <a href="{{ route('roles.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#004592] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2f6fed] focus:outline-none focus:ring-2 focus:ring-[#004592]/40 focus:ring-offset-2">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Tambah Role
            </a>
        </div>

        @if (session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <span class="material-symbols-outlined text-[20px] text-red-600">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200/70 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Role</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Hak Akses</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Pengguna</th>
                            <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($roles as $role)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#004592]/10 text-[#004592]">
                                            <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <p class="text-sm font-semibold text-slate-900">{{ $role->name }}</p>
                                                @if ($role->isSuperAdmin())
                                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-700">Super Admin</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-slate-500">{{ $role->description ?: 'Tidak ada deskripsi' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full bg-[#eef4fb] px-2.5 py-1 text-xs font-semibold text-[#004592]">
                                        {{ $role->permissions_count }} permission
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $role->users_count }} user</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('roles.edit', $role) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-amber-600 transition hover:bg-amber-50" title="Edit">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </a>
                                        <form action="{{ route('roles.destroy', $role) }}" method="POST" class="inline-flex" onsubmit="return confirm('Hapus role ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-rose-600 transition hover:bg-rose-50" title="Hapus">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <span class="material-symbols-outlined text-[30px]">admin_panel_settings</span>
                                    </div>
                                    <p class="mt-4 text-sm font-semibold text-slate-900">Belum ada role</p>
                                    <p class="mt-1 text-sm text-slate-500">Buat role untuk mengatur hak akses pengguna.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-4 border-t border-slate-200/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">
                    Menampilkan
                    <span class="font-medium text-slate-700">{{ $roles->firstItem() ?? 0 }}</span>
                    -
                    <span class="font-medium text-slate-700">{{ $roles->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-medium text-slate-700">{{ $roles->total() }}</span>
                    role
                </p>
                <div>
                    {{ $roles->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
