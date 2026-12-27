<x-admin.layout title="Layanan Bantuan Hukum" breadcrumb="Admin / Modul / Layanan Bantuan Hukum">
    <section class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Kelola Layanan Bantuan Hukum</h2>
            <p class="font-body text-body-md text-on-surface-variant">Hanya layanan berstatus aktif yang tampil di situs publik. Modul ini hanya dapat diakses Admin.</p>
        </div>
        <a href="{{ route('admin.legal-services.create') }}" class="btn-primary shrink-0 self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Layanan</span>
        </a>
    </section>

    <section class="admin-card overflow-hidden">
        <form method="GET" action="{{ route('admin.legal-services.index') }}" class="flex flex-col gap-gutter-sm border-b border-outline-variant p-gutter-md md:flex-row md:items-center">
            <div class="relative flex flex-1 items-center">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-title-md text-on-surface-variant" aria-hidden="true">search</span>
                <label for="filter-q" class="sr-only">Cari layanan</label>
                <input id="filter-q" name="q" type="search" value="{{ $q }}" placeholder="Cari nama atau deskripsi singkat layanan..." class="form-input pl-10">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <label for="filter-status" class="sr-only">Filter status</label>
                <select id="filter-status" name="status" class="form-input md:w-44">
                    <option value="">Semua Status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                </select>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_alt</span>
                    <span>Terapkan</span>
                </button>
                @if ($q !== '' || $status !== null)
                    <a href="{{ route('admin.legal-services.index') }}" class="btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low">
                        <th scope="col" class="table-th pl-gutter-lg">Layanan</th>
                        <th scope="col" class="table-th">Deskripsi Singkat</th>
                        <th scope="col" class="table-th">Status</th>
                        <th scope="col" class="table-th pr-gutter-lg text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($services as $item)
                        <tr class="transition-colors duration-150 hover:bg-surface-container-low/50">
                            <td class="table-td pl-gutter-lg">
                                <div class="flex items-center gap-gutter-md">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-sm bg-primary/10 text-primary">
                                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $item->icon ?: 'gavel' }}</span>
                                    </span>
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-medium text-on-surface">{{ $item->name }}</span>
                                        <span class="text-on-surface-variant">{{ $item->slug }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="table-td max-w-md"><span class="line-clamp-2 text-on-surface-variant">{{ $item->short_description ?: \Illuminate\Support\Str::limit($item->description, 140) }}</span></td>
                            <td class="table-td">
                                @if ($item->is_active)
                                    <span class="badge badge-gold">Aktif</span>
                                @else
                                    <span class="badge badge-muted">Nonaktif</span>
                                @endif
                            </td>
                            <td class="table-td whitespace-nowrap pr-gutter-lg text-right">
                                <div class="inline-flex items-center gap-gutter-md">
                                    <a href="{{ route('admin.legal-services.edit', $item) }}" class="font-label text-label-md text-primary transition-colors duration-150 hover:text-gold-text">Edit</a>
                                    <x-admin.delete-button
                                        :action="route('admin.legal-services.destroy', $item)"
                                        title="Hapus layanan bantuan hukum ini?"
                                        :message="'Layanan “'.$item->name.'” beserta gambarnya akan dihapus permanen.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-section-sm text-center">
                                <p class="font-headline text-headline-sm text-on-surface">Belum ada layanan bantuan hukum</p>
                                <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">{{ $q !== '' || $status !== null ? 'Tidak ada layanan yang sesuai pencarian atau filter.' : 'Mulai dengan menambahkan layanan pertama.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($services->hasPages())
            <div class="border-t border-outline-variant px-gutter-lg py-gutter-md">
                {{ $services->links() }}
            </div>
        @endif
    </section>
</x-admin.layout>
