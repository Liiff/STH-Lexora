<x-admin.layout title="Artikel Hukum" breadcrumb="Admin / Konten / Artikel Hukum">
    <section class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Kelola Artikel Hukum</h2>
            <p class="font-body text-body-md text-on-surface-variant">Kelola artikel beserta penulis, kategori, dan status draf/terbit. Hanya artikel terbit yang tampil di situs publik.</p>
        </div>
        <a href="{{ route('admin.legal-articles.create') }}" class="btn-primary shrink-0 self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Artikel Hukum</span>
        </a>
    </section>

    <section class="admin-card overflow-hidden">
        <form method="GET" action="{{ route('admin.legal-articles.index') }}" class="flex flex-col gap-gutter-sm border-b border-outline-variant p-gutter-md lg:flex-row lg:items-center">
            <div class="relative flex flex-1 items-center">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-title-md text-on-surface-variant" aria-hidden="true">search</span>
                <label for="filter-q" class="sr-only">Cari artikel hukum</label>
                <input id="filter-q" name="q" type="search" value="{{ $q }}" placeholder="Cari judul, kategori, atau isi artikel..." class="form-input pl-10">
            </div>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <label for="filter-category" class="sr-only">Filter kategori</label>
                <select id="filter-category" name="category" class="form-input sm:w-48">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                <label for="filter-status" class="sr-only">Filter status</label>
                <select id="filter-status" name="status" class="form-input sm:w-40">
                    <option value="">Semua Status</option>
                    <option value="published" @selected($status === 'published')>Terbit</option>
                    <option value="draft" @selected($status === 'draft')>Draf</option>
                </select>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_alt</span>
                    <span>Terapkan</span>
                </button>
                @if ($q !== '' || $status !== null || $category !== '')
                    <a href="{{ route('admin.legal-articles.index') }}" class="btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low">
                        <th scope="col" class="table-th pl-gutter-lg">Judul</th>
                        <th scope="col" class="table-th">Kategori</th>
                        <th scope="col" class="table-th">Penulis</th>
                        <th scope="col" class="table-th">Status</th>
                        <th scope="col" class="table-th">Tanggal</th>
                        <th scope="col" class="table-th pr-gutter-lg text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($articles as $item)
                        <tr class="transition-colors duration-150 hover:bg-surface-container-low/50">
                            <td class="table-td max-w-sm pl-gutter-lg">
                                <div class="flex flex-col gap-0.5">
                                    <span class="font-medium text-on-surface">{{ $item->title }}</span>
                                    <span class="text-on-surface-variant">{{ $item->slug }}</span>
                                    @if ($item->is_featured)
                                        <span class="badge badge-gold mt-1 w-fit">Artikel Pilihan</span>
                                    @endif
                                </div>
                            </td>
                            <td class="table-td whitespace-nowrap text-on-surface-variant">{{ $item->category }}</td>
                            <td class="table-td whitespace-nowrap text-on-surface-variant">{{ $item->user?->name ?? '—' }}</td>
                            <td class="table-td">
                                @if ($item->isPublished())
                                    <span class="badge badge-primary">Terbit</span>
                                @else
                                    <span class="badge badge-muted">Draf</span>
                                @endif
                            </td>
                            <td class="table-td whitespace-nowrap tabular-nums text-on-surface-variant">
                                {{ $item->published_at ? \App\Support\ContentFormatter::dateParts($item->published_at)['date_short'] : 'Belum terbit' }}
                            </td>
                            <td class="table-td whitespace-nowrap pr-gutter-lg text-right">
                                <div class="inline-flex items-center gap-gutter-md">
                                    <a href="{{ route('admin.legal-articles.edit', $item) }}" class="font-label text-label-md text-primary transition-colors duration-150 hover:text-gold-text">Edit</a>
                                    <x-admin.delete-button
                                        :action="route('admin.legal-articles.destroy', $item)"
                                        title="Hapus artikel hukum ini?"
                                        :message="'Artikel “'.$item->title.'” beserta gambarnya akan dihapus permanen.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-lg py-section-sm text-center">
                                <p class="font-headline text-headline-sm text-on-surface">Belum ada artikel hukum</p>
                                <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">
                                    {{ $q !== '' || $status !== null || $category !== '' ? 'Tidak ada artikel yang sesuai dengan pencarian atau filter.' : 'Mulai dengan menambahkan artikel hukum pertama.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
            <div class="border-t border-outline-variant px-gutter-lg py-gutter-md">
                {{ $articles->links() }}
            </div>
        @endif
    </section>
</x-admin.layout>
