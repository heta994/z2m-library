<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remove unused database columns (and optionally tables).
     * Safe to run: only drops if column/table exists.
     */
    public function up(): void
    {
        // Parts: drop legacy/unused columns if they still exist
        Schema::table('parts', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('parts', 'legacy_part_number')) {
                $columns[] = 'legacy_part_number';
            }
            if (Schema::hasColumn('parts', 'modified_link')) {
                $columns[] = 'modified_link';
            }
            if (Schema::hasColumn('parts', 'datasheet_verified')) {
                $columns[] = 'datasheet_verified';
            }
            if (Schema::hasColumn('parts', 'qty')) {
                $columns[] = 'qty';
            }
            if (Schema::hasColumn('parts', 'unit_price')) {
                $columns[] = 'unit_price';
            }
            if (Schema::hasColumn('parts', 'note_datasheet')) {
                $columns[] = 'note_datasheet';
            }
            if (Schema::hasColumn('parts', 'alternate_part_numbers')) {
                $columns[] = 'alternate_part_numbers';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });

        // Part files: drop unused column if it exists
        Schema::table('part_files', function (Blueprint $table) {
            if (Schema::hasColumn('part_files', 'checksum')) {
                $table->dropColumn('checksum');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optional: re-add columns only if you need to roll back (rare).
        // Leaving down() empty since we are intentionally removing unused columns.
    }
};
