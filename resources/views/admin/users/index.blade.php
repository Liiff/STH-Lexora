<x-admin.layout title="Pengguna" breadcrumb="Admin / Pengaturan / Pengguna">
    <section class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Kelola Pengguna</h2>
            <p class="font-body text-body-md text-on-surface-variant">Kelola akun Admin dan Editor. Tidak tersedia registrasi publik; akun baru hanya dibuat dari halaman ini oleh Admin.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn-primary shrink-0 self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
            <span>Tambah Pengguna</span>
        </a>
    </section>

    <section class="admin-card overflow-hidden">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-gutter-sm border-b border-outline-variant p-gutter-md md:flex-row md:items-center">
            <div class="relative flex flex-1 items-center">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-title-md text-on-surface-variant" aria-hidden="true">search</span>
                <label for="filter-q" class="sr-only">Cari pengguna</label>
                <input id="filter-q" name="q" type="search" value="{{ $q }}" placeholder="Cari nama atau email pengguna..." class="form-input pl-10">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <label for="filter-role" class="sr-only">Filter role</label>
                <select id="filter-role" name="role" class="form-input md:w-44">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected($role === 'admin')>Admin</option>
                    <option value="editor" @selected($role === 'editor')>Editor</option>
                </select>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_alt</span>
                    <span>Terapkan</span>
                </button>
                @if ($q !== '' || $role !== null)
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low">
                        <th scope="col" class="table-th pl-gutter-lg">Pengguna</th>
                        <th scope="col" class="table-th">Role</th>
                        <th scope="col" class="table-th">Konten Dikelola</th>
                        <th scope="col" class="table-th">Bergabung</th>
                        <th scope="col" class="table-th pr-gutter-lg text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($users as $item)
                        <tr class="transition-colors duration-150 hover:bg-surface-container-low/50">
                            <td class="table-td pl-gutter-lg">
                                <div class="flex items-center gap-gutter-md">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-secondary/40 bg-primary font-label text-label-md text-secondary">
                                        {{ \App\Support\ContentFormatter::initials($item->name) }}
                                    </span>
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-medium text-on-surface">
                                            {{ $item->name }}
                                            @if ($item->is(auth()->user()))
                                                <span class="badge badge-muted ml-1">Anda</span>
                                            @endif
                                        </span>
                                        <span class="text-on-surface-variant">{{ $item->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="table-td">
                                @if ($item->isAdmin())
                                    <span class="badge badge-primary">Admin</span>
                                @else
                                    <span class="badge badge-gold">Editor</span>
                                @endif
                            </td>
                            <td class="table-td whitespace-nowrap text-on-surface-variant">
                                {{ $item->news_count }} berita &middot; {{ $item->legal_articles_count }} artikel
                            </td>
                            <td class="table-td whitespace-nowrap tabular-nums text-on-surface-variant">{{ $item->created_at?->format('d/m/Y') ?? '—' }}</td>
                            <td class="table-td whitespace-nowrap pr-gutter-lg text-right">
                                <div class="inline-flex items-center gap-gutter-md">
                                    <a href="{{ route('admin.users.edit', $item) }}" class="font-label text-label-md text-primary transition-colors duration-150 hover:text-gold-text">Edit</a>
                                    @if (! $item->is(auth()->user()))
                                        <x-admin.delete-button
                                            :action="route('admin.users.destroy', $item)"
                                            title="Hapus pengguna ini?"
                                            :message="'Akun “'.$item->name.'” akan dihapus permanen. Pengguna yang masih memiliki konten tidak dapat dihapus.'" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-section-sm text-center">
                                <p class="font-headline text-headline-sm text-on-surface">Belum ada pengguna</p>
                                <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">{{ $q !== '' || $role !== null ? 'Tidak ada pengguna yang sesuai pencarian atau filter.' : 'Tambahkan akun Admin atau Editor pertama.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-outline-variant px-gutter-lg py-gutter-md">
                {{ $users->links() }}
            </div>
        @endif
    </section>
</x-admin.layout>
