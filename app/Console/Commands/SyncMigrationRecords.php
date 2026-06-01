<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SyncMigrationRecords extends Command
{
    protected $signature = 'migrate:sync-records
                            {--dry-run : Only show what would be recorded}';

    protected $description = 'Record pending migrations as run when their tables/effects already exist (fixes "Table already exists" when migrations table is out of sync)';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $recorded = DB::table('migrations')->pluck('migration')->all();

        $pending = [
            '2024_01_01_000001_create_categories_table' => fn () => Schema::hasTable('categories'),
            '2024_01_01_000002_create_manufacturers_table' => fn () => Schema::hasTable('manufacturers'),
            '2024_01_01_000003_create_vendors_table' => fn () => Schema::hasTable('vendors'),
            '2024_01_01_000004_create_tags_table' => fn () => Schema::hasTable('tags'),
            '2024_01_01_000005_create_parts_table' => fn () => Schema::hasTable('parts'),
            '2024_01_01_000006_create_part_vendors_table' => fn () => Schema::hasTable('part_vendors'),
            '2024_01_01_000007_create_part_tag_table' => fn () => Schema::hasTable('part_tag'),
            '2024_01_01_000008_create_part_images_table' => fn () => Schema::hasTable('part_images'),
            '2024_01_01_000009_create_part_files_table' => fn () => Schema::hasTable('part_files'),
            '2026_01_19_070508_create_permission_tables' => fn () => Schema::hasTable('roles'),
            '2026_01_19_123245_increase_part_images_path_length' => fn () => true, // no-op migration
            '2026_02_02_051208_add_details_to_part_vendors_table' => fn () => true, // no-op migration
        ];

        $toInsert = [];
        foreach ($pending as $migration => $check) {
            if (in_array($migration, $recorded, true)) {
                continue;
            }
            if ($check()) {
                $toInsert[] = $migration;
            }
        }

        if (empty($toInsert)) {
            $this->info('No pending migrations to record as run (either already recorded or tables not present).');
            return self::SUCCESS;
        }

        $nextBatch = (int) DB::table('migrations')->max('batch') + 1;
        if ($dryRun) {
            $this->warn('DRY RUN – would record as run (batch ' . $nextBatch . '):');
            foreach ($toInsert as $m) {
                $this->line('  ' . $m);
            }
            $this->newLine();
            $this->info('Run without --dry-run to insert these into the migrations table.');
            return self::SUCCESS;
        }

        foreach ($toInsert as $migration) {
            DB::table('migrations')->insert([
                'migration' => $migration,
                'batch' => $nextBatch,
            ]);
            $this->line('Recorded: ' . $migration);
        }

        $this->newLine();
        $this->info('Done. You can now run <info>php artisan migrate</info> without "table already exists" errors.');
        return self::SUCCESS;
    }
}
