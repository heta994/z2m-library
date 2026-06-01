<?php

// Load Laravel Bootstrap
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

// Bootstrap the application to load environment and facades
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

echo "Starting Database Remediation...\n";

// 1. Fix 'part_vendors' columns
$columns = [
    'moq' => "ALTER TABLE part_vendors ADD COLUMN moq VARCHAR(255) NULL",
    'stock' => "ALTER TABLE part_vendors ADD COLUMN stock VARCHAR(255) NULL",
    'condition' => "ALTER TABLE part_vendors ADD COLUMN `condition` VARCHAR(255) DEFAULT 'new' NOT NULL",
    'lead_time' => "ALTER TABLE part_vendors ADD COLUMN lead_time INT NULL",
    'region' => "ALTER TABLE part_vendors ADD COLUMN region VARCHAR(255) NULL",
    'warranty' => "ALTER TABLE part_vendors ADD COLUMN warranty VARCHAR(255) NULL",
    'remarks' => "ALTER TABLE part_vendors ADD COLUMN remarks TEXT NULL",
    'is_active' => "ALTER TABLE part_vendors ADD COLUMN is_active TINYINT(1) DEFAULT 1 NOT NULL"
];

foreach ($columns as $col => $sql) {
    if (!Schema::hasColumn('part_vendors', $col)) {
        try {
            DB::statement($sql);
            echo "Added column: $col\n";
        } catch (\Exception $e) {
            echo "Failed adding $col: " . $e->getMessage() . "\n";
        }
    } else {
        echo "Column exists: $col\n";
    }
}

// 2. Fix 'part_images' length issue (just in case)
if (Schema::hasTable('part_images') && Schema::hasColumn('part_images', 'path')) {
    try {
        // Using DB statement to avoid dbal dependency if possible, or just force it
        DB::statement("ALTER TABLE part_images MODIFY path VARCHAR(500) NOT NULL");
        if (Schema::hasColumn('part_images', 'url')) {
             DB::statement("ALTER TABLE part_images MODIFY url VARCHAR(500) NULL");
        }
        echo "Updated part_images path length.\n";
    } catch (\Exception $e) {
        echo "Failed updating part_images: " . $e->getMessage() . "\n";
    }
}

echo "Done.\n";
