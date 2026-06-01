<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add indexes for frequently queried columns to improve list/search performance.
     * Skips adding an index if it already exists (idempotent).
     */
    public function up(): void
    {
        $partsIndexes = $this->indexNamesForTable('parts');
        Schema::table('parts', function (Blueprint $table) use ($partsIndexes) {
            if (!in_array('parts_status_index', $partsIndexes)) {
                $table->index('status');
            }
            if (!in_array('parts_created_by_index', $partsIndexes)) {
                $table->index('created_by');
            }
            if (!in_array('parts_category_id_index', $partsIndexes)) {
                $table->index('category_id');
            }
            if (!in_array('parts_manufacturer_id_index', $partsIndexes)) {
                $table->index('manufacturer_id');
            }
            if (!in_array('parts_submitted_at_index', $partsIndexes)) {
                $table->index('submitted_at');
            }
            if (Schema::hasColumn('parts', 'suggestion_id') && !in_array('parts_suggestion_id_index', $partsIndexes)) {
                $table->index('suggestion_id');
            }
            if (Schema::hasColumn('parts', 'source_feedback_id') && !in_array('parts_source_feedback_id_index', $partsIndexes)) {
                $table->index('source_feedback_id');
            }
        });

        $partVendorsIndexes = $this->indexNamesForTable('part_vendors');
        Schema::table('part_vendors', function (Blueprint $table) use ($partVendorsIndexes) {
            if (!in_array('part_vendors_status_index', $partVendorsIndexes)) {
                $table->index('status');
            }
            if (!in_array('part_vendors_submitted_at_index', $partVendorsIndexes)) {
                $table->index('submitted_at');
            }
            if (!in_array('part_vendors_submitted_by_index', $partVendorsIndexes)) {
                $table->index('submitted_by');
            }
        });
    }

    public function down(): void
    {
        $partsIndexes = $this->indexNamesForTable('parts');
        Schema::table('parts', function (Blueprint $table) use ($partsIndexes) {
            if (in_array('parts_status_index', $partsIndexes)) {
                $table->dropIndex(['status']);
            }
            if (in_array('parts_created_by_index', $partsIndexes)) {
                $table->dropIndex(['created_by']);
            }
            if (in_array('parts_category_id_index', $partsIndexes)) {
                $table->dropIndex(['category_id']);
            }
            if (in_array('parts_manufacturer_id_index', $partsIndexes)) {
                $table->dropIndex(['manufacturer_id']);
            }
            if (in_array('parts_submitted_at_index', $partsIndexes)) {
                $table->dropIndex(['submitted_at']);
            }
            if (Schema::hasColumn('parts', 'suggestion_id') && in_array('parts_suggestion_id_index', $partsIndexes)) {
                $table->dropIndex(['suggestion_id']);
            }
            if (Schema::hasColumn('parts', 'source_feedback_id') && in_array('parts_source_feedback_id_index', $partsIndexes)) {
                $table->dropIndex(['source_feedback_id']);
            }
        });

        $partVendorsIndexes = $this->indexNamesForTable('part_vendors');
        Schema::table('part_vendors', function (Blueprint $table) use ($partVendorsIndexes) {
            if (in_array('part_vendors_status_index', $partVendorsIndexes)) {
                $table->dropIndex(['status']);
            }
            if (in_array('part_vendors_submitted_at_index', $partVendorsIndexes)) {
                $table->dropIndex(['submitted_at']);
            }
            if (in_array('part_vendors_submitted_by_index', $partVendorsIndexes)) {
                $table->dropIndex(['submitted_by']);
            }
        });
    }

    private function indexNamesForTable(string $table): array
    {
        $rows = DB::select("SHOW INDEX FROM `{$table}`");
        return array_values(array_unique(array_column($rows, 'Key_name')));
    }
};
