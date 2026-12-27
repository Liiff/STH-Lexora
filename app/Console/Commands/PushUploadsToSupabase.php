<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PushUploadsToSupabase extends Command
{
    protected $signature = 'media:push-to-supabase
                            {--from=uploads : Disk lokal sumber}
                            {--to=s3 : Disk Supabase Storage (S3-compatible) tujuan}
                            {--force : Unggah berkas (tanpa opsi ini hanya pratinjau)}';

    protected $description = 'Mengunggah berkas gambar lokal dari public/uploads ke Supabase Storage dengan path yang sama';

    public function handle(): int
    {
        $fromName = (string) $this->option('from');
        $toName = (string) $this->option('to');

        $fromConfig = config("filesystems.disks.{$fromName}");
        $toConfig = config("filesystems.disks.{$toName}");

        if (! is_array($fromConfig) || ($fromConfig['driver'] ?? null) !== 'local') {
            $this->error("Disk sumber [{$fromName}] harus berupa disk lokal.");

            return self::FAILURE;
        }

        if (! is_array($toConfig) || ($toConfig['driver'] ?? null) !== 's3') {
            $this->error("Disk tujuan [{$toName}] harus berupa disk s3 (Supabase Storage).");

            return self::FAILURE;
        }

        $missingConfig = [];

        foreach (['key', 'secret', 'region', 'bucket', 'endpoint', 'url'] as $key) {
            if (blank($toConfig[$key] ?? null)) {
                $missingConfig[] = $key;
            }
        }

        if ($missingConfig !== []) {
            $this->error("Konfigurasi disk [{$toName}] belum lengkap: ".implode(', ', $missingConfig));

            return self::FAILURE;
        }

        $source = Storage::disk($fromName);
        $target = Storage::disk($toName);
        $files = $source->allFiles();
        sort($files);

        if ($files === []) {
            $this->info("Tidak ada berkas pada disk [{$fromName}].");

            return self::SUCCESS;
        }

        $this->table(
            ['Path', 'Ukuran (byte)'],
            array_map(fn (string $path): array => [$path, $source->size($path)], $files),
        );

        if (! $this->option('force')) {
            $this->warn('Mode pratinjau: belum ada berkas yang diunggah. Jalankan ulang dengan --force untuk mengunggah.');

            return self::SUCCESS;
        }

        $uploaded = 0;

        foreach ($files as $path) {
            $stream = null;

            try {
                $stream = $source->readStream($path);

                if ($stream === null) {
                    throw new \RuntimeException('Berkas lokal tidak dapat dibaca.');
                }

                $mimeType = $source->mimeType($path) ?: 'application/octet-stream';
                $stored = $target->put($path, $stream, [
                    'visibility' => 'public',
                    'ContentType' => $mimeType,
                ]);

                if (is_resource($stream)) {
                    fclose($stream);
                    $stream = null;
                }

                if ($stored === false || ! $target->exists($path)) {
                    throw new \RuntimeException('Verifikasi keberadaan berkas di bucket gagal.');
                }

                $uploaded++;
                $this->line("  OK  {$path}");
            } catch (\Throwable $exception) {
                if (is_resource($stream)) {
                    fclose($stream);
                }

                $this->error("Gagal mengunggah {$path}: {$exception->getMessage()}");

                return self::FAILURE;
            }
        }

        $this->info("Berhasil mengunggah {$uploaded} berkas ke bucket [{$toConfig['bucket']}].");

        return self::SUCCESS;
    }
}
