@php
    $editing = $user->exists;
    $pageTitle = $editing ? 'Edit Pengguna' : 'Tambah Pengguna';
    $isSelf = $editing && $user->is(auth()->user());
@endphp

<x-admin.layout :title="$pageTitle" :breadcrumb="'Admin / Pengguna / '.($editing ? 'Edit' : 'Tambah')">
    <form method="POST" action="{{ $action }}" class="flex flex-col gap-gutter-lg">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md text-on-surface">{{ $pageTitle }}</h2>
                <p class="font-body text-body-md text-on-surface-variant">Password disimpan dalam bentuk hash. Role menentukan modul yang dapat diakses di panel admin.</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-gutter-sm">
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
            <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg lg:col-span-8">
                <h3 class="font-headline text-title-lg text-on-surface">Identitas Akun</h3>

                <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <div>
                        <label for="name" class="form-label">Nama Lengkap <span class="text-error">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name" class="form-input @error('name') border-error @enderror">
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="email" class="form-label">Alamat Email <span class="text-error">*</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email" class="form-input @error('email') border-error @enderror">
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="role" class="form-label">Role <span class="text-error">*</span></label>
                    <select id="role" name="role" required class="form-input sm:max-w-xs @error('role') border-error @enderror">
                        <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor — Berita, Pengumuman, Artikel Hukum</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin — Seluruh Modul</option>
                    </select>
                    @if ($isSelf)
                        <p class="form-hint">Anda sedang menyunting akun sendiri dan tidak dapat menurunkan role akun sendiri.</p>
                    @endif
                    @error('role')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg lg:col-span-4">
                <h3 class="font-headline text-title-lg text-on-surface">Keamanan Akun</h3>

                <div>
                    <label for="password" class="form-label">
                        {{ $editing ? 'Password Baru' : 'Password' }}
                        @if (! $editing)
                            <span class="text-error">*</span>
                        @endif
                    </label>
                    <input id="password" name="password" type="password" autocomplete="new-password" @required(! $editing) minlength="8" class="form-input @error('password') border-error @enderror" placeholder="{{ $editing ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}">
                    <p class="form-hint">
                        @if ($editing)
                            Kosongkan jika tidak ingin mengubah password. Minimal 8 karakter.
                        @else
                            Minimal 8 karakter. Gunakan kombinasi huruf, angka, dan simbol.
                        @endif
                    </p>
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @required(! $editing) class="form-input" placeholder="Ulangi password">
                </div>

                @if ($editing)
                    <div class="border-t border-outline-variant pt-gutter-md font-body text-body-sm text-on-surface-variant">
                        <p>Bergabung {{ $user->created_at?->format('d/m/Y') ?? '—' }}</p>
                        <p>{{ $user->news()->count() }} berita &middot; {{ $user->legalArticles()->count() }} artikel hukum</p>
                    </div>
                @endif
            </section>
        </div>
    </form>
</x-admin.layout>
