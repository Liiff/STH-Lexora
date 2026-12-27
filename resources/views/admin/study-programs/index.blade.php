<x-admin.layout title="Program Studi" breadcrumb="Admin / Modul / Program Studi">
    <section class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Kelola Program Studi</h2>
            <p class="font-body text-body-md text-on-surface-variant">Kelola informasi program studi yang tampil di situs publik.</p>
        </div>
        <a href="{{ route('admin.study-programs.create') }}" class="btn-primary shrink-0 self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Program Studi</span>
        </a>
    </section>

    <section class="admin-card overflow-hidden">
        <form method="GET" action="{{ route('admin.study-programs.index') }}" class="flex flex-col gap-gutter-sm border-b border-outline-variant p-gutter-md md:flex-row md:items-center">
            <div class="relative flex flex-1 items-center">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-title-md text-on-surface-variant" aria-hidden="true">search</span>
                <label for="filter-q" class="sr-only">Cari program studi</label>
                <input id="filter-q" name="q" type="search" value="{{ $q }}" placeholder="Cari nama atau gelar program studi..." class="form-input pl-10">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                    <span>Cari</span>
                </button>
                @if ($q !== '')
                    <a href="{{ route('admin.study-programs.index') }}" class="btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low">
                        <th scope="col" class="table-th pl-gutter-lg">Program Studi</th>
                        <th scope="col" class="table-th">Jenjang / Gelar</th>
                        <th scope="col" class="table-th">Deskripsi</th>
                        <th scope="col" class="table-th pr-gutter-lg text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($programs as $item)
                        <tr class="transition-colors duration-150 hover:bg-surface-container-low/50">
                            <td class="table-td pl-gutter-lg">
                                @if ($item->image_path)
                                    <div class="flex items-center gap-gutter-md">
                                        <img src="{{ asset(\App\Support\ImageStorage::url($item->image_path)) }}" alt="" class="h-12 w-16 shrink-0 rounded-sm border border-outline-variant object-cover">
                                        <div class="flex flex-col gap-0.5">
                                            <span class="font-medium text-on-surface">{{ $item->name }}</span>
                                            <span class="text-on-surface-variant">{{ $item->slug }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-medium text-on-surface">{{ $item->name }}</span>
                                        <span class="text-on-surface-variant">{{ $item->slug }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="table-td whitespace-nowrap text-on-surface-variant">{{ $item->degree }}</td>
                            <td class="table-td max-w-md"><span class="line-clamp-2 text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->description, 140) }}</span></td>
                            <td class="table-td whitespace-nowrap pr-gutter-lg text-right">
                                <div class="inline-flex items-center gap-gutter-md">
                                    <a href="{{ route('admin.study-programs.edit', $item) }}" class="font-label text-label-md text-primary transition-colors duration-150 hover:text-gold-text">Edit</a>
                                    <x-admin.delete-button
                                        :action="route('admin.study-programs.destroy', $item)"
                                        title="Hapus program studi ini?"
                                        :message="'Program studi “'.$item->name.'” beserta gambarnya akan dihapus permanen.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-section-sm text-center">
                                <p class="font-headline text-headline-sm text-on-surface">Belum ada program studi</p>
                                <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">{{ $q !== '' ? 'Tidak ada program studi yang sesuai pencarian.' : 'Mulai dengan menambahkan program studi pertama.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($programs->hasPages())
            <div class="border-t border-outline-variant px-gutter-lg py-gutter-md">
                {{ $programs->links() }}
            </div>
        @endif
    </section>
</x-admin.layout>
