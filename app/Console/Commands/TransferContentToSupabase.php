<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TransferContentToSupabase extends Command
{
    protected $signature = 'db:transfer-content
                            {--from=mysql : Nama koneksi MySQL sumber}
                            {--to=supabase : Nama koneksi PostgreSQL tujuan}
                            {--force : Lakukan penyalinan data (tanpa opsi ini hanya pratinjau)}';

    protected $description = 'Menyalin data konten dari MySQL lokal ke PostgreSQL Supabase tanpa mengubah data sumber';

    /**
     * Urutan tabel mengikuti ketergantungan foreign key.
     *
     * @var list<string>
     */
    private const TABLES = [
        'users',
        'news',
        'announcements',
        'study_programs',
        'facilities',
        'legal_services',
        'legal_articles',
        'settings',
    ];

    /**
     * @var array<string, array<string, string>>
     */
    private const FOREIGN_KEYS = [
        'news' => ['user_id' => 'users'],
        'legal_articles' => ['user_id' => 'users'],
    ];

    public function handle(): int
    {
        $fromName = (string) $this->option('from');
        $toName = (string) $this->option('to');

        $fromConfig = config("database.connections.{$fromName}");
        $toConfig = config("database.connections.{$toName}");

        if (! is_array($fromConfig) || ! is_array($toConfig)) {
            $this->error('Nama koneksi database tidak ditemukan di config/database.php.');

            return self::FAILURE;
        }

        if ($fromName === $toName || ($fromConfig['driver'] ?? null) !== 'mysql') {
            $this->error("Koneksi sumber [{$fromName}] harus berupa koneksi MySQL dan berbeda dari koneksi tujuan.");

            return self::FAILURE;
        }

        if (($toConfig['driver'] ?? null) !== 'pgsql') {
            $this->error("Koneksi tujuan [{$toName}] harus berupa PostgreSQL (driver pgsql).");

            return self::FAILURE;
        }

        try {
            $source = DB::connection($fromName);
            $target = DB::connection($toName);
            $source->getPdo();
            $target->getPdo();
        } catch (\Throwable $exception) {
            $this->error('Tidak dapat terhubung ke database: '.$exception->getMessage());

            return self::FAILURE;
        }

        $missingTables = array_values(array_filter(
            self::TABLES,
            fn (string $table): bool => ! $target->getSchemaBuilder()->hasTable($table),
        ));

        if ($missingTables !== []) {
            $this->error('Tabel belum ada di database tujuan: '.implode(', ', $missingTables));
            $this->line("Jalankan migrasi lebih dulu: php artisan migrate --database={$toName} --force");

            return self::FAILURE;
        }

        $counts = [];
        $nonEmptyTarget = [];

        foreach (self::TABLES as $table) {
            $sourceCount = $source->table($table)->count();
            $targetCount = $target->table($table)->count();

            $counts[] = [$table, $sourceCount, $targetCount];

            if ($targetCount > 0) {
                $nonEmptyTarget[$table] = $targetCount;
            }
        }

        $this->table(['Tabel', 'Sumber (MySQL)', 'Tujuan (PostgreSQL)'], $counts);

        if ($nonEmptyTarget !== []) {
            $this->error('Database tujuan sudah berisi data. Transfer dibatalkan; tidak ada data yang diubah atau dihapus.');

            foreach ($nonEmptyTarget as $table => $count) {
                $this->line("  - {$table}: {$count} baris");
            }

            return self::FAILURE;
        }

        if (! $this->option('force')) {
            $this->warn('Mode pratinjau: belum ada data yang ditulis. Jalankan ulang dengan --force untuk menyalin.');

            return self::SUCCESS;
        }

        $rowsByTable = [];

        foreach (self::TABLES as $table) {
            $rowsByTable[$table] = $source->table($table)
                ->orderBy('id')
                ->get()
                ->map(fn ($row): array => (array) $row)
                ->all();
        }

        try {
            $target->transaction(function () use ($target, $rowsByTable): void {
                foreach (self::TABLES as $table) {
                    $rows = $rowsByTable[$table];

                    if ($rows === []) {
                        continue;
                    }

                    $booleanColumns = $this->booleanColumns($target, $table);

                    $rows = array_map(function (array $row) use ($booleanColumns): array {
                        foreach ($booleanColumns as $column) {
                            if (array_key_exists($column, $row) && $row[$column] !== null) {
                                $row[$column] = (bool) $row[$column];
                            }
                        }

                        return $row;
                    }, $rows);

                    foreach (array_chunk($rows, 100) as $chunk) {
                        $target->table($table)->insert($chunk);
                    }
                }

                foreach (self::TABLES as $table) {
                    $expected = count($rowsByTable[$table]);
                    $actual = $target->table($table)->count();

                    if ($actual !== $expected) {
                        throw new RuntimeException("Jumlah baris {$table} tidak sesuai setelah transfer ({$actual} vs {$expected}).");
                    }
                }

                foreach (self::FOREIGN_KEYS as $table => $relations) {
                    foreach ($relations as $column => $parentTable) {
                        $orphans = $target->table("{$table} as child")
                            ->leftJoin("{$parentTable} as parent", 'parent.id', '=', "child.{$column}")
                            ->whereNotNull("child.{$column}")
                            ->whereNull('parent.id')
                            ->count();

                        if ($orphans > 0) {
                            throw new RuntimeException("Relasi {$table}.{$column} memiliki {$orphans} baris yatim.");
                        }
                    }
                }
            });
        } catch (\Throwable $exception) {
            $this->error('Transfer gagal dan seluruh perubahan dibatalkan: '.$exception->getMessage());

            return self::FAILURE;
        }

        foreach (self::TABLES as $table) {
            $this->resetSequence($target, $table);
        }

        $this->info('Transfer data selesai. Sequence ID PostgreSQL sudah disesuaikan.');

        $this->table(
            ['Tabel', 'Sumber (MySQL)', 'Tujuan (PostgreSQL)'],
            array_map(
                fn (string $table): array => [$table, $source->table($table)->count(), $target->table($table)->count()],
                self::TABLES,
            ),
        );

        return self::SUCCESS;
    }

    /**
     * @return list<string>
     */
    private function booleanColumns(Connection $connection, string $table): array
    {
        return collect($connection->getSchemaBuilder()->getColumns($table))
            ->filter(fn (array $column): bool => in_array(strtolower((string) ($column['type_name'] ?? '')), ['bool', 'boolean'], true))
            ->pluck('name')
            ->values()
            ->all();
    }

    private function resetSequence(Connection $connection, string $table): void
    {
        $wrappedTable = $connection->getQueryGrammar()->wrapTable($table);

        $result = $connection->selectOne(
            "SELECT setval(pg_get_serial_sequence(?, 'id'), COALESCE((SELECT MAX(\"id\") FROM {$wrappedTable}), 0) + 1, false) AS next_id",
            [$table],
        );

        if ($result === null || ($result->next_id ?? null) === null) {
            throw new RuntimeException("Sequence ID untuk tabel {$table} tidak ditemukan.");
        }
    }
}
