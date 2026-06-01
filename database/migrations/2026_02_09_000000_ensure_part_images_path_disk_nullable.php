<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure path and disk are nullable for URL-only images (no doctrine/dbal required)
        DB::statement('ALTER TABLE part_images MODIFY path VARCHAR(255) NULL');
        DB::statement('ALTER TABLE part_images MODIFY disk VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE part_images MODIFY path VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE part_images MODIFY disk VARCHAR(255) NOT NULL DEFAULT "public"');
    }
};
