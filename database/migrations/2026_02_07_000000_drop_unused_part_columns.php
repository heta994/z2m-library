<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

        Schema::table('part_files', function (Blueprint $table) {
            if (Schema::hasColumn('part_files', 'checksum')) {
                $table->dropColumn('checksum');
            }
        });
    }

    public function down(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            if (!Schema::hasColumn('parts', 'legacy_part_number')) {
                $table->string('legacy_part_number')->nullable();
            }
            if (!Schema::hasColumn('parts', 'modified_link')) {
                $table->string('modified_link')->nullable();
            }
            if (!Schema::hasColumn('parts', 'datasheet_verified')) {
                $table->boolean('datasheet_verified')->default(false);
            }
            if (!Schema::hasColumn('parts', 'qty')) {
                $table->integer('qty')->nullable();
            }
            if (!Schema::hasColumn('parts', 'unit_price')) {
                $table->decimal('unit_price', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('parts', 'note_datasheet')) {
                $table->text('note_datasheet')->nullable();
            }
            if (!Schema::hasColumn('parts', 'alternate_part_numbers')) {
                $table->json('alternate_part_numbers')->nullable();
            }
        });

        Schema::table('part_files', function (Blueprint $table) {
            if (!Schema::hasColumn('part_files', 'checksum')) {
                $table->string('checksum')->nullable();
            }
        });
    }
};
