<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

abstract class AdminController extends Controller
{
    /**
     * Tentukan published_at dari pilihan status (draf/terbit) dan tanggal terbit.
     * Tanpa field status: tanggal terisi berarti terbit, kosong berarti draf.
     */
    protected function resolvePublishedAt(Request $request): ?Carbon
    {
        if ($request->input('status') === 'draft') {
            return null;
        }

        $raw = $request->input('published_at');

        if (filled($raw)) {
            return Carbon::parse($raw);
        }

        return $request->input('status') === 'published' ? now() : null;
    }

    /**
     * Ganti atau hapus gambar konten sesuai unggahan/hapus checkbox.
     */
    protected function updateImage(
        Request $request,
        ?string $current,
        string $directory,
        string $field = 'image',
        string $removeField = 'remove_image'
    ): ?string {
        if ($request->hasFile($field)) {
            $stored = ImageStorage::store($request->file($field), $directory);

            if (is_string($stored) && $stored !== '') {
                ImageStorage::delete($current);

                return $stored;
            }
        }

        if ($request->boolean($removeField)) {
            ImageStorage::delete($current);

            return null;
        }

        return $current;
    }

    /**
     * Pisahkan daftar baris teks menjadi array (abaikan baris kosong).
     *
     * @return array<int, string>
     */
    protected function toLines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text) ?: []), fn (string $line): bool => $line !== ''));
    }
}
